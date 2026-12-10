<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\EmailChangeCode;
use App\Notifications\EmailChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class EmailChangeService
{
    /**
     * Hold the new address as pending and send a code to it. The account email does not change yet.
     */
    public function request(User $user, string $newEmail): string
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $now = now();

        DB::transaction(function () use ($user, $newEmail, $code, $now): void {
            $user->forceFill(['pending_email' => Str::lower($newEmail)])->save();

            DB::table('email_verification_codes')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'code_hash' => Hash::make($code),
                    'expires_at' => $now->copy()->addMinutes(10),
                    'attempts' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        });

        Notification::route('mail', $user->pending_email)->notify(new EmailChangeCode($code));

        return $code;
    }

    /**
     * Apply the pending address when the code sent to it is correct.
     *
     * @return 'confirmed'|'invalid_code'|'taken'|'none'
     */
    public function confirm(User $user, string $code): string
    {
        $previousEmail = $user->email;

        $result = DB::transaction(function () use ($user, $code): string {
            $user = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($user->pending_email === null) {
                return 'none';
            }

            $challenge = DB::table('email_verification_codes')
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ($challenge === null || now()->greaterThanOrEqualTo($challenge->expires_at) || $challenge->attempts >= 5) {
                return 'invalid_code';
            }

            DB::table('email_verification_codes')->where('user_id', $user->id)->increment('attempts');

            if (! Hash::check($code, $challenge->code_hash)) {
                return 'invalid_code';
            }

            DB::table('email_verification_codes')->where('user_id', $user->id)->delete();

            $taken = User::query()
                ->whereKeyNot($user->id)
                ->whereRaw('LOWER(email) = ?', [$user->pending_email])
                ->exists();

            if ($taken) {
                $user->forceFill(['pending_email' => null])->save();

                return 'taken';
            }

            $user->forceFill([
                'email' => $user->pending_email,
                'email_verified_at' => now(),
                'pending_email' => null,
            ])->save();

            return 'confirmed';
        });

        $user->refresh();

        if ($result === 'confirmed' && $previousEmail !== $user->email) {
            Notification::route('mail', $previousEmail)->notify(new EmailChanged($user->email));
        }

        return $result;
    }

    public function cancel(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $user->forceFill(['pending_email' => null])->save();
            DB::table('email_verification_codes')->where('user_id', $user->id)->delete();
        });
    }
}
