<?php

namespace Tests\Feature;

use App\Models\PersonalNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortfolioNotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_the_owners_published_unarchived_notes_are_public(): void
    {
        $owner = User::factory()->create(['email' => 'owner@example.test']);
        config(['services.portfolio.owner_email' => $owner->email]);
        $published = PersonalNote::factory()->for($owner, 'owner')->create(['title' => 'Publik', 'tags' => ['laravel']]);
        PersonalNote::factory()->for($owner, 'owner')->create(['title' => 'Draf privat']);
        PersonalNote::factory()->for($owner, 'owner')->create(['title' => 'Diarsipkan', 'published_at' => now(), 'archived_at' => now()]);
        PersonalNote::factory()->for(User::factory(), 'owner')->create(['title' => 'Milik orang lain', 'published_at' => now()]);

        $this->actingAs($owner)->withHeader('Accept', 'application/json')
            ->patch(route('personal-notes.update', $published), ['published' => true])
            ->assertOk()->assertJsonPath('note.published', true);

        $this->getJson(route('portfolio.notes'))->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Publik')
            ->assertJsonPath('data.0.tags', ['laravel']);
    }

    public function test_republishing_keeps_the_original_date_and_unpublishing_hides_the_note(): void
    {
        $owner = User::factory()->create();
        config(['services.portfolio.owner_email' => $owner->email]);
        $note = PersonalNote::factory()->for($owner, 'owner')->create(['published_at' => '2026-01-02 03:04:05']);

        $this->actingAs($owner)->patch(route('personal-notes.update', $note), ['published' => true]);
        $this->assertSame('2026-01-02 03:04:05', $note->fresh()->published_at->toDateTimeString());

        $this->actingAs($owner)->patch(route('personal-notes.update', $note), ['published' => false]);
        $this->getJson(route('portfolio.notes'))->assertJsonCount(0, 'data');
    }

    public function test_feed_is_empty_when_no_owner_is_configured(): void
    {
        config(['services.portfolio.owner_email' => null]);
        PersonalNote::factory()->create(['published_at' => now()]);

        $this->getJson(route('portfolio.notes'))->assertOk()->assertExactJson(['data' => []]);
    }

    public function test_selfnote_import_converts_html_publishes_and_skips_existing_titles(): void
    {
        $owner = User::factory()->create();
        Http::fake(['*' => Http::response([[
            'id' => 7,
            'title' => 'Belajar &amp; Catat',
            'content' => '<h2>Judul</h2><p>Teks <strong>tebal</strong> dan <a href="https://laravel.com">tautan</a></p><ul><li>satu</li><li>dua</li></ul><pre><code>php artisan</code></pre>',
            'tags' => 'laravel, catatan',
            'created_at' => '2025-05-06T07:08:09.000000Z',
            'updated_at' => '2025-05-07T07:08:09.000000Z',
        ]])]);

        $this->artisan('devflow:import-selfnote', ['email' => $owner->email])->assertSuccessful();
        $this->artisan('devflow:import-selfnote', ['email' => $owner->email])->expectsOutputToContain('skipped 1')->assertSuccessful();

        $note = $owner->personalNotes()->sole();
        $this->assertSame('Belajar & Catat', $note->title);
        $this->assertSame("## Judul\n\nTeks **tebal** dan [tautan](https://laravel.com)\n\n- satu\n- dua\n\n```\nphp artisan\n```", $note->content);
        $this->assertSame(['laravel', 'catatan'], $note->tags);
        $this->assertSame('2025-05-06 07:08:09', $note->published_at->toDateTimeString());
        $this->assertSame('2025-05-06 07:08:09', $note->created_at->toDateTimeString());
    }

    public function test_selfnote_import_from_file_keeps_drafts_unpublished(): void
    {
        $owner = User::factory()->create();
        $file = tempnam(sys_get_temp_dir(), 'selfnote');
        file_put_contents($file, json_encode([
            ['title' => 'Draf', 'content' => '<p>isi</p>', 'status' => 'draft', 'created_at' => '2025-05-06T07:08:09.000000Z'],
            ['title' => 'Terbit', 'content' => '<p>isi</p>', 'status' => 'published', 'created_at' => '2025-05-06T07:08:09.000000Z'],
        ]));
        Http::fake();

        $this->artisan('devflow:import-selfnote', ['email' => $owner->email, '--file' => $file])->expectsOutputToContain('Imported 2')->assertSuccessful();
        unlink($file);

        Http::assertNothingSent();
        $this->assertNull($owner->personalNotes()->where('title', 'Draf')->sole()->published_at);
        $this->assertSame('2025-05-06 07:08:09', $owner->personalNotes()->where('title', 'Terbit')->sole()->published_at->toDateTimeString());
    }

    public function test_selfnote_import_fails_for_unknown_user(): void
    {
        Http::fake();

        $this->artisan('devflow:import-selfnote', ['email' => 'missing@example.test'])->assertFailed();
        Http::assertNothingSent();
    }
}
