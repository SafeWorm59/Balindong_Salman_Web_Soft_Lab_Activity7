<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;

class SendEmailVerificationNotification
{
    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        // Auto-verify in development mode
        if (app()->environment('local')) {
            $event->user->markEmailAsVerified();
            return;
        }

        // In production, send verification email
        if (! $event->user->hasVerifiedEmail()) {
            $event->user->sendEmailVerificationNotification();
        }
    }
}
