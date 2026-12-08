@extends('layouts.app')

@section('title', 'Manage Master Comics')

@section('content')
<div x-data="{
    jikanQuery: '',
    jikanResults: [],
    loadingJikan: false,
    jikanSearched: false,
    jikanError: '',
    showModal: false,
    editMode: false,
    formAction: '{{ route('admin.comics.store') }}',
    form: { id: '', mal_id: '', type: 'Manga', title: '', image_url: '', total_chapters: '', total_volumes: '', author: '', score_mal: '', synopsis: '' },
    async searchJikan() {
        if (this.jikanQuery.trim().length < 2) return;
        this.loadingJikan = true;
        this.jikanSearched = false;
        this.jikanError = '';
        try {
            const res = await fetch(`{{ route('admin.comics.jikan') }}?q=${encodeURIComponent(this.jikanQuery)}`);
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();
            this.jikanResults = json.data || [];
            this.jikanSearched = true;
        } catch (e) {
            this.jikanError = 'Failed to fetch from API (' + e.message + ').';
        } finally {
            this.loadingJikan = false;
        }
    },
    openCreate() {
        this.editMode = false;
        this.formAction = '{{ route('admin.comics.store') }}';
        this.form = { id: '', mal_id: '', type: 'Manga', title: '', image_url: '', total_chapters: '', total_volumes: '', author: '', score_mal: '', synopsis: '' };
        this.showModal = true;
    },
    openEdit(comic) {
        this.editMode = true;
        this.formAction = `/admin/comics/${comic.id}`;
        this.form = { ...comic };
        this.showModal = true;
    }
}" class="space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Master Comics</h1>
            <p class="text-sm text-slate-400">Import Manga, Manhwa, and Manhua from Jikan API v4</p>
        </div>
        <button @click="openCreate()"
                class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-sm font-semibold text-white transition">
            + Add Manual
        </button>
    </div>

    <!-- Jikan Import Widget -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-emerald-400">Jikan API v4 Import (Manga / Manhwa / Manhua)</h2>
        <form @submit.prevent="searchJikan" class="flex gap-3">
            <input type="text" x-model="jikanQuery" placeholder="Search MyAnimeList manga (e.g. Solo Leveling, Berserk)..."
                   class="flex-1 rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2 text-sm text-slate-100 focus:border-emerald-500 focus:outline-none">
            <button type="submit" :disabled="loadingJikan"
                    class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 text-sm font-semibold text-white transition">
                <span x-show="!loadingJikan">Search Jikan</span>
                <span x-show="loadingJikan" x-cloak>Searching...</span>
            </button>
        </form>

        <p x-show="jikanError" x-text="jikanError" x-cloak class="text-sm text-rose-400"></p>
        <p x-show="jikanSearched && jikanResults.length === 0 && !jikanError" x-cloak class="text-sm text-slate-400">
            No results found for "<span x-text="jikanQuery"></span>".
        </p>

        <div x-show="jikanResults.length > 0" x-cloak class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
            <template x-for="item in jikanResults" :key="item.mal_id">
                <div class="bg-slate-950 border border-slate-800 rounded-xl overflow-hidden flex flex-col">
                    <img :src="item.image_url || 'https://via.placeholder.com/300x400?text=No+Image'" :alt="item.title"
                         class="h-44 w-full object-cover">
                    <div class="p-3 flex-1 flex flex-col justify-between gap-3">
                        <div>
                            <span class="inline-block px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 text-[10px] font-semibold uppercase mb-1" x-text="item.type"></span>
                            <h3 class="text-sm font-semibold text-slate-100 line-clamp-2" x-text="item.title"></h3>
                            <p class="text-xs text-slate-400 mt-1" x-text="item.author || 'Unknown Author'"></p>
                        </div>
                        <form method="POST" action="{{ route('admin.comics.import') }}">
                            @csrf
                            <input type="hidden" name="mal_id" :value="item.mal_id">
                            <input type="hidden" name="type" :value="item.type">
                            <input type="hidden" name="title" :value="item.title">
                            <input type="hidden" name="image_url" :value="item.image_url">
                            <input type="hidden" name="total_chapters" :value="item.total_chapters">
                            <input type="hidden" name="total_volumes" :value="item.total_volumes">
                            <input type="hidden" name="author" :value="item.author">
                            <input type="hidden" name="score_mal" :value="item.score_mal">
                            <input type="hidden" name="synopsis" :value="item.synopsis">
                            <button type="submit"
                                    class="w-full py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-xs font-semibold text-white transition">
                                Import to DB
                            </button>
                        </form>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Master Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="p-4 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.comics.index') }}" class="flex gap-2 w-full sm:w-80">
                <input type="text" name="search" value="{{ $search }}" placeholder="Filter local comics..."
                       class="flex-1 rounded-lg bg-slate-950 border border-slate-700 px-3 py-1.5 text-sm text-slate-100 focus:border-indigo-500 focus:outline-none">
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200">
                    Filter
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-950/60 text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Comic</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Author</th>
                        <th class="px-4 py-3">Ch / Vol</th>
                        <th class="px-4 py-3">MAL Score</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($comics as $comic)
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-4 py-3 font-medium text-slate-100 flex items-center gap-3">
                                @if($comic->image_url)
                                    <img src="{{ $comic->image_url }}" alt="{{ $comic->title }}" class="w-10 h-14 object-cover rounded">
                                @endif
                                <span>{{ $comic->title }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 text-xs font-semibold">{{ $comic->type }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-300">{{ $comic->author ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $comic->total_chapters ?? '?' }} ch / {{ $comic->total_volumes ?? '?' }} vol</td>
                            <td class="px-4 py-3 text-amber-400 font-semibold">{{ $comic->score_mal ?? '-' }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button @click="openEdit({{ $comic->toJson() }})"
                                        class="px-2.5 py-1 rounded bg-slate-800 hover:bg-indigo-600 text-xs font-medium text-slate-200 transition">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.comics.destroy', $comic) }}" class="inline"
                                      onsubmit="return confirm('Delete this comic?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2.5 py-1 rounded bg-slate-800 hover:bg-rose-600 text-xs font-medium text-slate-200 transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">No comics found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($comics->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $comics->links() }}
            </div>
        @endif
    </div>

    <!-- Add/Edit Modal -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4">
        <div @click.away="showModal = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-lg w-full p-6 space-y-4">
            <h2 class="text-lg font-bold text-white" x-text="editMode ? 'Edit Comic' : 'Add Manual Comic'"></h2>
            <form method="POST" :action="formAction" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">MAL ID *</label>
                        <input type="number" name="mal_id" x-model="form.mal_id" required
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Type *</label>
                        <select name="type" x-model="form.type"
                                class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                            <option value="Manga">Manga</option>
                            <option value="Manhwa">Manhwa</option>
                            <option value="Manhua">Manhua</option>
                            <option value="One-shot">One-shot</option>
                            <option value="Novel">Novel</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Title *</label>
                    <input type="text" name="title" x-model="form.title" required
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Chapters</label>
                        <input type="number" name="total_chapters" x-model="form.total_chapters"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Volumes</label>
                        <input type="number" name="total_volumes" x-model="form.total_volumes"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">MAL Score</label>
                        <input type="number" step="0.01" min="0" max="10" name="score_mal" x-model="form.score_mal"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Author</label>
                    <input type="text" name="author" x-model="form.author"
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Image URL</label>
                    <input type="url" name="image_url" x-model="form.image_url"
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-slate-100">
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showModal = false"
                            class="px-4 py-2 rounded-lg bg-slate-800 text-sm text-slate-300">Cancel</button>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-sm font-semibold text-white">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
