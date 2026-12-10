<?php

namespace App\Services\Today;

use App\Models\FocusItem;
use App\Models\Routine;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * Builds the data for the single "Hari ini" page: priorities, agenda, capacity,
 * routines, reflection and the focus picker for one local day.
 */
class TodayPlanner
{
    /**
     * @return array<string, mixed>
     */
    public function forDay(User $user, CarbonInterface $date): array
    {
        $timezone = $user->timezone ?: 'Asia/Jakarta';
        $localDate = $date->copy()->timezone($timezone)->toDateString();
        $dayStartUtc = $date->copy()->timezone($timezone)->startOfDay()->utc();
        $dayEndUtc = $date->copy()->timezone($timezone)->endOfDay()->utc();
        $focusedIds = FocusItem::query()->where('user_id', $user->id)->whereDate('focus_date', $localDate)->pluck('task_id');
        $tasks = Task::query()->where(function ($query) use ($user): void {
            $query->where(fn ($personal) => $personal->where('owner_id', $user->id)->whereNull('project_id'))
                ->orWhereHas('project.workspace', fn ($workspace) => $workspace->accessibleTo($user->id));
        })->whereNot('status', 'done')->where(function ($query) use ($localDate, $focusedIds, $dayStartUtc, $dayEndUtc): void {
            $query->whereDate('due_date', $localDate)->orWhereIn('id', $focusedIds)
                ->orWhereBetween('scheduled_at', [$dayStartUtc, $dayEndUtc]);
        })->with('project:id,name')->orderByRaw("CASE priority WHEN 'high' THEN 0 WHEN 'normal' THEN 1 WHEN 'low' THEN 2 ELSE 3 END")
            ->orderBy('scheduled_at')->orderBy('due_date')->get();
        $routines = $user->routines()->where('status', 'active')->with(['checkIns' => fn ($query) => $query->whereDate('occurred_on', $localDate)])
            ->orderBy('preferred_time')->get()->filter(fn (Routine $routine) => $this->routineApplies($routine, $date));
        $events = $user->calendarEvents()->where('status', 'planned')->whereBetween('starts_at', [$dayStartUtc, $dayEndUtc])->orderBy('starts_at')->get();
        $reflection = $user->dailyReflections()->whereDate('reflection_date', $localDate)->first();
        $completedToday = Task::query()->whereNotNull('completed_at')->whereDate('completed_at', $localDate)
            ->where(fn ($query) => $query->where('owner_id', $user->id)->orWhereHas('project.workspace', fn ($workspace) => $workspace->accessibleTo($user->id)))->count();
        $focusOrder = data_get($user->preferences ?? [], 'focus_order', []);
        $priorityTasks = $tasks->whereIn('id', $focusedIds)
            ->sortBy(fn (Task $task): int => (($position = array_search($task->id, $focusOrder, true)) === false) ? PHP_INT_MAX : $position)
            ->take(3)->values();
        $unscheduledTasks = $tasks->whereNull('scheduled_at')->values();
        $linkedTaskIds = $events->pluck('task_id')->filter()->all();
        $plannedMinutes = $events->sum(fn ($event) => max(0, (int) $event->starts_at->diffInMinutes($event->ends_at)));
        $agendaItems = collect();
        foreach ($events as $event) {
            $agendaItems->push([
                'kind' => 'event',
                'model' => $event,
                'starts_at' => $event->starts_at->timezone($timezone),
                'ends_at' => $event->ends_at->timezone($timezone),
            ]);
        }
        foreach ($tasks->whereNotNull('scheduled_at')->whereNotIn('id', $linkedTaskIds) as $task) {
            $plannedMinutes += (int) ($task->estimated_minutes ?: 30);
            $agendaItems->push([
                'kind' => 'task',
                'model' => $task,
                'starts_at' => $task->scheduled_at->timezone($timezone),
                'ends_at' => $task->scheduled_at->timezone($timezone)->addMinutes($task->estimated_minutes ?: 30),
            ]);
        }
        $agendaItems = $agendaItems->sortBy('starts_at')->values();

        $workSchedule = data_get($user->preferences ?? [], 'work_schedule', ['start' => '09:00', 'end' => '17:00']);
        $availableMinutes = max(0, ((int) substr($workSchedule['end'] ?? '17:00', 0, 2) * 60 + (int) substr($workSchedule['end'] ?? '17:00', 3, 2)) - ((int) substr($workSchedule['start'] ?? '09:00', 0, 2) * 60 + (int) substr($workSchedule['start'] ?? '09:00', 3, 2)));
        $plannedLoadPercent = $availableMinutes > 0 ? min(100, (int) round($plannedMinutes / $availableMinutes * 100)) : 0;

        return compact('tasks', 'priorityTasks', 'unscheduledTasks', 'agendaItems', 'routines', 'events', 'reflection', 'completedToday', 'date', 'localDate', 'timezone', 'plannedMinutes', 'availableMinutes', 'plannedLoadPercent') + [
            'focusSelectedIds' => $focusedIds->map(fn ($id): int => (int) $id)->all(),
            'focusCandidates' => $this->focusCandidates($user),
        ];
    }

    /**
     * Open personal tasks and tasks of active projects the user can pick as today's focus.
     *
     * @return Collection<int, Task>
     */
    public function focusCandidates(User $user): Collection
    {
        return Task::query()
            ->where(function ($query) use ($user): void {
                $query->where(fn ($personal) => $personal->where('owner_id', $user->id)->whereNull('project_id'))
                    ->orWhereHas('project.workspace', fn ($workspace) => $workspace->accessibleTo($user->id));
            })
            ->where(fn ($query) => $query->whereNull('project_id')->orWhereHas('project', fn ($project) => $project->where('status', 'active')))
            ->whereNotIn('status', ['done', 'blocked'])
            ->with('project')
            ->orderByRaw("CASE priority WHEN 'high' THEN 0 WHEN 'normal' THEN 1 WHEN 'low' THEN 2 ELSE 3 END")
            ->orderBy('due_date')
            ->limit(30)->get();
    }

    private function routineApplies(Routine $routine, CarbonInterface $date): bool
    {
        return $routine->frequency === 'daily'
            || in_array((int) $date->format('N'), $routine->days_of_week ?? [], true);
    }
}
