<?php

namespace App\Helpers;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ConfirmationMailHelper
{
    /**
     * Send a user confirmation without failing the caller's user-facing flow.
     */
    public static function send(string $to, Mailable $mailable, ?string $locale = null): void
    {
        try {
            Mail::to($to)
                ->locale($locale ?? app()->getLocale())
                ->send($mailable);
        } catch (Throwable $e) {
            Log::warning('User confirmation email failed: '.$e->getMessage(), [
                'to_domain' => strtolower((string) substr(strrchr($to, '@') ?: '', 1)),
            ]);
        }
    }
}
