<?php

namespace Tests\Unit;

use App\Helpers\AdminMailHelper;
use App\Mail\ContactFormSubmitted;
use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class AdminMailHelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_cc_addresses_filters_invalid_entries(): void
    {
        Config::set('mail.admin_cc', [
            'valid@applyvipconseil.com',
            'not-an-email',
            '',
            'also-valid@example.com',
        ]);

        $this->assertSame(
            ['valid@applyvipconseil.com', 'also-valid@example.com'],
            AdminMailHelper::validCcAddresses()
        );
    }

    public function test_send_swallows_admin_mail_failures(): void
    {
        $submission = ContactSubmission::create([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'phone_number' => '0612345678',
            'subject' => 'Hello',
            'message' => 'Message body',
            'locale' => 'en',
            'gdpr_consent' => true,
            'consent_given_at' => now(),
            'privacy_policy_version' => '1.0',
        ]);

        Mail::shouldReceive('to')
            ->once()
            ->andThrow(new RuntimeException('550 User unknown'));

        Log::shouldReceive('error')
            ->once()
            ->withArgs(fn (string $message): bool => str_contains($message, 'Admin notification email failed'));

        AdminMailHelper::send(new ContactFormSubmitted($submission));

        $this->addToAssertionCount(1);
    }
}
