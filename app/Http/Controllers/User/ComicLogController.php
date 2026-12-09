<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\ComicLog;
use App\Services\JikanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicLogController extends Controller
{
    private const STATUSES = ['reading', 'completed', 'plan_to_read', 'dropped'];
    private const COMIC_TYPES = ['Manga', 'Manhwa', 'Manhua', 'One-shot', 'Novel'];

    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->string('status')->toString();
        $q = $request->string('q')->trim()->toString();
        $viewMode = $request->string('view')->toString() === 'list' ? 'list' : 'grid';

        $allLogs = ComicLog::where('user_id', $user->id)->get();
        $counts = [
            'all' => $allLogs->count(),
            'reading' => $allLogs->where('status', 'reading')->count(),
            'completed' => $allLogs->where('status', 'completed')->count(),
            'plan_to_read' => $allLogs->where('status', 'plan_to_read')->count(),
            'dropped' => $allLogs->where('status', 'dropped')->count(),
        ];

        $logs = ComicLog::with('comic')
            ->where('user_id', $user->id)
            ->when(in_array($status, self::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('review_notes', 'like', "%{$q}%")
                        ->orWhereHas('comic', fn ($c) => $c->where('title', 'like', "%{$q}%")
                            ->orWhere('author', 'like', "%{$q}%")
                            ->orWhere('type', 'like', "%{$q}%"));
                });
            })
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        $existingComicIds = $allLogs->pluck('comic_id')->all();
        $existingMalIds = Comic::whereIn('id', $existingComicIds)->pluck('mal_id')->all();
        $availableComics = Comic::whereNotIn('id', $existingComicIds)
            ->orderBy('title')
            ->get();

        return view('user.comics.index', compact('logs', 'counts', 'status', 'q', 'viewMode', 'availableComics', 'existingMalIds'));
    }

    public function searchApi(Request $request, JikanService $jikan): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        return response()->json([
            'data' => $jikan->searchComic($validated['q'], 8),
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mal_id' => ['required', 'integer', 'min:1'],
            'type' => ['required', Rule::in(self::COMIC_TYPES)],
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'total_chapters' => ['nullable', 'integer', 'min:0'],
            'total_volumes' => ['nullable', 'integer', 'min:0'],
            'author' => ['nullable', 'string', 'max:150'],
            'score_mal' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'synopsis' => ['nullable', 'string'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'current_chapter' => ['nullable', 'integer', 'min:0'],
            'current_volume' => ['nullable', 'integer', 'min:0'],
            'personal_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $status = $validated['status'] ?? 'reading';
        $currentChapter = $validated['current_chapter'] ?? 0;
        $currentVolume = $validated['current_volume'] ?? 0;
        $personalRating = $validated['personal_rating'] ?? null;
        $reviewNotes = $validated['review_notes'] ?? null;

        $comic = Comic::updateOrCreate(
            ['mal_id' => $validated['mal_id']],
            [
                'type' => $validated['type'],
                'title' => $validated['title'],
                'image_url' => $validated['image_url'] ?? null,
                'total_chapters' => $validated['total_chapters'] ?? null,
                'total_volumes' => $validated['total_volumes'] ?? null,
                'author' => $validated['author'] ?? null,
                'score_mal' => $validated['score_mal'] ?? null,
                'synopsis' => $validated['synopsis'] ?? null,
            ]
        );

        ComicLog::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'comic_id' => $comic->id,
            ],
            [
                'status' => $status,
                'current_chapter' => $status === 'completed' && $currentChapter === 0
                    ? ($comic->total_chapters ?? 0)
                    : $currentChapter,
                'current_volume' => $status === 'completed' && $currentVolume === 0
                    ? ($comic->total_volumes ?? 0)
                    : $currentVolume,
                'personal_rating' => $personalRating,
                'review_notes' => $reviewNotes,
                'completed_at' => $status === 'completed' ? today() : null,
            ]
        );

        return redirect()->route('my-comics.index')
            ->with('success', "Added \"{$comic->title}\" to your Comic list.");
    }

    public function storeManual(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mal_id' => ['nullable', 'integer', 'min:1'],
            'type' => ['required', Rule::in(self::COMIC_TYPES)],
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'total_chapters' => ['nullable', 'integer', 'min:1'],
            'total_volumes' => ['nullable', 'integer', 'min:1'],
            'author' => ['nullable', 'string', 'max:150'],
            'score_mal' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'synopsis' => ['nullable', 'string'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'current_chapter' => ['required', 'integer', 'min:0'],
            'current_volume' => ['required', 'integer', 'min:0'],
            'personal_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $malId = $validated['mal_id'] ?? ((int) (Comic::max('mal_id') >= 900000000 ? Comic::max('mal_id') + 1 : 900000001));

        $comic = Comic::updateOrCreate(
            ['mal_id' => $malId],
            [
                'type' => $validated['type'],
                'title' => $validated['title'],
                'image_url' => $validated['image_url'] ?? null,
                'total_chapters' => $validated['total_chapters'] ?? null,
                'total_volumes' => $validated['total_volumes'] ?? null,
                'author' => $validated['author'] ?? null,
                'score_mal' => $validated['score_mal'] ?? null,
                'synopsis' => $validated['synopsis'] ?? null,
            ]
        );

        $currentChapter = $validated['current_chapter'];
        $currentVolume = $validated['current_volume'];
        if ($validated['status'] === 'completed') {
            if ($currentChapter === 0 && $comic->total_chapters) {
                $currentChapter = $comic->total_chapters;
            }
            if ($currentVolume === 0 && $comic->total_volumes) {
                $currentVolume = $comic->total_volumes;
            }
        }

        ComicLog::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'comic_id' => $comic->id,
            ],
            [
                'status' => $validated['status'],
                'current_chapter' => $currentChapter,
                'current_volume' => $currentVolume,
                'personal_rating' => $validated['personal_rating'] ?? null,
                'review_notes' => $validated['review_notes'] ?? null,
                'completed_at' => $validated['status'] === 'completed' ? today() : null,
            ]
        );

        return redirect()->route('my-comics.index')
            ->with('success', "Comic \"{$comic->title}\" created and added to your list.");
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'comic_id' => [
                'required',
                'exists:comics,id',
                Rule::unique('comic_logs')->where('user_id', $user->id),
            ],
            'status' => ['required', Rule::in(self::STATUSES)],
            'current_chapter' => ['required', 'integer', 'min:0'],
            'current_volume' => ['required', 'integer', 'min:0'],
            'personal_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['user_id'] = $user->id;
        if ($validated['status'] === 'completed') {
            $validated['completed_at'] = today();
        }

        ComicLog::create($validated);

        return redirect()->route('my-comics.index')
            ->with('success', 'Comic added to your reading list.');
    }

    public function update(Request $request, ComicLog $comicLog): RedirectResponse
    {
        if ($comicLog->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'current_chapter' => ['required', 'integer', 'min:0'],
            'current_volume' => ['required', 'integer', 'min:0'],
            'personal_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($validated['status'] === 'completed') {
            if ($validated['current_chapter'] === 0 && $comicLog->comic?->total_chapters) {
                $validated['current_chapter'] = $comicLog->comic->total_chapters;
            }
            if ($validated['current_volume'] === 0 && $comicLog->comic?->total_volumes) {
                $validated['current_volume'] = $comicLog->comic->total_volumes;
            }
            if (! $comicLog->completed_at) {
                $validated['completed_at'] = today();
            }
        } else {
            $validated['completed_at'] = null;
        }

        $comicLog->update($validated);

        return back()->with('success', 'Reading list entry updated.');
    }

    public function increment(Request $request, ComicLog $comicLog): RedirectResponse
    {
        if ($comicLog->user_id !== $request->user()->id) {
            abort(403);
        }

        $comic = $comicLog->comic;
        $nextCh = $comicLog->current_chapter + 1;

        if ($comic->total_chapters && $nextCh >= $comic->total_chapters) {
            $comicLog->update([
                'current_chapter' => $comic->total_chapters,
                'status' => 'completed',
                'completed_at' => $comicLog->completed_at ?? today(),
            ]);
        } else {
            $comicLog->update([
                'current_chapter' => $nextCh,
                'status' => $comicLog->status === 'plan_to_read' ? 'reading' : $comicLog->status,
            ]);
        }

        return back()->with('success', "Updated {$comic->title} progress.");
    }

    public function destroy(Request $request, ComicLog $comicLog): RedirectResponse
    {
        if ($comicLog->user_id !== $request->user()->id) {
            abort(403);
        }

        $comicLog->delete();

        return back()->with('success', 'Comic removed from your reading list.');
    }
}
