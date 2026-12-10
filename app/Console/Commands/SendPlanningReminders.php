<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\PlanningReminder;
use App\Services\PlanningReminderService;
use App\Services\WebPushDelivery;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

#[Signature('devflow:send-planning-reminders')]
#[Description('Send the task, routine, learning and weekly review reminders users switched on')]
class SendPlanningReminders extends Command
{
    public function handle(PlanningReminderService $reminders, WebPushDelivery $webPushDelivery): int
    {
        $sentCount = 0;
        $runAt = Carbon::now('UTC')->toImmutable();

        User::query()
            ->where(function ($query): void {
                foreach (PlanningReminderService::KINDS as $kind) {
                    $query->orWhere("preferences->notifications->{$kind}", true);
                }
            })
            ->orderBy('id')
            ->chunkById(100, function ($users) use (&$sentCount, $runAt, $reminders, $webPushDelivery): void {
                foreach ($users as $user) {
                    $preferences = data_get($user->preferences, 'notifications', []);
                    $localNow = $runAt->timezone($user->timezone ?: 'Asia/Jakarta');

                    if ($localNow->format('H:i') < ($preferences['reminder_time'] ?? '09:00')) {
                        continue;
                    }

                    foreach (PlanningReminderService::KINDS as $kind) {
                        if (($preferences[$kind] ?? false) !== true || ! $reminders->isScheduledOn($kind, $localNow)) {
                            continue;
                        }

                        $periodKey = $reminders->periodKey($kind, $localNow);
                        $alreadySent = $user->notifications()
                            ->where('type', PlanningReminder::class)
                            ->where('data->kind', $kind)
                            ->where('data->reminder_date', $periodKey)
                            ->exists();

                        if ($alreadySent) {
                            continue;
                        }

                        $content = $reminders->build($kind, $user, $localNow);

                        if ($content === null) {
                            continue;
                        }

                        try {
                            $user->notify(new PlanningReminder($kind, $periodKey, $content['title'], $content['message'], $content['url']));
                            $sentCount++;
                        } catch (\Throwable $exception) {
                            Log::warning('DevFlow could not create a planning reminder.', [
                                'user_id' => $user->id,
                                'kind' => $kind,
                                'exception_type' => $exception::class,
                            ]);

                            continue;
                        }

                        if (! DB::table('push_subscriptions')->where('user_id', $user->id)->exists()) {
                            continue;
                        }

                        try {
                            $webPushDelivery->sendToUser($user, [
                                'title' => $content['title'],
                                'body' => $content['message'],
                                'url' => url($content['url']),
                                'tag' => 'planning-'.$kind,
                            ]);
                        } catch (\Throwable $exception) {
                            Log::warning('DevFlow could not push a planning reminder.', [
                                'user_id' => $user->id,
                                'kind' => $kind,
                                'exception_type' => $exception::class,
                            ]);
                        }
                    }
                }
            });

        $this->info("Sent {$sentCount} planning reminders.");

        return self::SUCCESS;
    }
}
