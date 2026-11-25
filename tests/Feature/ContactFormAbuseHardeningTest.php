<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormAbuseHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_rejects_own_domain_submitter_email(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Silvia Burn',
            'email' => 'silvia@applyvipconseil.com',
            'phone_number' => '09123456781',
            'msg_subject' => 'Inquiry regarding visa',
            'message' => 'Please provide information regarding student visas.',
            'gdpr_consent' => '1',
        ];

        $response = $this->from('/fa/contact')->post(route('contact.submit', ['locale' => 'fa']), $payload);

        $response->assertRedirect('/fa/contact');
        $response->assertSessionHasErrors('email');
        $this->assertSame(0, ContactSubmission::count());
        Mail::assertNothingQueued();
    }
}
