<?php

namespace App\Services;

use App\Models\LearningLesson;
use App\Models\Routine;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * Builds the content of the planning reminders a user can switch on in settings.
 * Each builder returns null when there is nothing worth reminding about.
 */
class PlanningReminderService
{
    public const KINDS = ['task_reminders', 'routine_reminders', 'learning_reminders', 'weekly_review_reminder'];

    /**
     * The date a reminder belongs to, so that each kind is sent at most once per period.
     */
    public function periodKey(string $kind, CarbonImmutable $localNow): string
    {
        return $kind === 'weekly_review_reminder'
            ? $localNow->startOfWeek()->toDateString()
            : $localNow->toDateString();
    }

    /**
     * Whether the reminder may be sent on this local day at all.
     */
    public function isScheduledOn(string $kind, CarbonImmutable $localNow): bool
    {
        // The weekly review page reviews the previous week, so the reminder goes out on Mondays.
        return $kind !== 'weekly_review_reminder' || $localNow->isMonday();
    }

    /**
     * @return array{title: string, message: string, url: string}|null
     */
    public function build(string $kind, User $user, CarbonImmutable $localNow): ?array
    {
        return match ($kind) {
            'task_reminders' => $this->taskReminder($user, $localNow),
            'routine_reminders' => $this->routineReminder($user, $localNow),
            'learning_reminders' => $this->learningReminder($user, $localNow),
            'weekly_review_reminder' => $this->weeklyReviewReminder($user, $localNow),
            default => null,
        };
    }

    /**
     * @return array{title: string, message: string, url: string}|null
     */
    private function taskReminder(User $user, CarbonImmutable $localNow): ?array
    {
        $today = $localNow->toDateString();
        $tasks = Task::query()
            ->where(function ($query) use ($user): void {
                $query->where(fn ($personal) => $personal->where('owner_id', $user->id)->whereNull('project_id'))
                    ->orWhere(fn ($assigned) => $assigned->where('assignee_id', $user->id)
                        ->whereHas('project.workspace', fn ($workspace) => $workspace->accessibleTo($user->id)));
            })
            ->whereNot('status', 'done')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<=', $today)
            ->get(['id', 'due_date']);

        if ($tasks->isEmpty()) {
            return null;
        }

        $dueToday = $tasks->filter(fn (Task $task): bool => $task->due_date->toDateString() === $today)->count();
        $overdue = $tasks->count() - $dueToday;
        $parts = array_filter([
            $dueToday > 0 ? "{$dueToday} tugas jatuh tempo hari ini" : null,
            $overdue > 0 ? "{$overdue} tugas sudah lewat tenggat" : null,
        ]);

        return [
            'title' => 'Tugas dan tenggat hari ini',
            'message' => 'Kamu punya '.implode(' dan ', $parts).'.',
            'url' => route('my-day.index', [], false),
        ];
    }

    /**
     * @return array{title: string, message: string, url: string}|null
     */
    private function routineReminder(User $user, CarbonImmutable $localNow): ?array
    {
        $today = $localNow->toDateString();
        $weekday = (int) $localNow->format('N');
        $pending = $user->routines()
            ->where('status', 'active')
            ->whereDoesntHave('checkIns', fn ($query) => $query->whereDate('occurred_on', $today))
            ->get(['id', 'title', 'frequency', 'days_of_week'])
            ->filter(fn (Routine $routine): bool => $routine->frequency === 'daily'
                || in_array($weekday, array_map('intval', $routine->days_of_week ?? []), true));

        if ($pending->isEmpty()) {
            return null;
        }

        $titles = $pending->take(3)->pluck('title')->implode(', ');
        $more = $pending->count() > 3 ? ' dan lainnya' : '';

        return [
            'title' => 'Rutinitas hari ini',
            'message' => "{$pending->count()} rutinitas belum dicatat hari ini: {$titles}{$more}.",
            'url' => route('my-day.index', [], false),
        ];
    }

    /**
     * @return array{title: string, message: string, url: string}|null
     */
    private function learningReminder(User $user, CarbonImmutable $localNow): ?array
    {
        $dueReviews = LearningLesson::query()
            ->whereHas('module.path', fn ($path) => $path->where('owner_id', $user->id)->where('status', 'active'))
            ->whereNotNull('next_review_at')
            ->where('next_review_at', '<=', $localNow->endOfDay()->utc())
            ->count();

        if ($dueReviews > 0) {
            return [
                'title' => 'Waktunya review materi',
                'message' => "{$dueReviews} materi belajar perlu direview hari ini.",
                'url' => route('learning.index', [], false),
            ];
        }

        $hasActivePath = $user->learningPaths()->where('status', 'active')->exists();
        $studiedToday = $user->learningSessions()->whereDate('occurred_on', $localNow->toDateString())->exists();

        if (! $hasActivePath || $studiedToday) {
            return null;
        }

        return [
            'title' => 'Waktunya belajar',
            'message' => 'Belum ada sesi belajar hari ini. Luangkan sebentar untuk topik yang sedang kamu pelajari.',
            'url' => route('learning.index', [], false),
        ];
    }

    /**
     * @return array{title: string, message: string, url: string}|null
     */
    private function weeklyReviewReminder(User $user, CarbonImmutable $localNow): ?array
    {
        $previousWeek = $localNow->startOfWeek()->subWeek()->toDateString();
        $alreadyReviewed = $user->weeklyReviews()
            ->whereDate('week_starts_on', $previousWeek)
            ->whereNotNull('reviewed_at')
            ->exists();

        if ($alreadyReviewed) {
            return null;
        }

        return [
            'title' => 'Review mingguan',
            'message' => 'Minggu baru sudah dimulai. Tinjau minggu lalu dan rencanakan minggu ini.',
            'url' => route('weekly-review.index', [], false),
        ];
    }
}
