<?php

namespace App\Notifications;

use App\Mail\VerifyEmailMarketing;
use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailNotification;

class VerifyEmailIndonesia extends VerifyEmailNotification
{
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new VerifyEmailMarketing($notifiable, $verificationUrl))
            ->to($notifiable->email);
    }
}
