<?php

namespace Tests\Unit;

use App\Rules\NotSiteDomainEmail;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class NotSiteDomainEmailTest extends TestCase
{
    public function test_rejects_site_domain_addresses(): void
    {
        $validator = Validator::make(
            ['email' => 'bot@APPLYVIPCONSEIL.com'],
            ['email' => ['required', 'email', new NotSiteDomainEmail]]
        );

        $this->assertTrue($validator->fails());
        $this->assertSame(__('messages.email_own_domain'), $validator->errors()->first('email'));
    }

    public function test_allows_external_addresses(): void
    {
        $validator = Validator::make(
            ['email' => 'visitor@gmail.com'],
            ['email' => ['required', 'email', new NotSiteDomainEmail]]
        );

        $this->assertFalse($validator->fails());
    }
}
