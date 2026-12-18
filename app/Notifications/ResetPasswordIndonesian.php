<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordIndonesian extends ResetPasswordNotification
{
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Atur Ulang Password HITSBAH Transport')
            ->greeting('Halo '.$notifiable->nama.',')
            ->line('Kami menerima permintaan untuk mengatur ulang password akun HITSBAH Transport Anda.')
            ->action('Atur Ulang Password', $this->resetUrl($notifiable))
            ->line('Tautan ini hanya berlaku selama '.config('auth.passwords.users.expire').' menit.')
            ->line('Jika Anda tidak meminta pengaturan ulang password, abaikan email ini.')
            ->salutation('Salam hangat, Tim HITSBAH Transport');
    }
}
