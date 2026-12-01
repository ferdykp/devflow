<?php

namespace App\Http\Controllers;

use App\Models\LearningLesson;
use App\Models\LearningMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LearningController extends Controller
{
    public function index(Request $request): View
    {
        $paths = $request->user()->learningPaths()->with('modules.lessons.materials')->orderBy('title')->get();

        return view('learning.index', compact('paths'));
    }

    public function createPath(): View
    {
        return view('learning.topic-form', ['path' => null]);
    }

    public function storePath(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);
        $path = $request->user()->learningPaths()->create($data + ['subject' => 'Pembelajaran', 'status' => 'active']);

        return redirect()->route('learning.paths.show', $path)->with('success', 'Topik pembelajaran dibuat.');
    }

    public function editPath(Request $request, int $path): View
    {
        return view('learning.topic-form', ['path' => $request->user()->learningPaths()->findOrFail($path)]);
    }

    public function updatePath(Request $request, int $path): RedirectResponse
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $pathModel->update($request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]));

        return redirect()->route('learning.paths.show', $pathModel)->with('success', 'Topik pembelajaran diperbarui.');
    }

    public function destroyPath(Request $request, int $path): RedirectResponse
    {
        $pathModel = $request->user()->learningPaths()->with('modules.lessons.materials')->findOrFail($path);
        $storagePaths = $pathModel->modules->flatMap(fn ($module) => $module->lessons)
            ->flatMap(fn ($lesson) => $lesson->materials)
            ->pluck('storage_path');

        DB::transaction(fn () => $pathModel->delete());
        Storage::disk('local')->delete($storagePaths->all());

        return redirect()->route('learning.index')->with('success', 'Topik dan seluruh isi pembelajarannya dihapus.');
    }

    public function createModule(Request $request, int $path): View
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);

        return view('learning.module-form', ['path' => $pathModel, 'module' => null]);
    }

    public function storeModule(Request $request, int $path): RedirectResponse
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $data = $request->validate(['title' => ['required', 'string', 'max:200']]);
        $module = $pathModel->modules()->create($data + ['sort_order' => (int) $pathModel->modules()->max('sort_order') + 1]);

        return redirect()->route('learning.modules.show', [$pathModel, $module])->with('success', 'Modul ditambahkan.');
    }

    public function editModule(Request $request, int $path, int $module): View
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $moduleModel = $pathModel->modules()->findOrFail($module);

        return view('learning.module-form', ['path' => $pathModel, 'module' => $moduleModel]);
    }

    public function updateModule(Request $request, int $path, int $module): RedirectResponse
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $moduleModel = $pathModel->modules()->findOrFail($module);
        $moduleModel->update($request->validate(['title' => ['required', 'string', 'max:200']]));

        return redirect()->route('learning.modules.show', [$pathModel, $moduleModel])->with('success', 'Modul diperbarui.');
    }

    public function destroyModule(Request $request, int $path, int $module): RedirectResponse
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $moduleModel = $pathModel->modules()->with('lessons.materials')->findOrFail($module);
        $storagePaths = $moduleModel->lessons->flatMap(fn ($lesson) => $lesson->materials)->pluck('storage_path');

        DB::transaction(fn () => $moduleModel->delete());
        Storage::disk('local')->delete($storagePaths->all());

        return redirect()->route('learning.paths.show', $pathModel)->with('success', 'Modul dan seluruh materinya dihapus.');
    }

    public function createLesson(Request $request, int $path, int $module): View
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $moduleModel = $pathModel->modules()->findOrFail($module);

        return view('learning.material-form', ['path' => $pathModel, 'module' => $moduleModel, 'lesson' => null]);
    }

    public function storeLesson(Request $request, int $path): RedirectResponse
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $data = $request->validate([
            'learning_module_id' => ['required', 'integer', Rule::exists('learning_modules', 'id')->where('learning_path_id', $pathModel->id)],
            'title' => ['required', 'string', 'max:200'],
            'materials_markdown' => ['nullable', 'string', 'max:50000'],
            'reference_url' => ['nullable', 'url:http,https', 'max:2048'],
            'file' => ['nullable', 'file', 'mimes:pdf,txt,md,png,jpg,jpeg', 'max:10240'],
        ]);
        $module = $pathModel->modules()->findOrFail($data['learning_module_id']);
        $lesson = $module->lessons()->create(collect($data)->except(['file'])->all());
        $this->storeUploadedMaterial($request, $lesson, $data['file'] ?? null);

        return redirect()->route('learning.materials.show', $lesson)->with('success', 'Materi ditambahkan.');
    }

    public function editLesson(Request $request, int $lesson): View
    {
        $lessonModel = LearningLesson::query()
            ->whereHas('module.path', fn ($path) => $path->where('owner_id', $request->user()->id))
            ->with('module.path')
            ->findOrFail($lesson);

        return view('learning.material-form', [
            'path' => $lessonModel->module->path,
            'module' => $lessonModel->module,
            'lesson' => $lessonModel,
        ]);
    }

    public function updateLesson(Request $request, int $path, int $lesson): RedirectResponse
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $lessonModel = LearningLesson::query()->whereKey($lesson)
            ->whereHas('module', fn ($module) => $module->where('learning_path_id', $pathModel->id))->firstOrFail();
        $lessonModel->update($request->validate([
            'title' => ['required', 'string', 'max:200'],
            'materials_markdown' => ['nullable', 'string', 'max:50000'],
            'reference_url' => ['nullable', 'url:http,https', 'max:2048'],
        ]));

        return redirect()->route('learning.materials.show', $lessonModel)->with('success', 'Catatan materi diperbarui.');
    }

    public function destroyLesson(Request $request, int $path, int $lesson): RedirectResponse
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $lessonModel = LearningLesson::query()->whereKey($lesson)
            ->whereHas('module', fn ($module) => $module->where('learning_path_id', $pathModel->id))
            ->with('materials')->firstOrFail();
        $storagePaths = $lessonModel->materials->pluck('storage_path');
        $moduleId = $lessonModel->learning_module_id;

        DB::transaction(fn () => $lessonModel->delete());
        Storage::disk('local')->delete($storagePaths->all());

        return redirect()->route('learning.modules.show', [$pathModel, $moduleId])->with('success', 'Materi dan lampirannya dihapus.');
    }

    public function storeMaterial(Request $request, int $path, int $lesson): RedirectResponse
    {
        $pathModel = $request->user()->learningPaths()->findOrFail($path);
        $lessonModel = LearningLesson::query()->whereKey($lesson)
            ->whereHas('module', fn ($module) => $module->where('learning_path_id', $pathModel->id))->firstOrFail();
        $data = $request->validate(['file' => ['required', 'file', 'mimes:pdf,txt,md,png,jpg,jpeg', 'max:10240']]);
        $this->storeUploadedMaterial($request, $lessonModel, $data['file']);

        return back()->with('success', 'Lampiran materi berhasil diunggah.');
    }

    public function downloadMaterial(Request $request, int $material): StreamedResponse
    {
        $materialModel = LearningMaterial::query()->where('owner_id', $request->user()->id)
            ->whereHas('lesson.module.path', fn ($path) => $path->where('owner_id', $request->user()->id))
            ->findOrFail($material);
        abort_unless(Storage::disk('local')->exists($materialModel->storage_path), 404);

        return Storage::disk('local')->download($materialModel->storage_path, $materialModel->original_name);
    }

    public function destroyMaterial(Request $request, int $material): RedirectResponse
    {
        $materialModel = LearningMaterial::query()->where('owner_id', $request->user()->id)
            ->whereHas('lesson.module.path', fn ($path) => $path->where('owner_id', $request->user()->id))
            ->findOrFail($material);
        $lessonId = $materialModel->learning_lesson_id;
        $storagePath = $materialModel->storage_path;

        DB::transaction(fn () => $materialModel->delete());
        Storage::disk('local')->delete($storagePath);

        return redirect()->route('learning.materials.show', $lessonId)->with('success', 'Lampiran dihapus.');
    }

    private function storeUploadedMaterial(Request $request, LearningLesson $lesson, ?UploadedFile $file): void
    {
        if ($file === null) {
            return;
        }

        $storagePath = $file->store('learning/'.$request->user()->id.'/'.$lesson->id, 'local');
        $lesson->materials()->create([
            'owner_id' => $request->user()->id,
            'original_name' => basename($file->getClientOriginalName()),
            'storage_path' => $storagePath,
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'file_size' => $file->getSize(),
        ]);
    }
}
