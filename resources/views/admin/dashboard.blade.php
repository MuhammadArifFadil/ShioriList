@extends('layouts.app')

@section('title', 'Admin Monitor')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">User Activity Monitor</h1>
            <p class="text-sm text-slate-400">Real-time overview of online users (active within last 5 minutes)</p>
        </div>
        <a href="{{ route('admin.dashboard') }}"
           class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-slate-200 transition self-start">
            ↻ Refresh Status
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
        <div class="bg-slate-900 border border-emerald-500/30 rounded-2xl p-4 sm:p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-400">Users Online Now</p>
                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            </div>
            <p class="text-3xl font-bold text-emerald-400 mt-2">{{ $onlineUsersCount }}</p>
            <p class="text-xs text-slate-500 mt-1">Total online incl. admin: {{ $totalOnlineCount }}</p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <p class="text-sm text-slate-400">Registered Users</p>
            <p class="text-3xl font-bold text-amber-400 mt-2">{{ $totalUsers }}</p>
            <p class="text-xs text-slate-500 mt-1">Standard tracker accounts</p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <p class="text-sm text-slate-400">Catalog Animes</p>
            <p class="text-3xl font-bold text-indigo-400 mt-2">{{ $totalAnimes }}</p>
            <p class="text-xs text-slate-500 mt-1">Added by users &amp; seeders</p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <p class="text-sm text-slate-400">Catalog Comics</p>
            <p class="text-3xl font-bold text-cyan-400 mt-2">{{ $totalComics }}</p>
            <p class="text-xs text-slate-500 mt-1">Added by users &amp; seeders</p>
        </div>
    </div>

    <!-- Users Online Status Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between">
            <h2 class="text-base font-semibold text-white">All Accounts &amp; Online Status</h2>
            <span class="text-xs text-slate-400">{{ $users->count() }} accounts</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-950/60 text-slate-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">Anime Logs</th>
                        <th class="px-6 py-3">Comic Logs</th>
                        <th class="px-6 py-3">Last Active</th>
                        <th class="px-6 py-3">IP Hash</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-800/40">
                            <td class="px-6 py-3.5">
                                @if($u->is_online)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Online
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-800 text-slate-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span> Offline
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5">
                                <p class="font-medium text-slate-100">{{ $u->name }}</p>
                                <p class="text-xs text-slate-400 font-mono" title="SHA-256 Protected Email Hash">sha256:{{ $u->email_hash_preview }}</p>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold uppercase {{ $u->isAdmin() ? 'bg-amber-500/20 text-amber-300' : 'bg-indigo-500/20 text-indigo-300' }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-slate-300">{{ $u->anime_logs_count }}</td>
                            <td class="px-6 py-3.5 text-slate-300">{{ $u->comic_logs_count }}</td>
                            <td class="px-6 py-3.5 text-slate-400">{{ $u->last_active_human }}</td>
                            <td class="px-6 py-3.5 text-slate-400 font-mono text-xs" title="SHA-256 Protected IP Hash">{{ $u->ip_hash_preview !== '-' ? 'sha256:' . $u->ip_hash_preview : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">No users registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
