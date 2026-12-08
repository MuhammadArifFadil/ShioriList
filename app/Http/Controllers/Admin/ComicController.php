<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Services\JikanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicController extends Controller
{
    private const COMIC_TYPES = ['Manga', 'Manhwa', 'Manhua', 'One-shot', 'Novel'];

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $comics = Comic::query()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.comics.index', compact('comics', 'search'));
    }

    public function searchJikan(Request $request, JikanService $jikan): JsonResponse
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
        ]);

        Comic::updateOrCreate(
            ['mal_id' => $validated['mal_id']],
            $validated
        );

        return redirect()->route('admin.comics.index')
            ->with('success', "Imported \"{$validated['title']}\" into Master Comics.");
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mal_id' => ['required', 'integer', 'min:1', 'unique:comics,mal_id'],
            'type' => ['required', Rule::in(self::COMIC_TYPES)],
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'total_chapters' => ['nullable', 'integer', 'min:1'],
            'total_volumes' => ['nullable', 'integer', 'min:1'],
            'author' => ['nullable', 'string', 'max:150'],
            'score_mal' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'synopsis' => ['nullable', 'string'],
        ]);

        Comic::create($validated);

        return redirect()->route('admin.comics.index')
            ->with('success', "Comic \"{$validated['title']}\" created.");
    }

    public function update(Request $request, Comic $comic): RedirectResponse
    {
        $validated = $request->validate([
            'mal_id' => ['required', 'integer', 'min:1', 'unique:comics,mal_id,' . $comic->id],
            'type' => ['required', Rule::in(self::COMIC_TYPES)],
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'total_chapters' => ['nullable', 'integer', 'min:1'],
            'total_volumes' => ['nullable', 'integer', 'min:1'],
            'author' => ['nullable', 'string', 'max:150'],
            'score_mal' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'synopsis' => ['nullable', 'string'],
        ]);

        $comic->update($validated);

        return redirect()->route('admin.comics.index')
            ->with('success', "Comic \"{$comic->title}\" updated.");
    }

    public function destroy(Comic $comic): RedirectResponse
    {
        $title = $comic->title;
        $comic->delete();

        return redirect()->route('admin.comics.index')
            ->with('success', "Comic \"{$title}\" deleted.");
    }
}
