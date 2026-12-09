@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="space-y-6 sm:space-y-8">
    <!-- Hero Header -->
    <div class="text-center max-w-2xl mx-auto space-y-2 sm:space-y-3 pt-1 sm:pt-2">
        <img src="{{ asset('images/shiorilist-logo.png') }}" alt="ShioriList Logo"
             class="h-28 w-28 sm:h-44 sm:w-44 mx-auto object-contain">
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
            Welcome to <span class="text-indigo-400">ShioriList</span>
        </h1>
        <p class="text-sm sm:text-base text-slate-400">
            Your personal tracker to keep up with your favorite <strong class="text-indigo-300">Anime</strong> watchlists and <strong class="text-emerald-300">Comic</strong> (Manga, Manhwa, Manhua) reading lists.
        </p>
    </div>

    <!-- Account Reminder Banner (for Guests) -->
    @guest
        <div class="rounded-2xl bg-amber-500/10 border border-amber-500/30 px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <span class="text-xl leading-none">⚠️</span>
                <div>
                    <p class="text-sm font-semibold text-amber-300">Create an Account First</p>
                    <p class="text-xs sm:text-sm text-amber-200/80 mt-0.5">
                        To search, save, and track your Anime or Comic progress, please <strong>Sign Up</strong> or <strong>Login</strong> first.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold transition">
                    Sign Up Now
                </a>
                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold transition">
                    Login
                </a>
            </div>
        </div>
    @endguest

    <!-- Two Main Boxes: Left = Anime, Right = Comic -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-8">
        <!-- Left Box: Anime -->
        <div class="group bg-slate-900 border border-slate-800 hover:border-indigo-500/50 rounded-2xl overflow-hidden shadow-xl flex flex-col transition">
            <div class="relative h-56 sm:h-72 bg-gradient-to-br from-indigo-950 via-slate-900 to-purple-950 overflow-hidden flex items-center justify-center">
                @if($latestAnime)
                    <img src="{{ $latestAnime->image_url }}"
                         alt=""
                         aria-hidden="true"
                         class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 opacity-45">
                    <img src="{{ $latestAnime->image_url }}"
                         alt="{{ $latestAnime->title }}"
                         onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx151807-it355ZgzquUd.png';"
                         class="relative z-10 h-full w-auto max-w-full object-contain pt-3 pb-12 px-4 drop-shadow-2xl group-hover:scale-105 transition duration-500">
                @else
                    <img src="https://s4.anilist.co/file/anilistcdn/media/anime/banner/151807-37yfQA3ym8PA.jpg"
                         alt="Solo Leveling Anime"
                         onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx151807-it355ZgzquUd.png';"
                         class="w-full h-full object-cover object-center opacity-85 group-hover:scale-105 transition duration-500">
                @endif
                <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent"></div>
                <div class="absolute z-20 bottom-3 left-4 right-4 sm:bottom-4 sm:left-5 sm:right-5 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="px-3 py-1 rounded-full bg-indigo-600/90 text-white text-xs font-bold uppercase tracking-wider shrink-0">
                            🎬 Anime
                        </span>
                        @if($latestAnime)
                            <span class="px-2.5 py-1 rounded-full bg-slate-950/80 border border-slate-700 text-xs text-slate-200 truncate">
                                Latest: {{ $latestAnime->title }}
                            </span>
                        @endif
                    </div>
                    @auth
                        <span class="px-3 py-1 rounded-full bg-slate-950/80 border border-slate-700 text-xs text-indigo-300 font-semibold shrink-0">
                            {{ $animeCount }} Saved
                        </span>
                    @endauth
                </div>
            </div>

            <div class="p-6 flex-1 flex flex-col justify-between space-y-5">
                <div class="space-y-2">
                    <h2 class="text-xl font-bold text-white">Anime Watchlist</h2>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Search anime titles online or add manually, track episodes with the quick <code class="text-indigo-300">+1 Ep</code> button, rate 1–10, and filter by status (Watching, Completed, Plan to Watch, Dropped).
                    </p>
                </div>

                @auth
                    <a href="{{ route('my-animes.index') }}"
                       class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-center text-sm font-semibold text-white transition">
                        Open My Animes &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-center text-sm font-semibold text-white transition">
                        Login to Track Anime &rarr;
                    </a>
                @endauth
            </div>
        </div>

        <!-- Right Box: Comic -->
        <div class="group bg-slate-900 border border-slate-800 hover:border-emerald-500/50 rounded-2xl overflow-hidden shadow-xl flex flex-col transition">
            <div class="relative h-56 sm:h-72 bg-gradient-to-br from-emerald-950 via-slate-900 to-teal-950 overflow-hidden flex items-center justify-center">
                @if($latestComic)
                    <img src="{{ $latestComic->image_url }}"
                         alt=""
                         aria-hidden="true"
                         class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 opacity-45">
                    <img src="{{ $latestComic->image_url }}"
                         alt="{{ $latestComic->title }}"
                         onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/manga/cover/large/bx30044-vPmoz3vTPvZs.jpg';"
                         class="relative z-10 h-full w-auto max-w-full object-contain pt-3 pb-12 px-4 drop-shadow-2xl group-hover:scale-105 transition duration-500">
                @else
                    <img src="https://s4.anilist.co/file/anilistcdn/media/manga/banner/30044-3Q6rPDp3ZBIZ.jpg"
                         alt="Gintama Comic"
                         onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/manga/cover/large/bx30044-vPmoz3vTPvZs.jpg';"
                         class="w-full h-full object-cover object-center opacity-85 group-hover:scale-105 transition duration-500">
                @endif
                <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent"></div>
                <div class="absolute z-20 bottom-3 left-4 right-4 sm:bottom-4 sm:left-5 sm:right-5 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="px-3 py-1 rounded-full bg-emerald-600/90 text-white text-xs font-bold uppercase tracking-wider shrink-0">
                            📚 Comic
                        </span>
                        @if($latestComic)
                            <span class="px-2.5 py-1 rounded-full bg-slate-950/80 border border-slate-700 text-xs text-slate-200 truncate">
                                Latest: {{ $latestComic->title }}
                            </span>
                        @endif
                    </div>
                    @auth
                        <span class="px-3 py-1 rounded-full bg-slate-950/80 border border-slate-700 text-xs text-emerald-300 font-semibold shrink-0">
                            {{ $comicCount }} Saved
                        </span>
                    @endauth
                </div>
            </div>

            <div class="p-6 flex-1 flex flex-col justify-between space-y-5">
                <div class="space-y-2">
                    <h2 class="text-xl font-bold text-white">Comic Reading List</h2>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Manage your Manga, Manhwa, Manhua, and Novel reading lists. Track chapters &amp; volumes with the quick <code class="text-emerald-300">+1 Ch</code> button, review notes, and list search.
                    </p>
                </div>

                @auth
                    <a href="{{ route('my-comics.index') }}"
                       class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-center text-sm font-semibold text-white transition">
                        Open My Comics &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-center text-sm font-semibold text-white transition">
                        Login to Track Comics &rarr;
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
