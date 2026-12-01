<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordAdmin extends Notification
{
    public function __construct(public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $menit = (int) config('auth.passwords.users.expire', 60);

        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Reset Password - Inventaris Barang')
            ->view(
                ['emails.reset-password', 'emails.reset-password-text'],
                [
                    'nama'  => $notifiable->nama_admin ?? $notifiable->username,
                    'url'   => $url,
                    'menit' => $menit,
                ]
            );
    }
}
