@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
    <div class="text-center mb-6">
        <img src="{{ asset('images/shiorilist-logo.png') }}" alt="ShioriList Logo"
             class="h-24 w-24 mx-auto mb-3 object-contain">
        <h1 class="text-2xl font-bold text-indigo-400">Reset Password</h1>
        <p class="text-sm text-slate-400 mt-1">Create a new password for your ShioriList account</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autofocus
                   class="w-full rounded-lg bg-slate-950 border px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none {{ $errors->has('email') ? 'border-rose-500 focus:border-rose-400' : 'border-slate-700 focus:border-indigo-500' }}">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-1">New Password</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2.5 text-sm text-slate-100 focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-1">Confirm New Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3.5 py-2.5 text-sm text-slate-100 focus:border-indigo-500 focus:outline-none">
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-500 py-2.5 text-sm font-semibold text-white transition">
            Reset Password
        </button>
    </form>
</div>
@endsection
