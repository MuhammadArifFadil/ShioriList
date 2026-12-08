@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">
    <div class="text-center mb-8">
        <img src="{{ asset('images/shiorilist-logo.png') }}" alt="ShioriList Logo"
             class="h-16 w-16 mx-auto mb-3 rounded-xl object-cover bg-white p-1 shadow">
        <h1 class="text-2xl font-bold text-indigo-400">Create Account</h1>
        <p class="text-sm text-slate-400 mt-1">Start tracking your Anime &amp; Comic journey</p>
    </div>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-slate-300 mb-1">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2.5 text-sm text-slate-100 focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2.5 text-sm text-slate-100 focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-1">Password</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2.5 text-sm text-slate-100 focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-1">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2.5 text-sm text-slate-100 focus:border-indigo-500 focus:outline-none">
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-500 py-2.5 text-sm font-semibold text-white transition">
            Register
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-400">
        Already have an account?
        <a href="{{ route('login') }}" class="text-indigo-400 hover:underline font-medium">Sign In</a>
    </p>
</div>
@endsection
