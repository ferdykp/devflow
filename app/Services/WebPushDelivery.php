<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Throwable;

class WebPushDelivery
{
    /**
     * @param  array<string, mixed>|null  $payload
     */
    public function sendToUser(User $user, ?array $payload, ?string $endpointHash = null): int
    {
        $subject = config('services.webpush.subject');
        $publicKey = config('services.webpush.public_key');
        $privateKey = config('services.webpush.private_key');

        if (! is_string($subject) || ! is_string($publicKey) || ! is_string($privateKey)
            || $subject === '' || $publicKey === '' || $privateKey === '') {
            Log::warning('DevFlow push delivery skipped because VAPID configuration is incomplete.', [
                'user_id' => $user->id,
                'subject_configured' => is_string($subject) && $subject !== '',
                'public_key_configured' => is_string($publicKey) && $publicKey !== '',
                'private_key_configured' => is_string($privateKey) && $privateKey !== '',
            ]);

            return 0;
        }

        try {
            $subscriptionQuery = DB::table('push_subscriptions')->where('user_id', $user->id);

            if ($endpointHash !== null) {
                $subscriptionQuery->where('endpoint_hash', $endpointHash);
            }

            $subscriptions = $subscriptionQuery->get();
        } catch (Throwable $exception) {
            Log::warning('DevFlow could not load push subscriptions.', [
                'user_id' => $user->id,
                'exception_type' => $exception::class,
            ]);

            return 0;
        }

        if ($subscriptions->isEmpty()) {
            Log::warning('DevFlow push delivery skipped because no matching subscription exists.', [
                'user_id' => $user->id,
                'endpoint_hash_filter_applied' => $endpointHash !== null,
            ]);

            return 0;
        }

        try {
            $webPush = new WebPush(
                ['VAPID' => ['subject' => $subject, 'publicKey' => $publicKey, 'privateKey' => $privateKey]],
                ['TTL' => 3600, 'urgency' => 'high', 'topic' => 'daily-commit', 'contentType' => 'application/json'],
            );
        } catch (Throwable $exception) {
            Log::warning('DevFlow Web Push configuration is invalid.', [
                'exception_type' => $exception::class,
            ]);

            return 0;
        }
        $subscriptionIdsByEndpoint = [];

        foreach ($subscriptions as $storedSubscription) {
            try {
                $endpoint = Crypt::decryptString($storedSubscription->endpoint);
                $subscriptionIdsByEndpoint[$endpoint] = $storedSubscription->id;

                $webPush->queueNotification(
                    Subscription::create([
                        'endpoint' => $endpoint,
                        'keys' => [
                            'p256dh' => $storedSubscription->public_key,
                            'auth' => Crypt::decryptString($storedSubscription->auth_token),
                        ],
                        'contentEncoding' => $storedSubscription->content_encoding,
                    ]),
                    $payload === null ? null : json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
                );
            } catch (Throwable $exception) {
                Log::warning('DevFlow could not prepare a push subscription.', [
                    'user_id' => $user->id,
                    'subscription_id' => $storedSubscription->id,
                    'exception_type' => $exception::class,
                ]);
            }
        }

        $sentCount = 0;

        try {
            foreach ($webPush->flush() as $report) {
                $subscriptionId = $subscriptionIdsByEndpoint[$report->getEndpoint()] ?? null;
                $statusCode = $report->getResponse()?->getStatusCode();
                $endpointHost = parse_url($report->getEndpoint(), PHP_URL_HOST);

                if ($report->isSuccess()) {
                    $sentCount++;

                    Log::info('DevFlow push service accepted delivery.', [
                        'user_id' => $user->id,
                        'subscription_id' => $subscriptionId,
                        'endpoint_host' => $endpointHost,
                        'status_code' => $statusCode,
                    ]);

                    continue;
                }

                if ($report->isSubscriptionExpired() && $subscriptionId !== null) {
                    Log::warning('DevFlow push subscription expired.', [
                        'user_id' => $user->id,
                        'subscription_id' => $subscriptionId,
                        'endpoint_host' => $endpointHost,
                        'status_code' => $statusCode,
                    ]);

                    DB::table('push_subscriptions')->where('id', $subscriptionId)->delete();

                    continue;
                }

                Log::warning('DevFlow push delivery failed.', [
                    'user_id' => $user->id,
                    'subscription_id' => $subscriptionId,
                    'endpoint_host' => $endpointHost,
                    'status_code' => $statusCode,
                    'reason' => $report->getReason(),
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('DevFlow push delivery could not reach the push service.', [
                'user_id' => $user->id,
                'exception_type' => $exception::class,
            ]);
        }

        return $sentCount;
    }
}
