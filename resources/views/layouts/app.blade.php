<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShioriList') — Anime &amp; Comic Tracker</title>
    <link rel="icon" type="image/png" href="{{ asset('images/shiorilist-logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col antialiased">
    <nav x-data="{ mobileOpen: false }" class="bg-slate-900/90 border-b border-slate-800 sticky top-0 z-40 backdrop-blur">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-6">
                    <a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}"
                       class="flex items-center gap-2 text-base sm:text-lg font-bold tracking-tight text-indigo-400 shrink-0">
                        <img src="{{ asset('images/shiorilist-logo.png') }}" alt="ShioriList Logo"
                             class="h-9 w-9 sm:h-10 sm:w-10 object-contain">
                        <span>ShioriList</span>
                    </a>

                    @auth
                        <div class="hidden md:flex items-center gap-2">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                                    User Monitor
                                </a>
                            @else
                                <a href="{{ route('home') }}"
                                   class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Home
                                </a>
                                <a href="{{ route('my-animes.index') }}"
                                   class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('my-animes.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                                    My Animes
                                </a>
                                <a href="{{ route('my-comics.index') }}"
                                   class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('my-comics.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                                    My Comics
                                </a>
                            @endif
                        </div>
                    @endauth
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    @auth
                        <div class="hidden md:flex items-center gap-3">
                            <p class="text-sm font-medium text-slate-200">{{ auth()->user()->name }}</p>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-rose-600 text-slate-200 transition">
                                    Logout
                                </button>
                            </form>
                        </div>

                        <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Toggle Menu"
                                class="md:hidden inline-flex items-center justify-center p-2 rounded-lg bg-slate-800 text-slate-200 hover:bg-slate-700 transition">
                            <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg x-show="mobileOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-200 hover:bg-slate-800 transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white transition">
                            Sign Up
                        </a>
                    @endauth
                </div>
            </div>

            @auth
                <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-slate-800 py-3 space-y-2">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                            User Monitor
                        </a>
                    @else
                        <a href="{{ route('home') }}"
                           class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                            Home
                        </a>
                        <a href="{{ route('my-animes.index') }}"
                           class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('my-animes.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                            My Animes
                        </a>
                        <a href="{{ route('my-comics.index') }}"
                           class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('my-comics.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                            My Comics
                        </a>
                    @endif

                    <div class="pt-2 mt-2 border-t border-slate-800 flex items-center justify-between px-3">
                        <span class="text-sm font-medium text-slate-300">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-rose-600 text-slate-200 transition">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8">
        @if(session('success'))
            <div class="mb-5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-sm text-emerald-300 flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-rose-500/10 border border-rose-500/30 px-4 py-3 text-sm text-rose-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-900 py-4 text-center text-xs text-slate-500">
        ShioriList &middot; Personal Anime &amp; Comic Tracker
    </footer>
</body>
</html>
