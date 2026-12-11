<?php

namespace App\Support;

use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Notifications internes : l'échec d'envoi d'un e-mail ne doit jamais faire
 * échouer un formulaire, la demande étant déjà enregistrée en base.
 */
class Notifier
{
    public static function send(Mailable $mailable): void
    {
        $recipients = array_filter(array_map('trim', explode(',', (string) setting('notification_emails', company('sales_email')))));

        if ($recipients === []) {
            return;
        }

        try {
            Mail::to($recipients)->send($mailable);
        } catch (Throwable $exception) {
            Log::warning('Notification e-mail non envoyée : '.$exception->getMessage());
        }
    }
}
