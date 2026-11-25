<?php

namespace Tests\Unit;

use App\Helpers\ConfirmationMailHelper;
use App\Mail\ContactFormConfirmation;
use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class ConfirmationMailHelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_swallows_confirmation_mail_failures(): void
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
            ->with('user@example.com')
            ->andReturnSelf();
        Mail::shouldReceive('locale')
            ->once()
            ->andReturnSelf();
        Mail::shouldReceive('send')
            ->once()
            ->andThrow(new RuntimeException('550 User unknown'));

        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn (string $message, array $context = []): bool => str_contains($message, 'User confirmation email failed'));

        ConfirmationMailHelper::send('user@example.com', new ContactFormConfirmation($submission));

        $this->addToAssertionCount(1);
    }
}
