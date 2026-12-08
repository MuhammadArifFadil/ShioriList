@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">
    <div class="text-center mb-8">
        <img src="{{ asset('images/shiorilist-logo.png') }}" alt="ShioriList Logo"
             class="h-16 w-16 mx-auto mb-3 rounded-xl object-cover bg-white p-1 shadow">
        <h1 class="text-2xl font-bold text-indigo-400">ShioriList</h1>
        <p class="text-sm text-slate-400 mt-1">Sign in to manage your Anime &amp; Comic lists</p>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg bg-slate-950 border px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none {{ $errors->has('email') ? 'border-rose-500 focus:border-rose-400' : 'border-slate-700 focus:border-indigo-500' }}">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-1">Password</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-lg bg-slate-950 border px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none {{ $errors->has('password') ? 'border-rose-500 focus:border-rose-400' : 'border-slate-700 focus:border-indigo-500' }}">
            @error('password')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-500 py-2.5 text-sm font-semibold text-white transition">
            Sign In
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-400">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-indigo-400 hover:underline font-medium">Sign Up</a>
    </p>
</div>
@endsection
