<?php

namespace App\Providers;

use App\Models\User;
use App\Services\WorkspaceInvitationService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->acceptPendingInvitationsOnceEmailIsVerified();

        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(30)->by('login-ip:'.$request->ip()),
            Limit::perMinute(5)->by('login-account:'.hash('sha256', Str::lower(is_string($request->input('email')) ? $request->input('email') : '').'|'.$request->ip())),
        ]);
        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(5)->by('register:'.$request->ip())
        );
        RateLimiter::for('commit-hook', function (Request $request) {
            $token = $request->bearerToken();
            $tokenKey = is_string($token) ? hash('sha256', $token) : 'missing';

            return [
                Limit::perMinute(8)->by('commit-hook-token:'.$tokenKey),
                Limit::perMinute(30)->by('commit-hook-ip:'.$request->ip()),
            ];
        });
    }

    /**
     * Pending workspace invitations become memberships as soon as the invitee proves they own the invited email,
     * whichever flow verified it.
     */
    private function acceptPendingInvitationsOnceEmailIsVerified(): void
    {
        $acceptPending = function (User $user): void {
            if ($user->email_verified_at === null) {
                return;
            }

            DB::afterCommit(fn () => app(WorkspaceInvitationService::class)->acceptPendingFor($user->fresh() ?? $user));
        };

        User::created($acceptPending);
        User::updated(function (User $user) use ($acceptPending): void {
            if ($user->wasChanged('email_verified_at')) {
                $acceptPending($user);
            }
        });
    }
}
