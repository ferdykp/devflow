<?php

namespace App\Http\Controllers;

use App\Services\WebPushDelivery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PushSubscriptionController extends Controller
{
    public function test(Request $request, WebPushDelivery $webPushDelivery): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'url', 'starts_with:https://', 'max:4096'],
            'test_id' => ['nullable', 'uuid'],
            'without_payload' => ['nullable', 'boolean'],
        ]);

        $withoutPayload = (bool) ($data['without_payload'] ?? false);
        $payload = $withoutPayload ? null : [
            'title' => 'Notifikasi DevFlow berhasil',
            'body' => 'Push dari perangkat ini sudah diterima.',
            'url' => route('settings.index'),
            'tag' => 'devflow-push-test',
            'test_id' => $data['test_id'],
        ];

        $acceptedCount = $webPushDelivery->sendToUser($request->user(), $payload, hash('sha256', $data['endpoint']));

        if ($acceptedCount === 0) {
            return response()->json([
                'message' => 'Layanan push belum menerima notifikasi untuk perangkat ini. Periksa langganan dan log server.',
            ], 422);
        }

        return response()->json([
            'message' => $withoutPayload
                ? 'Layanan push menerima tes tanpa payload. Periksa panel notifikasi HP.'
                : 'Layanan push menerima tes untuk perangkat ini. Menunggu konfirmasi dari HP…',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'url', 'starts_with:https://', 'max:4096'],
            'keys' => ['required', 'array'],
            'keys.p256dh' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]+={0,2}$/', 'max:255'],
            'keys.auth' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]+={0,2}$/', 'max:255'],
            'contentEncoding' => ['nullable', 'string', Rule::in(['aes128gcm'])],
        ]);

        $endpointHost = parse_url($data['endpoint'], PHP_URL_HOST);
        $endpointPort = parse_url($data['endpoint'], PHP_URL_PORT);
        if (! is_string($endpointHost) || ($endpointPort !== null && $endpointPort !== 443)
            || ! $this->isSupportedPushHost(Str::lower($endpointHost))) {
            throw ValidationException::withMessages([
                'endpoint' => 'Endpoint push tidak didukung.',
            ]);
        }

        DB::table('push_subscriptions')->updateOrInsert(
            ['endpoint_hash' => hash('sha256', $data['endpoint'])],
            [
                'user_id' => $request->user()->id,
                'endpoint' => Crypt::encryptString($data['endpoint']),
                'public_key' => $data['keys']['p256dh'],
                'auth_token' => Crypt::encryptString($data['keys']['auth']),
                'content_encoding' => $data['contentEncoding'] ?? 'aes128gcm',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );

        return response()->json(['message' => 'Notifikasi push diaktifkan pada perangkat ini.']);
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'url', 'starts_with:https://', 'max:4096'],
        ]);

        DB::table('push_subscriptions')
            ->where('user_id', $request->user()->id)
            ->where('endpoint_hash', hash('sha256', $data['endpoint']))
            ->delete();

        return response()->json(['message' => 'Notifikasi push dinonaktifkan pada perangkat ini.']);
    }

    private function isSupportedPushHost(string $host): bool
    {
        return in_array($host, [
            'fcm.googleapis.com',
            'web.push.apple.com',
            'push.services.mozilla.com',
            'updates.push.services.mozilla.com',
        ], true)
            || Str::endsWith($host, [
                '.push.services.mozilla.com',
                '.push.apple.com',
                '.notify.windows.com',
            ]);
    }
}
