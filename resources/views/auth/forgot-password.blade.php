@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
    <div class="text-center mb-6">
        <img src="{{ asset('images/shiorilist-logo.png') }}" alt="ShioriList Logo"
             class="h-24 w-24 mx-auto mb-3 object-contain">
        <h1 class="text-2xl font-bold text-indigo-400">Forgot Password</h1>
        <p class="text-sm text-slate-400 mt-1">Enter your registered email to receive a password reset link</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg bg-slate-950 border px-3.5 py-2.5 text-sm text-slate-100 focus:outline-none {{ $errors->has('email') ? 'border-rose-500 focus:border-rose-400' : 'border-slate-700 focus:border-indigo-500' }}">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-500 py-2.5 text-sm font-semibold text-white transition">
            Send Reset Link
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-400">
        Remember your password?
        <a href="{{ route('login') }}" class="text-indigo-400 hover:underline font-medium">Back to Login</a>
    </p>
</div>
@endsection
