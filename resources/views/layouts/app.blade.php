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
    <nav class="bg-slate-900/90 border-b border-slate-800 sticky top-0 z-40 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-6">
                    <a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}"
                       class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-indigo-400">
                        <img src="{{ asset('images/shiorilist-logo.png') }}" alt="ShioriList Logo"
                             class="h-9 w-9 rounded-lg object-cover bg-white p-0.5 shadow-sm">
                        <span>ShioriList</span>
                    </a>

                    @auth
                        <div class="flex items-center gap-2">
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

                <div class="flex items-center gap-3">
                    @auth
                        <div class="text-right hidden sm:block mr-1">
                            <p class="text-sm font-medium text-slate-200">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400 uppercase tracking-wider">{{ auth()->user()->role }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-rose-600 text-slate-200 transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:bg-slate-800 transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white transition">
                            Sign Up
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 rounded-xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-sm text-emerald-300 flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl bg-rose-500/10 border border-rose-500/30 px-4 py-3 text-sm text-rose-300">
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
