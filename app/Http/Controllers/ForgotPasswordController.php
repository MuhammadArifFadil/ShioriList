<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::findByEmail($validated['email']);

        if (! $user) {
            return back()->withErrors([
                'email' => 'This email address is not registered.',
            ])->onlyInput('email');
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email_hash],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        try {
            Mail::send('emails.password-reset', [
                'user' => $user,
                'resetUrl' => $resetUrl,
            ], function ($message) use ($user): void {
                $message->to($user->email, $user->name)
                    ->subject('Reset Your ShioriList Password');
            });
        } catch (\Throwable $e) {
            return back()->withErrors([
                'email' => 'Unable to send reset email right now. Please check mail server configuration.',
            ])->onlyInput('email');
        }

        return back()->with('success', 'A password reset link has been sent to your email address.');
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::findByEmail($validated['email']);

        if (! $user) {
            return back()->withErrors([
                'email' => 'This email address is not registered.',
            ])->onlyInput('email');
        }

        $record = DB::table('password_reset_tokens')
            ->where('email', $user->email_hash)
            ->first();

        if (! $record || ! Hash::check($validated['token'], $record->token)) {
            return back()->withErrors([
                'email' => 'This password reset token is invalid.',
            ])->onlyInput('email');
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $user->email_hash)->delete();

            return back()->withErrors([
                'email' => 'This password reset token has expired. Please request a new one.',
            ])->onlyInput('email');
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $user->email_hash)->delete();

        return redirect()->route('login')
            ->with('success', 'Your password has been reset. You can now sign in with your new password.');
    }
}
