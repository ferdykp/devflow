<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailChanged extends Notification
{
    public function __construct(public string $newEmail) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Email akun DevFlow Anda telah diubah')
            ->greeting('Alamat email akun diubah')
            ->line('Email akun DevFlow Anda sekarang '.$this->newEmail.'. Alamat ini tidak lagi dipakai untuk masuk.')
            ->line('Jika Anda tidak melakukan perubahan ini, segera hubungi pengelola DevFlow.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}
