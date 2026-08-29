<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\AdminTwoFactorMail;
use App\Models\AdminTwoFactorCode;
use App\Models\SecurityLog;
use App\Models\SecuritySetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    /**
     * Show the 2FA verification screen.
     */
    public function show(Request $request): View|RedirectResponse
    {
        $userId = $request->session()->get('2fa_user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        return view('auth.two-factor', [
            'user' => $user,
        ]);
    }

    /**
     * Verify the 2FA OTP code.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ], [
            'code.required' => '৬-সংখ্যার ওটিপি কোডটি প্রদান করুন।',
            'code.size'     => 'ওটিপি কোডটি অবশ্যই ৬ সংখ্যার হতে হবে।',
        ]);

        $userId = $request->session()->get('2fa_user_id');
        $remember = (bool) $request->session()->get('2fa_remember', false);

        if (!$userId) {
            return redirect()->route('login')->with('error', 'সেশনের মেয়াদ শেষ হয়েছে, অনুগ্রহ করে পুনরায় লগইন করুন।');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        $isValid = AdminTwoFactorCode::verifyCode($user, $request->string('code'));

        if (!$isValid) {
            SecurityLog::logEvent('2fa_failed', 'medium', 'warned', "Invalid OTP entered for {$user->email}", $request->ip());

            return back()->withErrors([
                'code' => 'প্রদত্ত ওটিপি কোডটি সঠিক নয় অথবা এর মেয়াদ শেষ হয়ে গেছে।',
            ]);
        }

        // Login the user fully
        Auth::login($user, $remember);

        $request->session()->forget(['2fa_user_id', '2fa_remember']);
        $request->session()->put('2fa_verified', true);
        $request->session()->regenerate();

        SecurityLog::logEvent('admin_login', 'low', 'logged', "Successful 2FA login for {$user->email}", $request->ip());

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Resend 2FA OTP code.
     */
    public function resend(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('2fa_user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        // Generate and send code
        $plainCode = AdminTwoFactorCode::generateForUser($user);

        try {
            Mail::to($user->email)->send(new AdminTwoFactorMail($user, $plainCode));
        } catch (\Throwable $e) {
            // Fallback gracefully if mail is not configured
        }

        return back()->with('status', 'আপনার ইমেইলে একটি নতুন ওটিপি কোড পাঠানো হয়েছে।');
    }
}
