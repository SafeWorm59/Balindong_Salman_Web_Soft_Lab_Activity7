<?php

namespace App\Notifications;

use App\Models\TwoFactorCode;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorCodeNotification extends Notification
{
    use Queueable;

    public function __construct(public TwoFactorCode $twoFactorCode)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $code = $this->twoFactorCode->code;
        
        return (new MailMessage)
            ->subject('Your Two-Factor Authentication Code')
            ->greeting('Hello!')
            ->line('Your two-factor authentication code is:')
            ->line("**{$code}**")
            ->line('This code will expire in 10 minutes.')
            ->line('If you did not attempt to log in, please ignore this email.')
            ->salutation('Regards, ' . config('app.name'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'code' => $this->twoFactorCode->code,
            'expires_at' => $this->twoFactorCode->expires_at,
        ];
    }
}

