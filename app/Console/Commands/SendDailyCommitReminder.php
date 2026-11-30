<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\DailyCommitReminder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

#[Signature('devflow:send-daily-commit-reminders')]
#[Description('Send configured daily commit reminders')]
class SendDailyCommitReminder extends Command
{
    public function handle(): int
    {
        $sentCount = 0;
        $runAt = Carbon::now('UTC');

        User::query()
            ->where('preferences->notifications->daily_commit_reminder', true)
            ->orderBy('id')
            ->chunkById(100, function ($users) use (&$sentCount, $runAt): void {
                foreach ($users as $user) {
                    $timezone = $user->timezone ?: 'Asia/Jakarta';
                    $localNow = $runAt->copy()->timezone($timezone);
                    $preferences = data_get($user->preferences, 'notifications', []);

                    if (($preferences['reminder_time'] ?? '09:00') !== $localNow->format('H:i')) {
                        continue;
                    }

                    $reminderDate = $localNow->toDateString();
                    $alreadySent = $user->notifications()
                        ->where('type', DailyCommitReminder::class)
                        ->where('data->reminder_date', $reminderDate)
                        ->exists();

                    if ($alreadySent) {
                        continue;
                    }

                    $user->notify(new DailyCommitReminder($reminderDate));
                    $sentCount++;
                }
            });

        $this->info("Sent {$sentCount} daily commit reminders.");

        return self::SUCCESS;
    }
}
