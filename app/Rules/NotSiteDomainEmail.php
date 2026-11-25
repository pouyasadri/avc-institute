<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class NotSiteDomainEmail implements ValidationRule
{
    public const SITE_DOMAIN = 'applyvipconseil.com';

    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! str_contains($value, '@')) {
            return;
        }

        $domain = strtolower(ltrim(substr($value, (int) strrpos($value, '@') + 1)));

        if ($domain === self::SITE_DOMAIN) {
            $fail(__('messages.email_own_domain'));
        }
    }
}
