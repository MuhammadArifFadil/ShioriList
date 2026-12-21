<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\AnimeLog;
use App\Services\JikanService;
use App\Services\GenreSyncService;
use App\Models\Genre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnimeLogController extends Controller
{
    private const STATUSES = ['watching', 'completed', 'plan_to_watch', 'dropped'];

    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->string('status')->toString();
        $q = $request->string('q')->trim()->toString();
        $viewMode = $request->string('view')->toString() === 'list' ? 'list' : 'grid';
        $genreSlug = $request->string('genre')->toString();

        $countRow = AnimeLog::where('user_id', $user->id)
            ->when($genreSlug !== '', fn ($query) => $query->whereHas('anime.genres', fn ($genre) => $genre->where('slug', $genreSlug)))
            ->selectRaw("COUNT(*) as all_count, SUM(CASE WHEN status = 'watching' THEN 1 ELSE 0 END) as watching_count, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count, SUM(CASE WHEN status = 'plan_to_watch' THEN 1 ELSE 0 END) as plan_count, SUM(CASE WHEN status = 'dropped' THEN 1 ELSE 0 END) as dropped_count")
            ->first();
        $counts = [
            'all' => (int) $countRow->all_count,
            'watching' => (int) $countRow->watching_count,
            'completed' => (int) $countRow->completed_count,
            'plan_to_watch' => (int) $countRow->plan_count,
            'dropped' => (int) $countRow->dropped_count,
        ];

        $logs = AnimeLog::with('anime.genres')
            ->where('user_id', $user->id)
            ->when(in_array($status, self::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('review_notes', 'like', "%{$q}%")
                        ->orWhereHas('anime', fn ($a) => $a->where('title', 'like', "%{$q}%")
                            ->orWhere('studio', 'like', "%{$q}%"));
                });
            })
            ->when($genreSlug !== '', fn ($query) => $query->whereHas('anime.genres', fn ($g) => $g->where('slug', $genreSlug)))
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        $existingAnimeIds = AnimeLog::where('user_id', $user->id)->pluck('anime_id');
        $existingMalIds = Anime::whereIn('id', $existingAnimeIds)->pluck('mal_id')->all();

        $genres = Genre::whereHas('animes.logs', fn ($query) => $query->where('user_id', $user->id))->orderBy('name')->get();
        return view('user.animes.index', compact('logs', 'counts', 'status', 'q', 'viewMode', 'existingMalIds', 'genres', 'genreSlug'));
    }

    public function searchApi(Request $request, JikanService $jikan): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        return response()->json([
            'data' => $jikan->searchAnime($validated['q'], 8),
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mal_id' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'total_episodes' => ['nullable', 'integer', 'min:0'],
            'studio' => ['nullable', 'string', 'max:150'],
            'score_mal' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'synopsis' => ['nullable', 'string'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'current_episode' => ['nullable', 'integer', 'min:0'],
            'personal_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
            'genres' => ['nullable', 'string', 'max:1000'],
        ]);

        $status = $validated['status'] ?? 'watching';
        $currentEpisode = $validated['current_episode'] ?? 0;
        $personalRating = $validated['personal_rating'] ?? null;
        $reviewNotes = $validated['review_notes'] ?? null;

        $anime = Anime::updateOrCreate(
            ['mal_id' => $validated['mal_id']],
            [
                'title' => $validated['title'],
                'image_url' => $validated['image_url'] ?? null,
                'total_episodes' => $validated['total_episodes'] ?? null,
                'studio' => $validated['studio'] ?? null,
                'score_mal' => $validated['score_mal'] ?? null,
                'synopsis' => $validated['synopsis'] ?? null,
            ]
        );

        AnimeLog::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'anime_id' => $anime->id,
            ],
            [
                'status' => $status,
                'current_episode' => $status === 'completed' && $currentEpisode === 0
                    ? ($anime->total_episodes ?? 0)
                    : $currentEpisode,
                'personal_rating' => $personalRating,
                'review_notes' => $reviewNotes,
                'completed_at' => $status === 'completed' ? today() : null,
            ]
        );
        app(GenreSyncService::class)->sync($anime, $validated['genres'] ?? null);

        return redirect()->route('my-animes.index')
            ->with('success', "Added \"{$anime->title}\" to your Anime list.");
    }

    public function storeManual(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mal_id' => ['nullable', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'total_episodes' => ['nullable', 'integer', 'min:1'],
            'studio' => ['nullable', 'string', 'max:150'],
            'score_mal' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'synopsis' => ['nullable', 'string'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'current_episode' => ['required', 'integer', 'min:0'],
            'personal_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
            'genres' => ['nullable', 'string', 'max:1000'],
        ]);

        $malId = $validated['mal_id'] ?? ((int) (Anime::max('mal_id') >= 900000000 ? Anime::max('mal_id') + 1 : 900000001));

        $anime = Anime::updateOrCreate(
            ['mal_id' => $malId],
            [
                'title' => $validated['title'],
                'image_url' => $validated['image_url'] ?? null,
                'total_episodes' => $validated['total_episodes'] ?? null,
                'studio' => $validated['studio'] ?? null,
                'score_mal' => $validated['score_mal'] ?? null,
                'synopsis' => $validated['synopsis'] ?? null,
            ]
        );

        $currentEpisode = $validated['current_episode'];
        if ($validated['status'] === 'completed' && $currentEpisode === 0 && $anime->total_episodes) {
            $currentEpisode = $anime->total_episodes;
        }

        AnimeLog::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'anime_id' => $anime->id,
            ],
            [
                'status' => $validated['status'],
                'current_episode' => $currentEpisode,
                'personal_rating' => $validated['personal_rating'] ?? null,
                'review_notes' => $validated['review_notes'] ?? null,
                'completed_at' => $validated['status'] === 'completed' ? today() : null,
            ]
        );
        app(GenreSyncService::class)->sync($anime, $validated['genres'] ?? null);

        return redirect()->route('my-animes.index')
            ->with('success', "Anime \"{$anime->title}\" created and added to your list.");
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'anime_id' => [
                'required',
                'exists:animes,id',
                Rule::unique('anime_logs')->where('user_id', $user->id),
            ],
            'status' => ['required', Rule::in(self::STATUSES)],
            'current_episode' => ['required', 'integer', 'min:0'],
            'personal_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
            'genres' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['user_id'] = $user->id;
        if ($validated['status'] === 'completed') {
            $validated['completed_at'] = today();
        }

        AnimeLog::create($validated);

        return redirect()->route('my-animes.index')
            ->with('success', 'Anime added to your watchlist.');
    }

    public function update(Request $request, AnimeLog $animeLog): RedirectResponse
    {
        if ($animeLog->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'current_episode' => ['required', 'integer', 'min:0'],
            'personal_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
            'genres' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['status'] === 'completed') {
            if ($validated['current_episode'] === 0 && $animeLog->anime?->total_episodes) {
                $validated['current_episode'] = $animeLog->anime->total_episodes;
            }
            if (! $animeLog->completed_at) {
                $validated['completed_at'] = today();
            }
        } else {
            $validated['completed_at'] = null;
        }

        $animeLog->update($validated);
        app(GenreSyncService::class)->sync($animeLog->anime, $validated['genres'] ?? null);

        return back()->with('success', 'Watchlist entry updated.');
    }

    public function increment(Request $request, AnimeLog $animeLog): RedirectResponse
    {
        if ($animeLog->user_id !== $request->user()->id) {
            abort(403);
        }

        $anime = $animeLog->anime;
        $nextEp = $animeLog->current_episode + 1;

        if ($anime->total_episodes && $nextEp >= $anime->total_episodes) {
            $animeLog->update([
                'current_episode' => $anime->total_episodes,
                'status' => 'completed',
                'completed_at' => $animeLog->completed_at ?? today(),
            ]);
        } else {
            $animeLog->update([
                'current_episode' => $nextEp,
                'status' => $animeLog->status === 'plan_to_watch' ? 'watching' : $animeLog->status,
            ]);
        }

        return back()->with('success', "Updated {$anime->title} progress.");
    }

    public function destroy(Request $request, AnimeLog $animeLog): RedirectResponse
    {
        if ($animeLog->user_id !== $request->user()->id) {
            abort(403);
        }

        $animeLog->delete();

        return back()->with('success', 'Anime removed from your watchlist.');
    }
}
