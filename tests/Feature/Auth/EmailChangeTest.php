<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\EmailChangeCode;
use App\Notifications\EmailChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EmailChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_changing_email_keeps_the_old_address_until_the_new_one_is_confirmed(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'old@example.test']);

        $this->actingAs($user)->patch(route('settings.profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'New@Example.test',
        ])->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('old@example.test', $user->email);
        $this->assertSame('new@example.test', $user->pending_email);

        $code = $this->codeSentTo('new@example.test');
        Notification::assertNotSentTo($user, EmailChangeCode::class);

        $this->post(route('settings.email.confirm'), ['code' => $code === '000000' ? '111111' : '000000'])
            ->assertSessionHasErrors('code');
        $this->assertSame('old@example.test', $user->fresh()->email);

        $this->post(route('settings.email.confirm'), ['code' => $code])->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('new@example.test', $user->email);
        $this->assertNull($user->pending_email);
        $this->assertNotNull($user->email_verified_at);
        Notification::assertSentTo(new AnonymousNotifiable, EmailChanged::class, function (EmailChanged $notification, array $channels, AnonymousNotifiable $notifiable): bool {
            return $notifiable->routes['mail'] === 'old@example.test' && $notification->newEmail === 'new@example.test';
        });
    }

    public function test_pending_email_is_rejected_when_another_account_claims_it_before_confirmation(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'old@example.test']);

        $this->actingAs($user)->patch(route('settings.profile.update'), [
            'name' => $user->name,
            'email' => 'contested@example.test',
        ])->assertSessionHasNoErrors();
        $code = $this->codeSentTo('contested@example.test');

        User::factory()->create(['email' => 'contested@example.test']);

        $this->post(route('settings.email.confirm'), ['code' => $code])->assertSessionHasErrors('email');

        $user->refresh();
        $this->assertSame('old@example.test', $user->email);
        $this->assertNull($user->pending_email);
    }

    public function test_cancelling_a_pending_email_change_invalidates_its_code(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'old@example.test']);

        $this->actingAs($user)->patch(route('settings.profile.update'), [
            'name' => $user->name,
            'email' => 'typo@example.test',
        ]);
        $code = $this->codeSentTo('typo@example.test');

        $this->delete(route('settings.email.cancel'))->assertSessionHasNoErrors();
        $this->post(route('settings.email.confirm'), ['code' => $code]);

        $user->refresh();
        $this->assertSame('old@example.test', $user->email);
        $this->assertNull($user->pending_email);
    }

    private function codeSentTo(string $email): string
    {
        $code = null;

        Notification::assertSentTo(new AnonymousNotifiable, EmailChangeCode::class, function (EmailChangeCode $notification, array $channels, AnonymousNotifiable $notifiable) use ($email, &$code): bool {
            if ($notifiable->routes['mail'] !== $email) {
                return false;
            }

            $code = $notification->code;

            return true;
        });

        return $code;
    }
}
