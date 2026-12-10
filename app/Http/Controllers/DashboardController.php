<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;
use App\Services\Today\TodayPlanner;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The single "Hari ini" page: what used to be Ikhtisar, Rencana hari ini and Sesi fokus.
 */
class DashboardController extends Controller
{
    public function index(Request $request, TodayPlanner $planner): View
    {
        $user = $request->user();
        $timezone = $user->timezone ?: 'Asia/Jakarta';
        $date = $request->date('date') ?? now($timezone)->startOfDay();
        $day = $planner->forDay($user, $date);
        $today = $date->copy()->timezone($timezone)->startOfDay();

        $taskScope = fn ($query) => $query->where(fn ($visible) => $visible->where(fn ($personal) => $personal->where('owner_id', $user->id)->whereNull('project_id'))
            ->orWhereHas('project.workspace', fn ($workspace) => $workspace->accessibleTo($user->id)));
        $upcomingTasks = Task::query()->tap($taskScope)->whereNot('status', 'done')
            ->whereBetween('due_date', [$today->copy()->addDay()->toDateString(), $today->copy()->addDays(7)->toDateString()])
            ->with('project:id,name')->orderBy('due_date')->limit(8)->get();
        $openTasks = $taskScope(Task::query())->whereNot('status', 'done')->count();
        $projects = Project::query()->whereHas('workspace', fn ($workspace) => $workspace->accessibleTo($user->id))
            ->where('status', 'active')->with('workspace:id,name')->orderBy('name')->limit(5)->get();
        $activities = Activity::query()->whereHas('project.workspace', fn ($workspace) => $workspace->accessibleTo($user->id))
            ->with('project:id,name')->orderByDesc('occurred_at')->limit(6)->get();

        return view('dashboard.index', $day + compact('user', 'upcomingTasks', 'openTasks', 'projects', 'activities'));
    }
}
