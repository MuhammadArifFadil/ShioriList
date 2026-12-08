<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Services\JikanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnimeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $animes = Anime::query()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('studio', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.animes.index', compact('animes', 'search'));
    }

    public function searchJikan(Request $request, JikanService $jikan): JsonResponse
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
        ]);

        Anime::updateOrCreate(
            ['mal_id' => $validated['mal_id']],
            $validated
        );

        return redirect()->route('admin.animes.index')
            ->with('success', "Imported \"{$validated['title']}\" into Master Animes.");
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mal_id' => ['required', 'integer', 'min:1', 'unique:animes,mal_id'],
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'total_episodes' => ['nullable', 'integer', 'min:1'],
            'studio' => ['nullable', 'string', 'max:150'],
            'score_mal' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'synopsis' => ['nullable', 'string'],
        ]);

        Anime::create($validated);

        return redirect()->route('admin.animes.index')
            ->with('success', "Anime \"{$validated['title']}\" created.");
    }

    public function update(Request $request, Anime $anime): RedirectResponse
    {
        $validated = $request->validate([
            'mal_id' => ['required', 'integer', 'min:1', 'unique:animes,mal_id,' . $anime->id],
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'total_episodes' => ['nullable', 'integer', 'min:1'],
            'studio' => ['nullable', 'string', 'max:150'],
            'score_mal' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'synopsis' => ['nullable', 'string'],
        ]);

        $anime->update($validated);

        return redirect()->route('admin.animes.index')
            ->with('success', "Anime \"{$anime->title}\" updated.");
    }

    public function destroy(Anime $anime): RedirectResponse
    {
        $title = $anime->title;
        $anime->delete();

        return redirect()->route('admin.animes.index')
            ->with('success', "Anime \"{$title}\" deleted.");
    }
}
