<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceInvitation;
use App\Notifications\EmailVerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PendingWorkspaceInvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitee_without_an_account_joins_the_workspace_once_they_register_and_verify_their_email(): void
    {
        Notification::fake();
        $workspace = Workspace::factory()->create();
        $this->actingAs($workspace->user)
            ->post(route('workspaces.invitations.store', $workspace), ['email' => 'New.Member@Example.test'])
            ->assertSessionHasNoErrors();
        auth()->logout();

        $this->post(route('register'), [
            'name' => 'New Member',
            'email' => 'new.member@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'));
        $user = User::query()->where('email', 'new.member@example.test')->firstOrFail();

        $this->assertFalse($workspace->members()->where('users.id', $user->id)->exists());

        $code = null;
        Notification::assertSentTo($user, EmailVerificationCode::class, function (EmailVerificationCode $notification) use (&$code): bool {
            $code = $notification->code;

            return true;
        });
        $this->post(route('verification.verify'), ['code' => $code])->assertRedirect(route('onboarding.welcome'));

        $this->assertTrue($workspace->members()->where('users.id', $user->id)->exists());
        $this->assertNotNull($workspace->invitations()->sole()->accepted_at);
        $this->get(route('onboarding.welcome'))->assertOk()->assertSee($workspace->name);
    }

    public function test_unverified_expired_and_revoked_invitations_grant_no_membership(): void
    {
        $workspace = Workspace::factory()->create();
        WorkspaceInvitation::factory()->for($workspace)->create(['email' => 'unverified@example.test']);
        WorkspaceInvitation::factory()->for($workspace)->create(['email' => 'expired@example.test', 'expires_at' => now()->subMinute()]);
        $revoked = WorkspaceInvitation::factory()->for($workspace)->create(['email' => 'revoked@example.test']);
        $revoked->delete();

        $unverified = User::factory()->unverified()->create(['email' => 'unverified@example.test']);
        User::factory()->create(['email' => 'expired@example.test']);
        User::factory()->create(['email' => 'revoked@example.test']);

        $this->assertSame(0, $workspace->members()->count());
        $this->assertNull($workspace->invitations()->where('email', 'unverified@example.test')->sole()->accepted_at);

        $unverified->forceFill(['email_verified_at' => now()])->save();

        $this->assertTrue($workspace->members()->where('users.id', $unverified->id)->exists());
        $this->assertSame(1, $workspace->members()->count());
    }
}
