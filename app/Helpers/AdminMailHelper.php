<?php

namespace App\Helpers;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AdminMailHelper
{
    /**
     * Valid CC addresses from config (invalid entries dropped).
     *
     * @return list<string>
     */
    public static function validCcAddresses(): array
    {
        $cc = config('mail.admin_cc', []);

        if (! is_array($cc)) {
            return [];
        }

        return array_values(array_filter($cc, function ($email): bool {
            return is_string($email)
                && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
        }));
    }

    /**
     * Send an admin notification without failing the caller's user-facing flow.
     */
    public static function send(Mailable $mailable, string $locale = 'fa'): void
    {
        try {
            $mailer = Mail::to(config('mail.admin_primary', 'info@applyvipconseil.com'));
            $cc = self::validCcAddresses();

            if ($cc !== []) {
                $mailer->cc($cc);
            }

            $mailer->locale($locale)->send($mailable);
        } catch (Throwable $e) {
            Log::error('Admin notification email failed: '.$e->getMessage());
        }
    }
}
