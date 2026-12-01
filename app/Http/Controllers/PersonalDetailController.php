<?php

namespace App\Http\Controllers;

use App\Models\LearningLesson;
use App\Models\Project;
use App\Models\Task;
use App\Support\TaskWorkflow;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonalDetailController extends Controller
{
    public function task(Request $request, int $task): View
    {
        $user = $request->user();
        $taskModel = Task::query()->whereKey($task)
            ->where(fn ($query) => $query->where(fn ($personal) => $personal->where('owner_id', $user->id)->whereNull('project_id'))
                ->orWhereHas('project.workspace', fn ($workspace) => $workspace->accessibleTo($user->id)))
            ->with(['project:id,name', 'learningLesson:id,title', 'assignee:id,name', 'history.user:id,name'])
            ->firstOrFail();

        return view('tasks.show', ['task' => $taskModel, 'statusGroups' => TaskWorkflow::groupedStatuses()]);
    }

    public function routine(Request $request, int $routine): View
    {
        $routineModel = $request->user()->routines()->with(['learningPath:id,title', 'checkIns' => fn ($query) => $query->latest('occurred_on')->limit(30)])
            ->findOrFail($routine);

        return view('routines.show', ['routine' => $routineModel]);
    }

    public function learningPath(Request $request, int $path): View
    {
        $pathModel = $request->user()->learningPaths()->with(['modules.lessons.materials'])
            ->findOrFail($path);

        return view('learning.path', ['path' => $pathModel]);
    }

    public function learningModule(Request $request, int $path, int $module): View
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $moduleModel = $pathModel->modules()->with('lessons.materials')->findOrFail($module);

        return view('learning.module', ['path' => $pathModel, 'module' => $moduleModel]);
    }

    public function lesson(Request $request, int $lesson): View
    {
        $lessonModel = LearningLesson::query()->whereHas('module.path', fn ($query) => $query->where('owner_id', $request->user()->id))
            ->with(['module.path', 'materials' => fn ($query) => $query->where('owner_id', $request->user()->id)])
            ->findOrFail($lesson);

        return view('learning.lesson', ['lesson' => $lessonModel]);
    }

    public function note(Request $request, int $note): View
    {
        $user = $request->user();
        $noteModel = $user->personalNotes()->with(['task:id,title', 'project:id,name', 'lesson:id,title'])->findOrFail($note);
        $projects = Project::query()->whereHas('workspace', fn ($workspace) => $workspace->accessibleTo($user->id))->orderBy('name')->get(['id', 'name']);
        $tasks = Task::query()->where(fn ($query) => $query->where('owner_id', $user->id)->whereNull('project_id')->orWhereHas('project.workspace', fn ($workspace) => $workspace->accessibleTo($user->id)))
            ->orderBy('title')->limit(100)->get(['id', 'title']);
        $lessons = LearningLesson::query()->whereHas('module.path', fn ($path) => $path->where('owner_id', $user->id))->orderBy('title')->get(['id', 'title']);

        return view('notes.edit', compact('projects', 'tasks', 'lessons') + ['note' => $noteModel]);
    }
}
