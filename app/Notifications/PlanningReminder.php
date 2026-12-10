<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PlanningReminder extends Notification
{
    /**
     * @param  'task_reminders'|'routine_reminders'|'learning_reminders'|'weekly_review_reminder'  $kind
     */
    public function __construct(
        public string $kind,
        public string $reminderDate,
        public string $title,
        public string $message,
        public string $url,
    ) {}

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
            ->subject("{$this->title} - DevFlow")
            ->greeting("Halo {$notifiable->name},")
            ->line($this->message)
            ->action('Buka DevFlow', url($this->url));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'event' => 'planning.reminder.'.$this->kind,
            'kind' => $this->kind,
            'title' => $this->title,
            'message' => $this->message,
            'url' => $this->url,
            'reminder_date' => $this->reminderDate,
        ];
    }
}
