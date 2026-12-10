<?php

namespace Tests\Feature;

use App\Models\LearningLesson;
use App\Models\LearningModule;
use App\Models\LearningPath;
use App\Models\Routine;
use App\Models\Task;
use App\Models\User;
use App\Models\WeeklyReview;
use App\Notifications\PlanningReminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PlanningReminderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Monday 10:00 in Asia/Jakarta.
        $this->travelTo(Carbon::parse('2026-12-14 03:00:00', 'UTC'));
    }

    public function test_each_enabled_toggle_sends_its_reminder_once_per_period(): void
    {
        $user = $this->userWithReminders(array_fill_keys(['task_reminders', 'routine_reminders', 'learning_reminders', 'weekly_review_reminder'], true));
        Task::factory()->create(['project_id' => null, 'owner_id' => $user->id, 'due_date' => '2026-12-14']);
        Task::factory()->create(['project_id' => null, 'owner_id' => $user->id, 'due_date' => '2026-12-10']);
        Routine::factory()->create(['owner_id' => $user->id, 'title' => 'Latihan bahasa Inggris']);
        $path = LearningPath::factory()->create(['owner_id' => $user->id]);
        LearningLesson::factory()->for(LearningModule::factory()->for($path, 'path'), 'module')->create(['next_review_at' => now()->subHour()]);

        $this->artisan('devflow:send-planning-reminders')->assertSuccessful();
        $this->artisan('devflow:send-planning-reminders')->assertSuccessful();

        $reminders = $user->notifications()->where('type', PlanningReminder::class)->get()->keyBy(fn ($notification) => $notification->data['kind']);
        $this->assertEqualsCanonicalizing(['task_reminders', 'routine_reminders', 'learning_reminders', 'weekly_review_reminder'], $reminders->keys()->all());
        $this->assertSame('Kamu punya 1 tugas jatuh tempo hari ini dan 1 tugas sudah lewat tenggat.', $reminders['task_reminders']->data['message']);
        $this->assertStringContainsString('Latihan bahasa Inggris', $reminders['routine_reminders']->data['message']);
        $this->assertSame('1 materi belajar perlu direview hari ini.', $reminders['learning_reminders']->data['message']);
        $this->assertSame('2026-12-14', $reminders['weekly_review_reminder']->data['reminder_date']);
    }

    public function test_reminders_respect_toggles_reminder_time_and_have_nothing_to_say_when_work_is_done(): void
    {
        $disabled = $this->userWithReminders(['task_reminders' => false, 'daily_commit_reminder' => true]);
        Task::factory()->create(['project_id' => null, 'owner_id' => $disabled->id, 'due_date' => '2026-12-14']);

        $notYetTime = $this->userWithReminders(['task_reminders' => true], '11:00');
        Task::factory()->create(['project_id' => null, 'owner_id' => $notYetTime->id, 'due_date' => '2026-12-14']);

        $allDone = $this->userWithReminders(array_fill_keys(['task_reminders', 'routine_reminders', 'weekly_review_reminder'], true));
        Task::factory()->create(['project_id' => null, 'owner_id' => $allDone->id, 'due_date' => '2026-12-14', 'status' => 'done']);
        Routine::factory()->create(['owner_id' => $allDone->id, 'frequency' => 'weekly', 'days_of_week' => [2, 4]]);
        Routine::factory()->create(['owner_id' => $allDone->id])->checkIns()->create(['occurred_on' => '2026-12-14', 'status' => 'done']);
        WeeklyReview::factory()->create(['owner_id' => $allDone->id, 'week_starts_on' => '2026-12-07', 'reviewed_at' => now()]);

        $this->artisan('devflow:send-planning-reminders')->assertSuccessful();

        $this->assertDatabaseMissing('notifications', ['type' => PlanningReminder::class]);
    }

    public function test_email_channel_also_delivers_reminders_by_mail(): void
    {
        $user = $this->userWithReminders(['task_reminders' => true], '09:00', 'email');

        $this->assertSame(['database', 'mail'], (new PlanningReminder('task_reminders', '2026-12-14', 'Judul', 'Pesan', '/my-day'))->via($user));
    }

    /**
     * @param  array<string, bool>  $toggles
     */
    private function userWithReminders(array $toggles, string $reminderTime = '09:00', string $channel = 'in_app'): User
    {
        return User::factory()->create([
            'timezone' => 'Asia/Jakarta',
            'preferences' => ['notifications' => array_merge($toggles, ['reminder_time' => $reminderTime, 'reminder_channel' => $channel])],
        ]);
    }
}
