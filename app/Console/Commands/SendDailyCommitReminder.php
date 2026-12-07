<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\DailyCommitReminder;
use App\Services\WebPushDelivery;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

#[Signature('devflow:send-daily-commit-reminders')]
#[Description('Send configured daily commit reminders')]
class SendDailyCommitReminder extends Command
{
    private const PUSH_RETRY_INTERVAL_SECONDS = 300;

    public function handle(WebPushDelivery $webPushDelivery): int
    {
        $acceptedPushCount = 0;
        $runAt = Carbon::now('UTC');

        User::query()
            ->where('preferences->notifications->daily_commit_reminder', true)
            ->orderBy('id')
            ->chunkById(100, function ($users) use (&$acceptedPushCount, $runAt, $webPushDelivery): void {
                foreach ($users as $user) {
                    $timezone = $user->timezone ?: 'Asia/Jakarta';
                    $localNow = $runAt->copy()->timezone($timezone);
                    $preferences = data_get($user->preferences, 'notifications', []);
                    $reminderTime = $preferences['reminder_time'] ?? '09:00';

                    if ($localNow->format('H:i') < $reminderTime) {
                        continue;
                    }

                    $reminderDate = $localNow->toDateString();
                    $notification = $user->notifications()
                        ->where('type', DailyCommitReminder::class)
                        ->where('data->reminder_date', $reminderDate)
                        ->first();

                    if ($notification === null) {
                        try {
                            $user->notify(new DailyCommitReminder($reminderDate));
                        } catch (\Throwable $exception) {
                            Log::warning('DevFlow could not create a daily commit notification.', [
                                'user_id' => $user->id,
                                'exception_type' => $exception::class,
                            ]);
                        }

                        $notification = $user->notifications()
                            ->where('type', DailyCommitReminder::class)
                            ->where('data->reminder_date', $reminderDate)
                            ->first();
                    }

                    if ($notification === null) {
                        continue;
                    }

                    $payload = [
                        'title' => 'Saatnya commit hari ini',
                        'body' => 'Jangan lupa melakukan commit hari ini agar streak-mu tetap terjaga.',
                        'url' => route('dashboard'),
                        'tag' => 'daily-commit-reminder',
                    ];
                    $deliveryState = data_get($notification->data, 'push_delivery', []);
                    $subscriptionHashes = DB::table('push_subscriptions')
                        ->where('user_id', $user->id)
                        ->pluck('endpoint_hash')
                        ->filter()
                        ->all();

                    if ($subscriptionHashes === []) {
                        $lastLoggedAt = data_get($deliveryState, 'no_subscriptions_logged_at');
                        $shouldLogMissingSubscription = ! is_string($lastLoggedAt)
                            || Carbon::parse($lastLoggedAt, 'UTC')->lessThanOrEqualTo(
                                $runAt->copy()->subSeconds(self::PUSH_RETRY_INTERVAL_SECONDS),
                            );

                        if ($shouldLogMissingSubscription) {
                            Log::warning('DevFlow daily reminder has no push subscriptions to deliver to.', [
                                'user_id' => $user->id,
                                'reminder_date' => $reminderDate,
                            ]);

                            $deliveryState['no_subscriptions_logged_at'] = $runAt->toIso8601String();
                            $notification->data = array_merge($notification->data, [
                                'push_delivery' => $deliveryState,
                            ]);
                            $notification->save();
                        }

                        continue;
                    }

                    foreach ($subscriptionHashes as $subscriptionHash) {
                        $endpointState = $deliveryState['endpoints'][$subscriptionHash] ?? [];

                        if (isset($endpointState['accepted_at'])) {
                            continue;
                        }

                        $lastAttemptAt = $endpointState['last_attempt_at'] ?? null;

                        if (is_string($lastAttemptAt)
                            && Carbon::parse($lastAttemptAt, 'UTC')->greaterThan(
                                $runAt->copy()->subSeconds(self::PUSH_RETRY_INTERVAL_SECONDS),
                            )) {
                            continue;
                        }

                        $endpointState['last_attempt_at'] = $runAt->toIso8601String();
                        $deliveryState['endpoints'][$subscriptionHash] = $endpointState;
                        $notification->data = array_merge($notification->data, [
                            'push_delivery' => $deliveryState,
                        ]);
                        $notification->save();

                        $acceptedCount = $webPushDelivery->sendToUser($user, $payload, $subscriptionHash);

                        if ($acceptedCount === 0) {
                            continue;
                        }

                        $deliveryState['endpoints'][$subscriptionHash]['accepted_at'] = $runAt->toIso8601String();
                        $notification->data = array_merge($notification->data, [
                            'push_delivery' => $deliveryState,
                        ]);
                        $notification->save();
                        $acceptedPushCount += $acceptedCount;
                    }
                }
            });

        $this->info("Accepted {$acceptedPushCount} daily commit reminder push deliveries.");

        return self::SUCCESS;
    }
}
