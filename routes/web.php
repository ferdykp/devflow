<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ChangeRequestController;
use App\Http\Controllers\CommitHookTokenController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentTaskImportController;
use App\Http\Controllers\FocusController;
use App\Http\Controllers\GitHubAppController;
use App\Http\Controllers\GithubController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\MyDayController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PersonalDetailController;
use App\Http\Controllers\PersonalNoteController;
use App\Http\Controllers\PrdController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectDevelopmentContextController;
use App\Http\Controllers\ProjectExtrasController;
use App\Http\Controllers\ProjectInsightsController;
use App\Http\Controllers\ProjectResumeController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\RoutineController;
use App\Http\Controllers\ScopeController;
use App\Http\Controllers\TaskChecklistController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskInboxController;
use App\Http\Controllers\UserSettingsController;
use App\Http\Controllers\WeeklyReviewController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\WorkspaceMemberController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    if ($request->user()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');
Route::view('/privacy', 'legal.privacy')->name('privacy');
Route::view('/terms', 'legal.terms')->name('terms');
if (app()->environment('testing') && config('app.e2e_isolated')) {
    Route::get('/__e2e/email-verification-code', function (Request $request) {
        abort_unless(
            $request->session()->has('pending_email_verification_user_id')
                && $request->session()->has('e2e_email_verification_code'),
            404,
        );

        return response()->json(['code' => $request->session()->get('e2e_email_verification_code')]);
    });
}
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verify', [EmailVerificationController::class, 'verify'])->middleware('throttle:10,1')->name('verification.verify');
    Route::post('/email/verification/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:3,1')->name('verification.send');
    Route::post('/email/verification/restart', [EmailVerificationController::class, 'restart'])->name('verification.restart');
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->middleware('throttle:10,1')->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:20,1')->name('google.callback');
});
Route::middleware(['auth', 'cache-history'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/welcome', [UserSettingsController::class, 'welcome'])->name('onboarding.welcome');
    Route::post('/welcome', [UserSettingsController::class, 'completeWelcome'])->name('onboarding.welcome.complete');
    Route::get('/onboarding/setup', [UserSettingsController::class, 'setup'])->name('onboarding.setup');
    Route::post('/onboarding/setup', [UserSettingsController::class, 'saveSetup'])->name('onboarding.setup.save');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/workspaces/create', [WorkspaceController::class, 'create'])->name('workspaces.create');
    Route::post('/workspaces', [WorkspaceController::class, 'store'])->name('workspaces.store');
    Route::patch('/workspaces/{workspace}', [WorkspaceController::class, 'update'])->name('workspaces.update');
    Route::delete('/workspaces/{workspace}', [WorkspaceController::class, 'destroy'])->name('workspaces.destroy');
    Route::get('/workspaces/{workspace}/members', [WorkspaceMemberController::class, 'show'])->name('workspaces.members.show');
    Route::post('/workspaces/{workspace}/invitations', [WorkspaceMemberController::class, 'store'])->middleware('throttle:20,1')->name('workspaces.invitations.store');
    Route::delete('/workspaces/{workspace}/invitations/{invitation}', [WorkspaceMemberController::class, 'revoke'])->name('workspaces.invitations.destroy');
    Route::delete('/workspaces/{workspace}/members/{user}', [WorkspaceMemberController::class, 'destroy'])->name('workspaces.members.destroy');
    Route::get('/invitations/{token}', [WorkspaceMemberController::class, 'invitation'])->name('invitations.show');
    Route::post('/invitations/{token}', [WorkspaceMemberController::class, 'accept'])->middleware('throttle:20,1')->name('invitations.accept');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/resume', [ProjectResumeController::class, 'show'])->name('projects.resume');
    Route::get('/projects/{project}/tasks/{task}/development-context', [ProjectDevelopmentContextController::class, 'show'])
        ->whereNumber('project')->whereNumber('task')->name('projects.tasks.development-context');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/projects/{project}/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::patch('/projects/{project}/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/projects/{project}/tasks/{task}/checklist/{item}', [TaskChecklistController::class, 'update'])->whereNumber('item')->name('task-checklist.update');
    Route::delete('/projects/{project}/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/projects/{project}/tasks/{task}/comments', [TaskCommentController::class, 'store'])->middleware('throttle:30,1')->name('task-comments.store');
    Route::delete('/projects/{project}/tasks/{task}/comments/{comment}', [TaskCommentController::class, 'destroy'])->name('task-comments.destroy');
    Route::get('/projects/{project}/task-imports/create', [DocumentTaskImportController::class, 'create'])->name('task-imports.create');
    Route::post('/projects/{project}/task-imports', [DocumentTaskImportController::class, 'store'])->middleware('throttle:10,1')->name('task-imports.store');
    Route::get('/projects/{project}/task-imports/{import}', [DocumentTaskImportController::class, 'show'])->name('task-imports.show');
    Route::patch('/projects/{project}/task-imports/{import}', [DocumentTaskImportController::class, 'update'])->name('task-imports.update');
    Route::delete('/projects/{project}/task-imports/{import}', [DocumentTaskImportController::class, 'destroy'])->name('task-imports.destroy');
    Route::post('/projects/{project}/notes', [ProjectExtrasController::class, 'note'])->name('notes.store');
    Route::patch('/projects/{project}/notes/{note}', [ProjectExtrasController::class, 'updateNote'])->name('project-notes.update');
    Route::delete('/projects/{project}/notes/{note}', [ProjectExtrasController::class, 'destroyNote'])->name('project-notes.destroy');
    Route::post('/projects/{project}/milestones', [ProjectExtrasController::class, 'milestone'])->name('milestones.store');
    Route::patch('/projects/{project}/milestones/{milestone}', [ProjectExtrasController::class, 'updateMilestone'])->name('milestones.update');
    Route::delete('/projects/{project}/milestones/{milestone}', [ProjectExtrasController::class, 'destroyMilestone'])->name('milestones.destroy');
    Route::post('/projects/{project}/backlog', [ProjectExtrasController::class, 'backlog'])->name('backlog.store');
    Route::patch('/projects/{project}/backlog/{item}', [ProjectExtrasController::class, 'updateBacklog'])->name('backlog.update');
    Route::delete('/projects/{project}/backlog/{item}', [ProjectExtrasController::class, 'destroyBacklog'])->name('backlog.destroy');
    Route::get('/projects/{project}/insights', [ProjectInsightsController::class, 'show'])->name('projects.insights');
    Route::post('/projects/{project}/insights', [ProjectInsightsController::class, 'analyze'])->middleware('throttle:5,1')->name('projects.insights.analyze');
    Route::post('/projects/{project}/scope-baseline', [ProjectExtrasController::class, 'baseline'])->name('scope.baseline');
    Route::post('/projects/{project}/scope-reviews', [ScopeController::class, 'review'])->name('scope.review');
    Route::post('/projects/{project}/scope-reviews/{review}/decision', [ScopeController::class, 'decide'])->name('scope.decide');
    Route::post('/projects/{project}/scope-reviews/{review}/backlog', [ScopeController::class, 'backlog'])->name('scope.backlog');
    Route::post('/projects/{project}/change-requests', [ChangeRequestController::class, 'store'])->name('change-requests.store');
    Route::patch('/projects/{project}/change-requests/{changeRequest}/decision', [ChangeRequestController::class, 'decide'])->name('change-requests.decide');
    Route::post('/projects/{project}/change-requests/{changeRequest}/prd-draft', [ChangeRequestController::class, 'draftRevision'])->name('change-requests.prd-draft');
    Route::post('/projects/{project}/documents', [PrdController::class, 'store'])->name('prd.store');
    Route::post('/projects/{project}/documents/{document}/versions', [PrdController::class, 'revise'])->name('prd.revise');
    Route::post('/projects/{project}/documents/{document}/versions/{version}/approve', [PrdController::class, 'approve'])->name('prd.approve');
    Route::get('/projects/{project}/github/authorize', [GitHubAppController::class, 'authorizeApp'])->name('github.app.authorize');
    Route::get('/github/callback', [GitHubAppController::class, 'callback'])->name('github.app.callback');
    Route::post('/projects/{project}/github/connect', [GitHubAppController::class, 'connect'])->name('github.app.connect');
    Route::post('/projects/{project}/repositories', [GithubController::class, 'link'])->name('github.link');
    Route::post('/projects/{project}/repositories/{repository}/sync', [GithubController::class, 'sync'])->middleware('throttle:8,1')->name('github.sync');
    Route::delete('/projects/{project}/repositories/{repository}', [GithubController::class, 'disconnect'])->name('github.disconnect');
    Route::get('/my-day', [MyDayController::class, 'index'])->name('my-day.index');
    Route::post('/my-day/tasks/{task}/complete', [MyDayController::class, 'complete'])->name('my-day.tasks.complete');
    Route::post('/my-day/tasks/{task}/defer', [MyDayController::class, 'defer'])->name('my-day.tasks.defer');
    Route::post('/my-day/routines/{routine}/check-in', [MyDayController::class, 'routineCheckIn'])->name('my-day.routines.check-in');
    Route::post('/my-day/reflection', [MyDayController::class, 'reflect'])->name('my-day.reflection');
    Route::get('/inbox', fn (Request $request) => redirect()->route(
        'tasks.index',
        $request->query() + ['status' => 'open'],
    ))->name('inbox.index');
    Route::post('/inbox', [TaskInboxController::class, 'store'])->name('inbox.store');
    Route::get('/tasks', [TaskInboxController::class, 'index'])->name('tasks.index');
    Route::post('/task-board/reorder', [TaskInboxController::class, 'reorder'])->name('task-board.reorder');
    Route::post('/task-views', [TaskInboxController::class, 'storeView'])->name('task-views.store');
    Route::delete('/task-views/{viewKey}', [TaskInboxController::class, 'destroyView'])->name('task-views.destroy');
    Route::get('/tasks/{task}', [PersonalDetailController::class, 'task'])->whereNumber('task')->name('personal-tasks.show');
    Route::post('/inbox/bulk-update', [TaskInboxController::class, 'bulkUpdate'])->name('inbox.bulk-update');
    Route::patch('/inbox/{task}', [TaskInboxController::class, 'update'])->name('inbox.update');
    Route::patch('/inbox/{task}/checklist/{item}', [TaskInboxController::class, 'updateChecklist'])->whereNumber('item')->name('inbox.checklist.update');
    Route::post('/inbox/{task}/comments', [TaskInboxController::class, 'storeComment'])->name('inbox.comments.store');
    Route::delete('/inbox/{task}/comments/{comment}', [TaskInboxController::class, 'destroyComment'])->name('inbox.comments.destroy');
    Route::delete('/inbox/{task}', [TaskInboxController::class, 'destroy'])->name('inbox.destroy');
    Route::get('/routines', [RoutineController::class, 'index'])->name('routines.index');
    Route::get('/routines/{routine}', [PersonalDetailController::class, 'routine'])->whereNumber('routine')->name('routines.show');
    Route::post('/routines', [RoutineController::class, 'store'])->name('routines.store');
    Route::patch('/routines/{routine}', [RoutineController::class, 'update'])->name('routines.update');
    Route::delete('/routines/{routine}', [RoutineController::class, 'destroy'])->name('routines.destroy');
    Route::post('/routines/{routine}/check-in', [RoutineController::class, 'checkIn'])->name('routines.check-in');
    Route::get('/learning', [LearningController::class, 'index'])->name('learning.index');
    Route::get('/learning/paths/create', [LearningController::class, 'createPath'])->name('learning.topics.create');
    Route::get('/learning/paths/{path}/edit', [LearningController::class, 'editPath'])->whereNumber('path')->name('learning.topics.edit');
    Route::get('/learning/paths/{path}', [PersonalDetailController::class, 'learningPath'])->whereNumber('path')->name('learning.paths.show');
    Route::get('/learning/paths/{path}/modules/create', [LearningController::class, 'createModule'])->whereNumber('path')->name('learning.modules.create');
    Route::get('/learning/paths/{path}/modules/{module}/edit', [LearningController::class, 'editModule'])->whereNumber('path')->whereNumber('module')->name('learning.modules.edit');
    Route::get('/learning/paths/{path}/modules/{module}', [PersonalDetailController::class, 'learningModule'])->whereNumber('path')->whereNumber('module')->name('learning.modules.show');
    Route::get('/learning/paths/{path}/modules/{module}/materials/create', [LearningController::class, 'createLesson'])->whereNumber('path')->whereNumber('module')->name('learning.materials.create');
    Route::get('/learning/materials/{lesson}/view', [PersonalDetailController::class, 'lesson'])->whereNumber('lesson')->name('learning.materials.show');
    Route::get('/learning/materials/{lesson}/edit', [LearningController::class, 'editLesson'])->whereNumber('lesson')->name('learning.materials.edit');
    Route::get('/learning/lessons/{lesson}', [PersonalDetailController::class, 'lesson'])->whereNumber('lesson')->name('learning.lessons.show');
    Route::post('/learning', [LearningController::class, 'storePath'])->name('learning.paths.store');
    Route::patch('/learning/{path}', [LearningController::class, 'updatePath'])->name('learning.paths.update');
    Route::delete('/learning/{path}', [LearningController::class, 'destroyPath'])->name('learning.paths.destroy');
    Route::post('/learning/{path}/modules', [LearningController::class, 'storeModule'])->name('learning.modules.store');
    Route::patch('/learning/{path}/modules/{module}', [LearningController::class, 'updateModule'])->name('learning.modules.update');
    Route::delete('/learning/{path}/modules/{module}', [LearningController::class, 'destroyModule'])->name('learning.modules.destroy');
    Route::post('/learning/{path}/lessons', [LearningController::class, 'storeLesson'])->name('learning.lessons.store');
    Route::patch('/learning/{path}/lessons/{lesson}', [LearningController::class, 'updateLesson'])->name('learning.lessons.update');
    Route::delete('/learning/{path}/lessons/{lesson}', [LearningController::class, 'destroyLesson'])->name('learning.lessons.destroy');
    Route::post('/learning/{path}/lessons/{lesson}/materials', [LearningController::class, 'storeMaterial'])->name('learning.materials.store');
    Route::get('/learning/materials/{material}', [LearningController::class, 'downloadMaterial'])->name('learning.materials.download');
    Route::delete('/learning/materials/{material}', [LearningController::class, 'destroyMaterial'])->name('learning.materials.destroy');
    Route::get('/notes', [PersonalNoteController::class, 'index'])->name('personal-notes.index');
    Route::get('/notes/{note}', [PersonalDetailController::class, 'note'])->whereNumber('note')->name('personal-notes.show');
    Route::post('/notes', [PersonalNoteController::class, 'store'])->name('personal-notes.store');
    Route::patch('/notes/{note}', [PersonalNoteController::class, 'update'])->name('personal-notes.update');
    Route::delete('/notes/{note}', [PersonalNoteController::class, 'destroy'])->name('personal-notes.destroy');
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::post('/calendar/events', [CalendarController::class, 'store'])->name('calendar.events.store');
    Route::patch('/calendar/events/{event}', [CalendarController::class, 'update'])->name('calendar.events.update');
    Route::patch('/calendar/events/{event}/occurrence', [CalendarController::class, 'rescheduleOccurrence'])->name('calendar.events.reschedule');
    Route::delete('/calendar/events/{event}', [CalendarController::class, 'cancelOccurrence'])->name('calendar.events.cancel');
    Route::post('/calendar/events/{event}/complete', [CalendarController::class, 'complete'])->name('calendar.events.complete');
    Route::get('/weekly-review', [WeeklyReviewController::class, 'index'])->name('weekly-review.index');
    Route::post('/weekly-review', [WeeklyReviewController::class, 'store'])->name('weekly-review.store');
    Route::post('/weekly-review/carry-forward', [WeeklyReviewController::class, 'carryForward'])->name('weekly-review.carry-forward');
    Route::get('/settings', [UserSettingsController::class, 'index'])->name('settings.index');
    Route::patch('/settings', [UserSettingsController::class, 'update'])->name('settings.update');
    Route::patch('/settings/profile', [UserSettingsController::class, 'updateProfile'])->middleware('throttle:6,1')->name('settings.profile.update');
    Route::post('/settings/profile/email/confirm', [UserSettingsController::class, 'confirmEmailChange'])->middleware('throttle:10,1')->name('settings.email.confirm');
    Route::delete('/settings/profile/email/pending', [UserSettingsController::class, 'cancelEmailChange'])->name('settings.email.cancel');
    Route::patch('/settings/work-schedule', [UserSettingsController::class, 'updateWorkSchedule'])->name('settings.work-schedule.update');
    Route::patch('/settings/notifications', [UserSettingsController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::post('/settings/notifications/push-test', [PushSubscriptionController::class, 'test'])
        ->middleware('throttle:5,1')->name('settings.push-subscriptions.test');
    Route::post('/settings/notifications/push-subscriptions', [PushSubscriptionController::class, 'store'])
        ->middleware('throttle:30,1')->name('settings.push-subscriptions.store');
    Route::delete('/settings/notifications/push-subscriptions', [PushSubscriptionController::class, 'destroy'])
        ->middleware('throttle:30,1')->name('settings.push-subscriptions.destroy');
    Route::get('/notifications', [UserSettingsController::class, 'notificationCenter'])->name('notifications.index');
    Route::patch('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'dismiss'])->name('notifications.dismiss');
    Route::get('/settings/integrations', [UserSettingsController::class, 'integrations'])->name('settings.integrations');
    Route::post('/settings/integrations/commit-hook-token', [CommitHookTokenController::class, 'store'])->middleware('throttle:5,1')->name('settings.commit-hook-token.store');
    Route::post('/settings/integrations/commit-hook-token/reveal', [CommitHookTokenController::class, 'reveal'])->middleware('throttle:5,1')->name('settings.commit-hook-token.reveal');
    Route::delete('/settings/integrations/commit-hook-token', [CommitHookTokenController::class, 'destroy'])->name('settings.commit-hook-token.destroy');
    Route::get('/focus', [FocusController::class, 'index'])->name('focus.index');
    Route::post('/focus/reorder', [FocusController::class, 'reorder'])->name('focus.reorder');
    Route::post('/focus/{task}', [FocusController::class, 'toggle'])->name('focus.toggle');
});
