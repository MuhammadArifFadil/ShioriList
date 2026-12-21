@extends('layouts.app')

@section('title', 'My Comic List')

@section('content')
<div x-data="{
    apiQuery: '',
    apiResults: [],
    loadingApi: false,
    apiSearched: false,
    apiError: '',
    existingMalIds: @json($existingMalIds),
    showImportModal: false,
    showManualModal: false,
    showEditModal: false,
    importForm: { mal_id: '', type: 'Manga', title: '', image_url: '', total_chapters: '', total_volumes: '', author: '', score_mal: '', synopsis: '', status: 'reading', current_chapter: 0, current_volume: 0, personal_rating: '', review_notes: '' },
    manualForm: { status: 'reading', total_chapters: '', total_volumes: '', current_chapter: 0, current_volume: 0, genres: '' },
    editAction: '',
    editForm: { status: 'reading', total_chapters: '', total_volumes: '', current_chapter: 0, current_volume: 0, personal_rating: '', review_notes: '', title: '', genres: '' },
    init() {
        try {
            const saved = sessionStorage.getItem('shiori_comic_api_state');
            if (saved) {
                const parsed = JSON.parse(saved);
                this.apiQuery = parsed.query || '';
                this.apiResults = Array.isArray(parsed.results) ? parsed.results : [];
                this.apiSearched = this.apiResults.length > 0;
            }
        } catch (e) {}
    },
    clearApiSearch() {
        this.apiQuery = '';
        this.apiResults = [];
        this.apiSearched = false;
        this.apiError = '';
        sessionStorage.removeItem('shiori_comic_api_state');
    },
    syncProgress(form) {
        if (form.status === 'completed') {
            if (form.total_chapters) form.current_chapter = form.total_chapters;
            if (form.total_volumes) form.current_volume = form.total_volumes;
        } else if (form.status === 'plan_to_read') {
            form.current_chapter = 0;
            form.current_volume = 0;
        }
    },
    openImportModal(item) {
        this.importForm = {
            mal_id: item.mal_id,
            type: item.type || 'Manga',
            title: item.title,
            image_url: item.image_url ?? '',
            total_chapters: item.total_chapters ?? '',
            total_volumes: item.total_volumes ?? '',
            author: item.author ?? '',
            score_mal: item.score_mal ?? '',
            synopsis: item.synopsis ?? '',
            status: 'reading',
            current_chapter: 0,
            current_volume: 0,
            personal_rating: '',
            review_notes: '',
            genres: (item.genres ?? []).map(g => typeof g === 'string' ? g : g.name).filter(Boolean).join(', ')
        };
        this.showImportModal = true;
    },
    async searchApi() {
        if (this.apiQuery.trim().length < 2) return;
        this.loadingApi = true;
        this.apiSearched = false;
        this.apiError = '';
        try {
            const res = await fetch(`{{ route('my-comics.api-search') }}?q=${encodeURIComponent(this.apiQuery)}`);
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();
            this.apiResults = json.data || [];
            this.apiSearched = true;
            sessionStorage.setItem('shiori_comic_api_state', JSON.stringify({
                query: this.apiQuery,
                results: this.apiResults
            }));
        } catch (e) {
            this.apiError = 'Failed to fetch from API (' + e.message + ').';
        } finally {
            this.loadingApi = false;
        }
    },
    openEdit(log) {
        this.editAction = `/my-comics/${log.id}`;
        this.editForm = {
            title: log.comic.title,
            total_chapters: log.comic.total_chapters ?? '',
            total_volumes: log.comic.total_volumes ?? '',
            status: log.status,
            current_chapter: log.current_chapter,
            current_volume: log.current_volume,
            personal_rating: log.personal_rating ?? '',
            review_notes: log.review_notes ?? '',
            genres: (log.comic.genres ?? []).map(g => g.name).join(', ')
        };
        this.showEditModal = true;
    }
}" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">My Comic List</h1>
            <p class="text-sm text-slate-400">Search online catalog, add custom Manga/Manhwa/Manhua, and track chapters</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button @click="showManualModal = true"
                    class="w-full sm:w-auto px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-sm font-semibold text-white transition">
                + Add Manual
            </button>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-2">
            <h2 class="text-sm font-semibold text-emerald-400">Find &amp; Add Comic Online (Jikan / AniList)</h2>
            <span class="text-xs text-slate-500">Search Manga, Manhwa, Manhua, or Novel and add directly to your list</span>
        </div>

        <form @submit.prevent="searchApi" class="flex flex-col sm:flex-row gap-2.5 sm:gap-3">
            <input type="text" x-model="apiQuery" placeholder="Search comic to add (e.g. Naruto, Solo Leveling)..."
                   class="w-full sm:flex-1 rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2 text-sm text-slate-100 focus:border-emerald-500 focus:outline-none">
            <div class="flex gap-2 shrink-0">
                <button type="submit" :disabled="loadingApi"
                        class="flex-1 sm:flex-initial px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 text-sm font-semibold text-white transition">
                    <span x-show="!loadingApi">Search Online</span>
                    <span x-show="loadingApi" x-cloak>Searching...</span>
                </button>
                <button type="button" x-show="apiResults.length > 0 || apiSearched" x-cloak @click="clearApiSearch()"
                        class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-slate-300 transition">
                    ✕ Close
                </button>
            </div>
        </form>

        <p x-show="apiError" x-text="apiError" x-cloak class="text-sm text-rose-400"></p>
        <p x-show="apiSearched && apiResults.length === 0 && !apiError" x-cloak class="text-sm text-slate-400">
            No results found for "<span x-text="apiQuery"></span>". You can use <strong>+ Add Manual</strong> above.
        </p>

        <div x-show="apiResults.length > 0" x-cloak class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
            <template x-for="item in apiResults" :key="item.mal_id">
                <div class="bg-slate-950 border border-slate-800 rounded-xl overflow-hidden flex flex-col relative">
                    <span x-show="existingMalIds.includes(Number(item.mal_id))" x-cloak
                          class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-emerald-600/90 text-white text-[10px] font-bold shadow">
                        ✓ Added
                    </span>
                    <img :src="item.image_url || 'https://via.placeholder.com/300x400?text=No+Image'" :alt="item.title"
                         class="h-44 w-full object-cover">
                    <div class="p-3 flex-1 flex flex-col justify-between gap-3">
                        <div>
                            <span class="inline-block px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 text-[10px] font-semibold uppercase mb-1" x-text="item.type"></span>
                            <h3 class="text-sm font-semibold text-slate-100 line-clamp-2" x-text="item.title"></h3>
                            <p class="text-xs text-slate-400 mt-1" x-text="item.author || 'Unknown Author'"></p>
                        </div>
                        <button type="button" @click="openImportModal(item)"
                                :class="existingMalIds.includes(Number(item.mal_id)) ? 'bg-slate-800 hover:bg-slate-700 text-emerald-300' : 'bg-emerald-600 hover:bg-emerald-500 text-white'"
                                class="w-full py-1.5 rounded-lg text-xs font-semibold transition">
                            <span x-text="existingMalIds.includes(Number(item.mal_id)) ? 'Update in My List' : '+ Add to My List'"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <form method="GET" action="{{ route('my-comics.index') }}" class="flex flex-col sm:flex-row flex-1 gap-2">
                @if($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="hidden" name="view" value="{{ $viewMode }}">
                <select name="genre" onchange="this.form.requestSubmit()" aria-label="Filter comics by genre" class="w-full sm:w-48 rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    <option value="">All genres</option>
                    @foreach($genres as $genre)<option value="{{ $genre->slug }}" @selected($genreSlug === $genre->slug)>{{ $genre->name }}</option>@endforeach
                </select>
                <input type="text" name="q" value="{{ $q }}"
                       placeholder="Search my reading list (title, author, type, notes)..."
                       class="w-full sm:flex-1 rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2 text-sm text-slate-100 focus:border-emerald-500 focus:outline-none">
                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 sm:flex-initial px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-xs font-semibold text-white transition">
                        Search
                    </button>
                    @if($q !== '')
                        <a href="{{ route('my-comics.index', array_filter(['status' => $status, 'view' => $viewMode])) }}"
                           class="px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-300 flex items-center justify-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="grid grid-cols-2 sm:inline-flex items-center gap-1 bg-slate-950 border border-slate-800 rounded-lg p-1 w-full sm:w-auto">
                <a href="{{ route('my-comics.index', array_filter(['status' => $status, 'q' => $q, 'view' => 'grid'])) }}"
                   class="text-center px-3 py-1.5 rounded-md text-xs font-semibold transition {{ $viewMode === 'grid' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white' }}">
                    Grid
                </a>
                <a href="{{ route('my-comics.index', array_filter(['status' => $status, 'q' => $q, 'view' => 'list'])) }}"
                   class="text-center px-3 py-1.5 rounded-md text-xs font-semibold transition {{ $viewMode === 'list' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white' }}">
                    List
                </a>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            @php
                $tabs = [
                    '' => ['label' => 'All', 'count' => $counts['all']],
                    'reading' => ['label' => 'Reading', 'count' => $counts['reading']],
                    'completed' => ['label' => 'Completed', 'count' => $counts['completed']],
                    'plan_to_read' => ['label' => 'Plan to Read', 'count' => $counts['plan_to_read']],
                    'dropped' => ['label' => 'Dropped', 'count' => $counts['dropped']],
                ];
            @endphp
            @foreach($tabs as $key => $tab)
                <a href="{{ route('my-comics.index', array_filter(['status' => $key, 'q' => $q, 'view' => $viewMode])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $status === $key ? 'bg-emerald-600 text-white' : 'bg-slate-950 border border-slate-800 text-slate-300 hover:bg-slate-800' }}">
                    {{ $tab['label'] }} ({{ $tab['count'] }})
                </a>
            @endforeach
        </div>
    </div>

    @if($viewMode === 'list')
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-950/60 text-slate-400 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3 text-left">Comic</th>
                            <th class="px-4 py-3 text-center">Type</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Progress</th>
                            <th class="px-4 py-3 text-center">Rating</th>
                            <th class="px-4 py-3 text-center">Notes</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($logs as $log)
                            @php
                                $totalCh = $log->comic->total_chapters;
                                $badgeColor = match($log->status) {
                                    'reading' => 'bg-emerald-500/20 text-emerald-300',
                                    'completed' => 'bg-indigo-500/20 text-indigo-300',
                                    'plan_to_read' => 'bg-slate-700/50 text-slate-300',
                                    'dropped' => 'bg-rose-500/20 text-rose-300',
                                };
                            @endphp
                            <tr class="hover:bg-slate-800/40">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $log->comic->image_url ?? 'https://via.placeholder.com/60x85?text=Comic' }}"
                                             alt="{{ $log->comic->title }}"
                                             class="w-10 h-14 object-cover rounded bg-slate-800 shrink-0">
                                        <div>
                                            <p class="font-semibold text-slate-100">{{ $log->comic->title }}</p>
                                            <p class="text-xs text-slate-400">{{ $log->comic->author ?? 'Unknown Author' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-block whitespace-nowrap px-2 py-0.5 rounded bg-amber-500/15 text-amber-300 text-[10px] font-semibold uppercase">
                                        {{ $log->comic->type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-block whitespace-nowrap px-2 py-0.5 rounded text-[11px] font-semibold uppercase {{ $badgeColor }}">
                                        {{ str_replace('_', ' ', $log->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-slate-300 whitespace-nowrap">
                                    Ch. {{ $log->current_chapter }} / {{ $totalCh ?? '?' }}
                                </td>
                                <td class="px-4 py-3 text-center text-amber-400 font-semibold whitespace-nowrap">
                                    {{ $log->personal_rating ? "★ {$log->personal_rating}/10" : '-' }}
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-400 max-w-xs truncate">
                                    {{ $log->review_notes ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-left whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <form method="POST" action="{{ route('my-comics.increment', $log) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-xs font-semibold text-white transition">
                                                +1 Ch
                                            </button>
                                        </form>
                                        <button @click="openEdit({{ $log->toJson() }})"
                                                class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-xs font-medium text-slate-200 transition">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('my-comics.destroy', $log) }}" class="inline"
                                              onsubmit="return confirm('Remove this comic from your list?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded bg-slate-800 hover:bg-rose-600 text-xs font-medium text-slate-200 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-400">
                                    No comic entries match your search/filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($logs as $log)
                @php
                    $totalCh = $log->comic->total_chapters;
                    $percent = $totalCh ? min(100, round(($log->current_chapter / $totalCh) * 100)) : 0;
                    $badgeColor = match($log->status) {
                        'reading' => 'bg-emerald-500/20 text-emerald-300',
                        'completed' => 'bg-indigo-500/20 text-indigo-300',
                        'plan_to_read' => 'bg-slate-700/50 text-slate-300',
                        'dropped' => 'bg-rose-500/20 text-rose-300',
                    };
                @endphp
                <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden flex flex-col">
                    <div class="flex gap-4 p-4">
                        <img src="{{ $log->comic->image_url ?? 'https://via.placeholder.com/120x170?text=Comic' }}"
                             alt="{{ $log->comic->title }}"
                             loading="lazy"
                             class="w-24 h-36 object-cover rounded-xl shrink-0 bg-slate-800">
                        <div class="flex-1 min-w-0 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase {{ $badgeColor }}">
                                        {{ str_replace('_', ' ', $log->status) }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded bg-amber-500/15 text-amber-300 text-[10px] font-semibold uppercase">
                                        {{ $log->comic->type }}
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-white mt-1.5 line-clamp-2">{{ $log->comic->title }}</h3>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $log->comic->author ?? 'Unknown Author' }}</p>
                            </div>

                            <div class="mt-3">
                                <div class="flex justify-between text-xs text-slate-300 mb-1">
                                    <span>Ch. {{ $log->current_chapter }} / {{ $totalCh ?? '?' }}</span>
                                    @if($log->personal_rating)
                                        <span class="text-amber-400 font-semibold">★ {{ $log->personal_rating }}/10</span>
                                    @endif
                                </div>
                                <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($log->review_notes)
                        <p class="px-4 pb-3 text-xs text-slate-400 line-clamp-2 italic">"{{ $log->review_notes }}"</p>
                    @endif

                    <div class="mt-auto px-4 py-3 bg-slate-950/60 border-t border-slate-800 flex items-center justify-between gap-2">
                        <form method="POST" action="{{ route('my-comics.increment', $log) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-xs font-semibold text-white transition">
                                +1 Ch
                            </button>
                        </form>

                        <div class="flex items-center gap-2">
                            <button @click="openEdit({{ $log->toJson() }})"
                                    class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-medium text-slate-200 transition">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('my-comics.destroy', $log) }}"
                                  onsubmit="return confirm('Remove this comic from your list?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-rose-600 text-xs font-medium text-slate-200 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center text-slate-400">
                    No comic entries found for this filter/search. Use <strong>Search Online</strong> or <strong>+ Add Manual</strong> above!
                </div>
            @endforelse
        </div>
    @endif

    {{ $logs->onEachSide(1)->links('vendor.pagination.shiori', ['accent' => 'emerald']) }}

    <div x-show="showImportModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-3 sm:p-4">
        <div @click.away="showImportModal = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-5 sm:p-6 space-y-4 max-h-[90vh] overflow-y-auto">
            <div>
                <h2 class="text-lg font-bold text-white">Add Comic to Reading List</h2>
                <p class="text-sm font-semibold text-emerald-400 mt-1" x-text="'[' + importForm.type + '] ' + importForm.title"></p>
                <p class="text-xs text-slate-400" x-text="(importForm.author || 'Unknown Author') + ' · ' + (importForm.total_chapters || '?') + ' ch'"></p>
            </div>
            <form method="POST" action="{{ route('my-comics.import') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="mal_id" :value="importForm.mal_id">
                <input type="hidden" name="type" :value="importForm.type">
                <input type="hidden" name="title" :value="importForm.title">
                <input type="hidden" name="image_url" :value="importForm.image_url">
                <input type="hidden" name="total_chapters" :value="importForm.total_chapters">
                <input type="hidden" name="total_volumes" :value="importForm.total_volumes">
                <input type="hidden" name="author" :value="importForm.author">
                <input type="hidden" name="score_mal" :value="importForm.score_mal">
                <input type="hidden" name="synopsis" :value="importForm.synopsis">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Status *</label>
                        <select name="status" x-model="importForm.status" @change="syncProgress(importForm)"
                                class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                            <option value="reading">Reading</option>
                            <option value="plan_to_read">Plan to Read</option>
                            <option value="completed">Completed</option>
                            <option value="dropped">Dropped</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Chapter</label>
                        <input type="number" name="current_chapter" x-model="importForm.current_chapter" min="0" required
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Volume</label>
                        <input type="number" name="current_volume" x-model="importForm.current_volume" min="0" required
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Personal Rating (1–10)</label>
                    <input type="number" name="personal_rating" x-model="importForm.personal_rating" min="1" max="10"
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Genres (comma separated)</label>
                    <input name="genres" x-model="importForm.genres" list="comic-genre-suggestions" placeholder="Action, Fantasy" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Review Notes</label>
                    <textarea name="review_notes" rows="3" x-model="importForm.review_notes"
                              class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showImportModal = false" class="px-4 py-2 rounded-lg bg-slate-800 text-sm text-slate-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-sm font-semibold text-white">Add</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="showManualModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-3 sm:p-4">
        <div @click.away="showManualModal = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-lg w-full p-5 sm:p-6 space-y-4 max-h-[90vh] overflow-y-auto">
            <h2 class="text-lg font-bold text-white">Add Custom / Manual Comic</h2>
            <form method="POST" action="{{ route('my-comics.manual') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs text-slate-400 mb-1">Title *</label>
                        <input type="text" name="title" required placeholder="e.g. Lookism"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Type *</label>
                        <select name="type" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                            <option value="Manga">Manga</option>
                            <option value="Manhwa">Manhwa</option>
                            <option value="Manhua">Manhua</option>
                            <option value="One-shot">One-shot</option>
                            <option value="Novel">Novel</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Author</label>
                        <input type="text" name="author" placeholder="Author name"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Total Chapters</label>
                        <input type="number" name="total_chapters" x-model="manualForm.total_chapters" @input="syncProgress(manualForm)" min="1" placeholder="200"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Total Volumes</label>
                        <input type="number" name="total_volumes" x-model="manualForm.total_volumes" @input="syncProgress(manualForm)" min="1" placeholder="14"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Cover Image URL (optional)</label>
                    <input type="url" name="image_url" placeholder="https://..."
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs text-slate-400 mb-1">Status *</label>
                        <select name="status" x-model="manualForm.status" @change="syncProgress(manualForm)"
                                class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                            <option value="reading">Reading</option>
                            <option value="plan_to_read">Plan to Read</option>
                            <option value="completed">Completed</option>
                            <option value="dropped">Dropped</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Chapter</label>
                        <input type="number" name="current_chapter" x-model="manualForm.current_chapter" min="0" required
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Volume</label>
                        <input type="number" name="current_volume" x-model="manualForm.current_volume" min="0" required
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Personal Rating (1–10)</label>
                    <input type="number" name="personal_rating" min="1" max="10"
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Genres (comma separated)</label>
                    <input name="genres" x-model="manualForm.genres" list="comic-genre-suggestions" placeholder="Action, Fantasy" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Review Notes</label>
                    <textarea name="review_notes" rows="2"
                              class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showManualModal = false" class="px-4 py-2 rounded-lg bg-slate-800 text-sm text-slate-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-sm font-semibold text-white">Create &amp; Add</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-3 sm:p-4">
        <div @click.away="showEditModal = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-5 sm:p-6 space-y-4 max-h-[90vh] overflow-y-auto">
            <div>
                <h2 class="text-lg font-bold text-white" x-text="'Edit: ' + editForm.title"></h2>
                <p x-show="editForm.total_chapters || editForm.total_volumes" class="text-xs text-slate-400 mt-0.5"
                   x-text="(editForm.total_chapters ? editForm.total_chapters + ' ch' : '? ch') + ' · ' + (editForm.total_volumes ? editForm.total_volumes + ' vol' : '? vol')"></p>
            </div>
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Status *</label>
                        <select name="status" x-model="editForm.status" @change="syncProgress(editForm)"
                                class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                            <option value="reading">Reading</option>
                            <option value="plan_to_read">Plan to Read</option>
                            <option value="completed">Completed</option>
                            <option value="dropped">Dropped</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Chapter</label>
                        <input type="number" name="current_chapter" x-model="editForm.current_chapter" min="0" required
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Volume</label>
                        <input type="number" name="current_volume" x-model="editForm.current_volume" min="0" required
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Personal Rating (1–10)</label>
                    <input type="number" name="personal_rating" x-model="editForm.personal_rating" min="1" max="10"
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Genres (comma separated)</label>
                    <input name="genres" x-model="editForm.genres" list="comic-genre-suggestions" placeholder="Action, Fantasy" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Review Notes</label>
                    <textarea name="review_notes" rows="3" x-model="editForm.review_notes"
                              class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showEditModal = false" class="px-4 py-2 rounded-lg bg-slate-800 text-sm text-slate-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-sm font-semibold text-white">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
