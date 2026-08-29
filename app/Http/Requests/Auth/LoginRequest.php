<?php

namespace App\Http\Requests\Auth;

use App\Mail\AdminTwoFactorMail;
use App\Models\AdminTwoFactorCode;
use App\Models\SecurityBlockedIp;
use App\Models\SecurityLog;
use App\Models\SecuritySetting;
use App\Models\User;
use App\Services\FirewallService;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): bool
    {
        $this->ensureIsNotRateLimited();

        $firewall = app(FirewallService::class);
        $ip = $this->ip() ?? '127.0.0.1';

        // Check if IP is blocked before attempting
        if (SecurityBlockedIp::isBlocked($ip)) {
            throw ValidationException::withMessages([
                'email' => 'নিরাপত্তা নীতি লঙ্ঘনের কারণে এই আইপি অ্যাড্রেস থেকে অ্যাক্সেস ব্লক করা আছে।',
            ]);
        }

        // Validate user existence and password
        $user = User::where('email', $this->string('email'))->first();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            // Track brute force attempt
            $bruteForceResult = $firewall->recordAdminLoginFailure($ip, (string) $this->string('email'));

            if ($bruteForceResult['blocked']) {
                throw ValidationException::withMessages([
                    'email' => 'বারবার ভুল পাসওয়ার্ড দেওয়ার কারণে আপনার আইপি অ্যাড্রেস ফায়ারওয়াল দ্বারা ব্লক করা হয়েছে।',
                ]);
            }

            $remaining = $bruteForceResult['remaining'];
            $warningMsg = trans('auth.failed');

            if ($remaining <= 3 && $remaining > 0) {
                $warningMsg .= " (⚠️ সতর্কতা: আর {$remaining} বার ভুল পাসওয়ার্ড দিলে আপনার আইপি সাময়িকভাবে ব্লক হবে)";
            }

            throw ValidationException::withMessages([
                'email' => $warningMsg,
            ]);
        }

        // Success - clear failure records
        RateLimiter::clear($this->throttleKey());
        $firewall->clearAdminLoginFailures($ip);

        // Check if Two-Factor Authentication (2FA) is enabled
        if (SecuritySetting::is2faEnabled()) {
            $authenticatedUser = Auth::user();
            Auth::logout(); // Logout temporarily until OTP is verified

            $this->session()->put('2fa_user_id', $authenticatedUser->id);
            $this->session()->put('2fa_remember', $this->boolean('remember'));

            // Generate 6-digit code and send email
            $plainCode = AdminTwoFactorCode::generateForUser($authenticatedUser);

            try {
                Mail::to($authenticatedUser->email)->send(new AdminTwoFactorMail($authenticatedUser, $plainCode));
            } catch (\Throwable $e) {
                // Silently handle if SMTP is not reachable in local/test
            }

            return false; // Indicates 2FA is required
        }

        // If 2FA is not enabled, mark session as verified
        $this->session()->put('2fa_verified', true);
        SecurityLog::logEvent('admin_login', 'low', 'logged', "Admin logged in: {$this->string('email')}", $ip);

        return true;
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
