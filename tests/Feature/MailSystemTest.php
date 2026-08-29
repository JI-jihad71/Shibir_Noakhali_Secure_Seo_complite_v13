<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReplyMailable;
use App\Mail\CustomMailMailable;
use App\Mail\MembershipConfirmationMailable;
use App\Mail\MembershipReplyMailable;
use App\Mail\TestEmailMailable;
use App\Models\ContactMessage;
use App\Models\MailLog;
use App\Models\MailSetting;
use App\Models\MembershipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MailSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create([
            'role' => 'super_admin',
        ]);

        $this->editor = User::factory()->create([
            'role' => 'content_editor',
        ]);
    }

    public function test_super_admin_can_access_mail_settings_page(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('admin.settings.mail'));
        $response->assertStatus(200);
    }

    public function test_content_editor_is_forbidden_from_mail_settings(): void
    {
        $response = $this->actingAs($this->editor)->get(route('admin.settings.mail'));
        $response->assertStatus(403);
    }

    public function test_super_admin_can_save_and_encrypt_smtp_settings(): void
    {
        $response = $this->actingAs($this->superAdmin)->put(route('admin.settings.mail.update'), [
            'smtp_host'       => 'mail.example.org',
            'smtp_port'       => 587,
            'smtp_username'   => 'info@example.org',
            'smtp_password'   => 'SecretPassword123',
            'smtp_encryption' => 'tls',
            'from_address'    => 'info@example.org',
            'from_name'       => 'Noakhali Shibir',
        ]);

        $response->assertRedirect(route('admin.settings.mail'));
        $response->assertSessionHas('success');

        $setting = MailSetting::first();
        $this->assertNotNull($setting);
        $this->assertEquals('mail.example.org', $setting->smtp_host);
        $this->assertEquals(587, $setting->smtp_port);
        $this->assertEquals('SecretPassword123', $setting->smtp_password); // Decrypted via accessor
    }

    public function test_super_admin_can_send_test_email_and_it_is_logged(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->superAdmin)->post(route('admin.settings.mail.test'), [
            'test_email' => 'recipient@example.com',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Mail::assertSent(TestEmailMailable::class, function ($mail) {
            return $mail->hasTo('recipient@example.com');
        });

        $this->assertDatabaseHas('mail_logs', [
            'to_address' => 'recipient@example.com',
            'type'       => 'test',
            'status'     => 'sent',
        ]);
    }

    public function test_admin_can_reply_to_contact_message_and_email_is_queued(): void
    {
        Mail::fake();

        $message = ContactMessage::create([
            'name'    => 'আব্দুল করিম',
            'email'   => 'karim@example.com',
            'subject' => 'কুরআন শিক্ষা সম্পর্কে',
            'message' => 'আমি কুরআন শিক্ষার ক্লাস সম্পর্কে জানতে চাই।',
        ]);

        $response = $this->actingAs($this->superAdmin)->post(route('admin.messages.reply', $message), [
            'subject' => 'Re: কুরআন শিক্ষা সম্পর্কে',
            'message' => 'আগামী শুক্রবার থেকে মাইজদীতে ক্লাস শুরু হবে।',
        ]);

        $response->assertRedirect(route('admin.messages.show', $message));
        $response->assertSessionHas('success');

        $message->refresh();
        $this->assertEquals('replied', $message->status);
        $this->assertNotNull($message->replied_at);
        $this->assertCount(1, $message->replies);

        Mail::assertQueued(ContactMessageReplyMailable::class, function ($mail) use ($message) {
            return $mail->hasTo('karim@example.com') &&
                   $mail->contactMessage->id === $message->id;
        });

        $this->assertDatabaseHas('mail_logs', [
            'to_address' => 'karim@example.com',
            'type'       => 'contact-reply',
            'status'     => 'queued',
        ]);
    }

    public function test_membership_application_with_email_auto_queues_confirmation(): void
    {
        Mail::fake();

        $response = $this->post(route('membership.submit'), [
            'name'          => 'সাকিব আল হাসান',
            'institution'   => 'নোয়াখালী সরকারি কলেজ',
            'class_or_year' => '১ম বর্ষ',
            'thana'         => 'সদর',
            'phone'         => '01700000000',
            'email'         => 'sakib@example.com',
            'address'       => 'মাইজদী কোর্ট',
            'message'       => 'আমি শিবিরের কর্মী হতে চাই।',
        ]);

        $response->assertRedirect(route('membership'));
        $response->assertSessionHas('success');

        Mail::assertQueued(MembershipConfirmationMailable::class, function ($mail) {
            return $mail->hasTo('sakib@example.com');
        });

        $this->assertDatabaseHas('mail_logs', [
            'to_address' => 'sakib@example.com',
            'type'       => 'membership-confirmation',
            'status'     => 'queued',
        ]);
    }

    public function test_admin_can_reply_to_membership_application_and_email_is_queued(): void
    {
        Mail::fake();

        $application = MembershipApplication::create([
            'name'        => 'তানভীর আহমেদ',
            'institution' => 'চৌমুহনী সরকারি কলেজ',
            'thana'       => 'বেগমগঞ্জ',
            'phone'       => '01800000000',
            'email'       => 'tanvir@example.com',
            'status'      => 'new',
        ]);

        $response = $this->actingAs($this->superAdmin)->post(route('admin.applications.reply', $application), [
            'subject' => 'আপনার সদস্যপদ আবেদন গৃহীত হয়েছে',
            'message' => 'মোবারকবাদ! আগামী রবিবার সাক্ষাৎকারের জন্য যোগাযোগ করা হবে।',
            'status'  => 'approved',
        ]);

        $response->assertRedirect(route('admin.applications.show', $application));
        $response->assertSessionHas('success');

        $application->refresh();
        $this->assertEquals('approved', $application->status);
        $this->assertCount(1, $application->replies);

        Mail::assertQueued(MembershipReplyMailable::class, function ($mail) {
            return $mail->hasTo('tanvir@example.com');
        });

        $this->assertDatabaseHas('mail_logs', [
            'to_address' => 'tanvir@example.com',
            'type'       => 'membership-reply',
            'status'     => 'queued',
        ]);
    }

    public function test_super_admin_can_send_custom_email(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->superAdmin)->post(route('admin.mail.send'), [
            'to_email' => 'custom.recipient@example.com',
            'subject'  => 'জরুরি সাংগঠনিক বিজ্ঞপ্তি',
            'message'  => 'আগামীকালের প্রোগ্রামের সময়সূচি পরিবর্তন হয়েছে।',
        ]);

        $response->assertRedirect(route('admin.mail.compose'));
        $response->assertSessionHas('success');

        Mail::assertQueued(CustomMailMailable::class, function ($mail) {
            return $mail->hasTo('custom.recipient@example.com');
        });

        $this->assertDatabaseHas('mail_logs', [
            'to_address' => 'custom.recipient@example.com',
            'type'       => 'custom',
            'status'     => 'sent',
        ]);
    }

    public function test_super_admin_can_view_and_filter_mail_logs(): void
    {
        MailLog::create([
            'to_address' => 'user1@example.com',
            'subject'    => 'টেস্ট ১',
            'type'       => 'custom',
            'status'     => 'sent',
        ]);

        MailLog::create([
            'to_address' => 'user2@example.com',
            'subject'    => 'টেস্ট ২',
            'type'       => 'contact-reply',
            'status'     => 'queued',
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.mail.logs', ['type' => 'custom']));
        $response->assertStatus(200);
        $response->assertSee('user1@example.com');
    }

    public function test_mail_sent_event_updates_queued_log_to_sent(): void
    {
        $log = MailLog::create([
            'to_address' => 'live.recipient@example.com',
            'subject'    => 'সরাসরি সফল বার্তা',
            'type'       => 'custom',
            'status'     => 'queued',
        ]);

        // Send mail directly (without Mail::fake so events fire)
        Mail::raw('টেস্ট বার্তা বডি', function ($message) {
            $message->to('live.recipient@example.com')
                    ->subject('সরাসরি সফল বার্তা');
        });

        $this->assertEquals('sent', $log->fresh()->status);
        $this->assertNotNull($log->fresh()->sent_at);
    }

    public function test_super_admin_can_retry_failed_mail_log(): void
    {
        $log = MailLog::create([
            'to_address'    => 'retry.recipient@example.com',
            'subject'       => 'ব্যর্থ বার্তা পুনরায় প্রেরণ',
            'type'          => 'custom',
            'status'        => 'failed',
            'error_message' => 'Connection timed out',
        ]);

        $response = $this->actingAs($this->superAdmin)->post(route('admin.mail.logs.retry', $log));
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('sent', $log->fresh()->status);
        $this->assertNotNull($log->fresh()->sent_at);
    }

    public function test_super_admin_can_preview_all_email_templates(): void
    {
        $templates = ['test', 'contact-reply', 'membership-confirmation', 'membership-reply', 'custom'];

        foreach ($templates as $template) {
            $response = $this->actingAs($this->superAdmin)->get(route('admin.settings.mail.preview', ['type' => $template]));
            $response->assertStatus(200);
        }
    }
}
