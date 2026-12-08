@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-indigo-400">🔖 ShioriList</h1>
        <p class="text-sm text-slate-400 mt-1">Sign in to manage your Anime &amp; Comic lists</p>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2.5 text-sm text-slate-100 focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-1">Password</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2.5 text-sm text-slate-100 focus:border-indigo-500 focus:outline-none">
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-500 py-2.5 text-sm font-semibold text-white transition">
            Sign In
        </button>
    </form>

    <div class="mt-6 pt-6 border-t border-slate-800">
        <p class="text-xs text-center text-slate-400 uppercase tracking-wider mb-3">Portfolio Quick-Demo Login</p>
        <div class="grid grid-cols-2 gap-3">
            <form method="POST" action="{{ route('demo.login', 'admin') }}">
                @csrf
                <button type="submit"
                        class="w-full rounded-lg bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 py-2 text-xs font-semibold text-amber-300 transition">
                    Login as Demo Admin
                </button>
            </form>
            <form method="POST" action="{{ route('demo.login', 'user') }}">
                @csrf
                <button type="submit"
                        class="w-full rounded-lg bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/30 py-2 text-xs font-semibold text-emerald-300 transition">
                    Login as Demo User
                </button>
            </form>
        </div>
    </div>

    <p class="mt-6 text-center text-sm text-slate-400">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-indigo-400 hover:underline font-medium">Register</a>
    </p>
</div>
@endsection
