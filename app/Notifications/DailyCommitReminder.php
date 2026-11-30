<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DailyCommitReminder extends Notification
{
    public function __construct(public string $reminderDate) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (data_get($notifiable->preferences, 'notifications.reminder_channel', 'in_app') === 'email') {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pengingat commit harian DevFlow')
            ->greeting("Halo {$notifiable->name},")
            ->line('Jangan lupa melakukan commit hari ini agar streak-mu tetap terjaga.')
            ->action('Buka DevFlow', route('dashboard'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'event' => 'commit.reminder.daily',
            'title' => 'Saatnya commit hari ini',
            'message' => 'Jangan lupa melakukan commit hari ini agar streak-mu tetap terjaga.',
            'url' => route('dashboard', [], false),
            'reminder_date' => $this->reminderDate,
        ];
    }
}
