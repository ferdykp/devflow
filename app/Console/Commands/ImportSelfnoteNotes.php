<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\HtmlToMarkdown;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportSelfnoteNotes extends Command
{
    protected $signature = 'devflow:import-selfnote
        {email : Email of the DevFlow user who will own the notes}
        {--url=https://selfnote.fdevsite.cloud/api/portfolio-notes : Selfnote published notes endpoint}
        {--file= : JSON export of selfnote notes to read instead of the endpoint; only notes with status "published" get published}';

    protected $description = 'Import selfnote notes as DevFlow personal notes, published ones as published';

    public function handle(): int
    {
        $owner = User::query()->where('email', $this->argument('email'))->first();
        if (! $owner) {
            $this->error('User not found.');

            return self::FAILURE;
        }

        if ($file = $this->option('file')) {
            $posts = is_readable($file) ? json_decode((string) file_get_contents($file), true) : null;
        } else {
            $response = Http::acceptJson()->timeout(30)->get((string) $this->option('url'));
            $posts = $response->successful() ? $response->json() : null;
        }
        $posts = is_array($posts) && array_is_list($posts) ? $posts : ($posts['data'] ?? null);
        if (! is_array($posts)) {
            $this->error('Selfnote source did not return a list of notes.');

            return self::FAILURE;
        }

        $imported = 0;
        $skipped = 0;
        foreach ($posts as $post) {
            $title = trim(html_entity_decode(strip_tags((string) ($post['title'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($title === '') {
                continue;
            }
            if ($owner->personalNotes()->where('title', mb_substr($title, 0, 200))->exists()) {
                $skipped++;

                continue;
            }

            $createdAt = $post['created_at'] ?? now();
            $owner->personalNotes()->create([
                'title' => mb_substr($title, 0, 200),
                'content' => HtmlToMarkdown::convert($post['content'] ?? null),
                'tags' => $this->tags($post['tags'] ?? null),
                // the endpoint only serves published notes, so a missing status means published
                'published_at' => ($post['status'] ?? 'published') === 'published' ? $createdAt : null,
                'created_at' => $createdAt,
                'updated_at' => $post['updated_at'] ?? $createdAt,
            ]);
            $imported++;
        }

        $this->info("Imported {$imported} notes, skipped {$skipped} with an existing title.");

        return self::SUCCESS;
    }

    /** @return list<string> */
    private function tags(mixed $tags): array
    {
        if (is_string($tags)) {
            $decoded = json_decode($tags, true);
            $tags = is_array($decoded) ? $decoded : explode(',', $tags);
        }

        return is_array($tags) ? array_values(array_unique(array_filter(array_map(fn ($tag) => trim((string) $tag), $tags)))) : [];
    }
}
