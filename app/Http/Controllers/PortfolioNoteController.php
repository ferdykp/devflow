<?php

namespace App\Http\Controllers;

use App\Models\PersonalNote;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class PortfolioNoteController extends Controller
{
    /**
     * Public, read-only list of notes the portfolio owner explicitly published.
     */
    public function __invoke(): JsonResponse
    {
        $email = config('services.portfolio.owner_email');
        $owner = is_string($email) && $email !== '' ? User::query()->where('email', $email)->first() : null;
        if (! $owner) {
            return response()->json(['data' => []]);
        }

        // shortcut: capped at 100 without pagination, add cursor pagination when published notes exceed that.
        $notes = $owner->personalNotes()->with('project:id,name')
            ->whereNotNull('published_at')->whereNull('archived_at')
            ->orderByDesc('published_at')->limit(100)->get();

        return response()->json(['data' => $notes->map(fn (PersonalNote $note): array => [
            'id' => $note->id,
            'title' => $note->title,
            'content' => $note->content,
            'collection' => $note->collection,
            'tags' => $note->tags ?? [],
            'project' => $note->project?->name,
            'published_at' => $note->published_at?->toIso8601String(),
            'updated_at' => $note->updated_at?->toIso8601String(),
        ])]);
    }
}
