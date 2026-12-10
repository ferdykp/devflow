<?php

namespace App\Services;

use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceInvitation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WorkspaceInvitationService
{
    /**
     * Join every workspace that has a pending, unexpired invitation for the user's email.
     * Call it only once the user has proven they own that email address.
     *
     * @return int The number of workspaces joined.
     */
    public function acceptPendingFor(User $user): int
    {
        if ($user->email_verified_at === null) {
            return 0;
        }

        $email = Str::lower($user->email);
        $workspaceIds = WorkspaceInvitation::query()
            ->where('email', $email)
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->distinct()
            ->pluck('workspace_id');
        $joined = 0;

        foreach ($workspaceIds as $workspaceId) {
            $joined += DB::transaction(function () use ($workspaceId, $email, $user): int {
                // Membership changes serialize on the workspace, like manual acceptance and revocation.
                $workspace = Workspace::query()->whereKey($workspaceId)->lockForUpdate()->first();
                $invitation = $workspace?->invitations()
                    ->where('email', $email)
                    ->whereNull('accepted_at')
                    ->where('expires_at', '>', now())
                    ->lockForUpdate()
                    ->first();

                if ($invitation === null) {
                    return 0;
                }

                if ($workspace->user_id !== $user->id) {
                    $workspace->members()->syncWithoutDetaching([$user->id]);
                }
                $invitation->update(['accepted_at' => now()]);

                return 1;
            });
        }

        return $joined;
    }
}
