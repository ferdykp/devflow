<?php

namespace App\Http\Controllers;

use App\Services\AI\CommitMessageSuggestion;
use App\Services\EmailChangeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class UserSettingsController extends Controller
{
    public function index(Request $request): View
    {
        return view('settings.index', [
            'timezone' => $request->user()->timezone ?: 'Asia/Jakarta',
            'preferences' => $request->user()->preferences ?? [],
            'webPushEnabled' => filled(config('services.webpush.subject'))
                && filled(config('services.webpush.public_key'))
                && filled(config('services.webpush.private_key')),
            'webPushPublicKey' => config('services.webpush.public_key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['timezone' => ['required', 'timezone']]);
        $request->user()->update($data);

        return back()->with('success', 'Zona waktu diperbarui.');
    }

    public function updateProfile(Request $request, EmailChangeService $emailChange): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($request->user())],
        ]);
        $user = $request->user();
        $user->fill(['name' => $data['name']])->save();

        if (Str::lower($data['email']) === Str::lower($user->email)) {
            if ($user->pending_email !== null) {
                $emailChange->cancel($user);
            }

            return back()->with('success', 'Profil diperbarui.');
        }

        try {
            $code = $emailChange->request($user, $data['email']);

            if (config('app.e2e_isolated')) {
                $request->session()->put('e2e_email_change_code', $code);
            }
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors(['email' => 'Kode konfirmasi belum dapat dikirim ke email baru. Coba lagi beberapa saat lagi.']);
        }

        return back()->with('success', 'Nama disimpan. Masukkan kode yang dikirim ke '.$user->pending_email.' untuk mengganti email.');
    }

    public function confirmEmailChange(Request $request, EmailChangeService $emailChange): RedirectResponse
    {
        $validated = $request->validate(['code' => ['required', 'digits:6']]);

        return match ($emailChange->confirm($request->user(), $validated['code'])) {
            'confirmed' => back()->with('success', 'Email akun berhasil diganti.'),
            'taken' => back()->withErrors(['email' => 'Email tersebut sudah dipakai akun lain. Gunakan alamat lain.']),
            'none' => back(),
            default => back()->withErrors(['code' => 'Kode tidak valid, kedaluwarsa, atau batas percobaan tercapai. Simpan profil lagi untuk mengirim kode baru.']),
        };
    }

    public function cancelEmailChange(Request $request, EmailChangeService $emailChange): RedirectResponse
    {
        $emailChange->cancel($request->user());

        return back()->with('success', 'Penggantian email dibatalkan.');
    }

    public function welcome(Request $request): View
    {
        $user = $request->user();
        $workspaces = $user->workspaces()->withCount('projects')->get()
            ->merge($user->joinedWorkspaces()->withCount('projects')->get())
            ->unique('id')->sortBy('name')->values();

        return view('onboarding.welcome', compact('workspaces'));
    }

    public function completeWelcome(Request $request): RedirectResponse
    {
        $preferences = $request->user()->preferences ?? [];
        $preferences['onboarding']['welcome_completed'] = true;
        $request->user()->update(['preferences' => $preferences]);

        return redirect()->route('onboarding.setup');
    }

    public function setup(Request $request): View
    {
        return view('onboarding.setup', [
            'timezone' => $request->user()->timezone ?: 'Asia/Jakarta',
            'preferences' => $request->user()->preferences ?? [],
        ]);
    }

    public function saveSetup(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'timezone' => ['required', 'timezone'],
            'working_days' => ['nullable', 'array', 'max:7'],
            'working_days.*' => ['integer', 'between:1,7'],
            'workday_start' => ['required', 'date_format:H:i'],
            'workday_end' => ['required', 'date_format:H:i', 'after:workday_start'],
            'learning_aim' => ['nullable', 'string', 'max:200'],
        ]);
        $preferences = $request->user()->preferences ?? [];
        $preferences['work_schedule'] = [
            'days' => array_values(array_unique($data['working_days'] ?? [])),
            'start' => $data['workday_start'],
            'end' => $data['workday_end'],
        ];
        $preferences['learning_aim'] = $data['learning_aim'] ?? null;
        $preferences['onboarding']['welcome_completed'] = true;
        $preferences['onboarding']['setup_completed'] = true;
        $request->user()->update(['timezone' => $data['timezone'], 'preferences' => $preferences]);

        return redirect()->route('dashboard')->with('success', 'Pengaturan awal tersimpan. Kamu bisa mengubahnya kapan saja.');
    }

    public function updateWorkSchedule(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'working_days' => ['nullable', 'array', 'max:7'],
            'working_days.*' => ['integer', 'between:1,7'],
            'workday_start' => ['required', 'date_format:H:i'],
            'workday_end' => ['required', 'date_format:H:i', 'after:workday_start'],
            'learning_aim' => ['nullable', 'string', 'max:200'],
        ]);
        $preferences = $request->user()->preferences ?? [];
        $preferences['work_schedule'] = [
            'days' => array_values(array_unique($data['working_days'] ?? [])),
            'start' => $data['workday_start'],
            'end' => $data['workday_end'],
        ];
        $preferences['learning_aim'] = $data['learning_aim'] ?? null;
        $request->user()->update(['preferences' => $preferences]);

        return back()->with('success', 'Jadwal kerja dan tujuan belajar disimpan.');
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'daily_commit_reminder' => ['nullable', 'boolean'],
            'task_reminders' => ['nullable', 'boolean'],
            'routine_reminders' => ['nullable', 'boolean'],
            'learning_reminders' => ['nullable', 'boolean'],
            'weekly_review_reminder' => ['nullable', 'boolean'],
            'reminder_time' => ['required', 'date_format:H:i'],
            'reminder_channel' => ['required', Rule::in(['in_app', 'email'])],
        ]);
        $preferences = $request->user()->preferences ?? [];
        $preferences['notifications'] = [
            'daily_commit_reminder' => (bool) ($data['daily_commit_reminder'] ?? false),
            'task_reminders' => (bool) ($data['task_reminders'] ?? false),
            'routine_reminders' => (bool) ($data['routine_reminders'] ?? false),
            'learning_reminders' => (bool) ($data['learning_reminders'] ?? false),
            'weekly_review_reminder' => (bool) ($data['weekly_review_reminder'] ?? false),
            'reminder_time' => $data['reminder_time'],
            'reminder_channel' => $data['reminder_channel'],
        ];
        $request->user()->update(['preferences' => $preferences]);

        return back()->with('success', 'Preferensi pengingat disimpan.');
    }

    public function integrations(Request $request, CommitMessageSuggestion $commitMessageSuggestion): View
    {
        return view('settings.integrations', [
            'githubConfigured' => filled(config('services.github.client_id')),
            'aiConfigured' => $commitMessageSuggestion->ready(),
            'commitHookToken' => $request->user()->commitHookToken,
            'preferences' => $request->user()->preferences ?? [],
        ]);
    }

    public function notificationCenter(Request $request): View
    {
        $user = $request->user();

        return view('settings.notifications', [
            'preferences' => $user->preferences ?? [],
            'notifications' => $user->notifications()->latest()->paginate(30),
            'unreadCount' => $user->unreadNotifications()->count(),
            'timezone' => $user->timezone ?: 'Asia/Jakarta',
        ]);
    }
}
