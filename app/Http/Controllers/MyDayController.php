<?php

namespace App\Http\Controllers;

use App\Models\DailyReflection;
use App\Models\FocusItem;
use App\Models\Task;
use App\Models\TaskHistoryEntry;
use App\Services\TaskRecurrenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MyDayController extends Controller
{
    /**
     * The day plan now lives on the "Hari ini" page; keep old links (and their date) working.
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('dashboard', array_filter(['date' => $request->query('date')]));
    }

    public function complete(Request $request, int $task, TaskRecurrenceService $recurrenceService): RedirectResponse|JsonResponse
    {
        $taskModel = $this->accessibleTask($request, $task);
        $previousStatus = $taskModel->status;
        $taskModel->update(['status' => 'done', 'completed_at' => now()]);
        $recurrenceService->createNextOccurrence($taskModel, $request->user());
        TaskHistoryEntry::query()->create(['task_id' => $taskModel->id, 'user_id' => $request->user()->id, 'action' => 'completed', 'from_status' => $previousStatus, 'to_status' => 'done']);
        FocusItem::query()->where('user_id', $request->user()->id)->where('task_id', $taskModel->id)->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Tugas selesai.', 'task' => ['id' => $taskModel->id, 'status' => 'done']]);
        }

        return back()->with('success', 'Tugas selesai.');
    }

    public function defer(Request $request, int $task): RedirectResponse
    {
        $taskModel = $this->accessibleTask($request, $task);
        $data = $request->validate(['due_date' => ['required', 'date', 'after_or_equal:today']]);
        $taskModel->update(['due_date' => $data['due_date'], 'scheduled_at' => null]);

        return back()->with('success', 'Tugas dijadwalkan ulang.');
    }

    public function reflect(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reflection' => ['nullable', 'string', 'max:4000'],
            'reflection_date' => ['required', 'date'],
        ]);
        DailyReflection::query()->updateOrCreate(
            ['owner_id' => $request->user()->id, 'reflection_date' => $data['reflection_date']],
            ['reflection' => $data['reflection'] ?? null],
        );

        return back()->with('success', 'Refleksi harian tersimpan.');
    }

    public function routineCheckIn(Request $request, int $routine): RedirectResponse|JsonResponse
    {
        $routineModel = $request->user()->routines()->findOrFail($routine);
        $data = $request->validate([
            'status' => ['required', Rule::in(['completed', 'skipped'])],
            'activity_level' => ['nullable', Rule::in(['minimum', 'normal', 'extended'])],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        DB::transaction(function () use ($routineModel, $data, $request): void {
            $lockedRoutine = $request->user()->routines()->lockForUpdate()->findOrFail($routineModel->id);
            $lockedRoutine->checkIns()->updateOrCreate(
                ['occurred_on' => today($request->user()->timezone ?: 'Asia/Jakarta')->toDateString()],
                $data,
            );
        });

        $message = $data['status'] === 'completed' ? 'Rutinitas dicatat selesai.' : 'Rutinitas dilewati untuk hari ini.';
        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'status' => $data['status']]);
        }

        return back()->with('success', $message);
    }

    private function accessibleTask(Request $request, int $taskId): Task
    {
        $userId = $request->user()->id;

        return Task::query()->whereKey($taskId)->whereNot('status', 'done')
            ->where(fn ($query) => $query->where(fn ($personal) => $personal->where('owner_id', $userId)->whereNull('project_id'))
                ->orWhereHas('project.workspace', fn ($workspace) => $workspace->accessibleTo($userId)))
            ->firstOrFail();
    }
}
