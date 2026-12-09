<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Comic;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $activeThreshold = now()->subMinutes(5)->getTimestamp();

        $onlineSessions = DB::table('sessions')
            ->whereNotNull('user_id')
            ->where('last_activity', '>=', $activeThreshold)
            ->select(
                'user_id',
                DB::raw('MAX(last_activity) as last_active_at'),
                DB::raw('MAX(ip_address) as ip_address')
            )
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $allSessions = DB::table('sessions')
            ->whereNotNull('user_id')
            ->select('user_id', DB::raw('MAX(last_activity) as last_active_at'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $users = User::withCount(['animeLogs', 'comicLogs'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function (User $user) use ($onlineSessions, $allSessions) {
                $online = $onlineSessions->get($user->id);
                $last = $allSessions->get($user->id);

                $user->is_online = $online !== null;
                $user->last_active_human = $last
                    ? Carbon::createFromTimestamp($last->last_active_at)->diffForHumans()
                    : 'Never';

                $rawEmailHash = $user->email_hash ?: User::hashEmail((string) $user->email);
                $user->email_hash_preview = substr($rawEmailHash, 0, 12) . '...';

                $sessionIp = $online->ip_address ?? null;
                if ($sessionIp) {
                    $hashedIp = filter_var($sessionIp, FILTER_VALIDATE_IP)
                        ? hash_hmac('sha256', $sessionIp, (string) config('app.key'))
                        : $sessionIp;
                    $user->ip_hash_preview = substr($hashedIp, 0, 12) . '...';
                } else {
                    $user->ip_hash_preview = '-';
                }

                return $user;
            });

        $onlineUsersCount = $users->where('is_online', true)->where('role', 'user')->count();
        $totalOnlineCount = $users->where('is_online', true)->count();

        return view('admin.dashboard', [
            'onlineUsersCount' => $onlineUsersCount,
            'totalOnlineCount' => $totalOnlineCount,
            'totalUsers' => $users->where('role', 'user')->count(),
            'totalAnimes' => Anime::count(),
            'totalComics' => Comic::count(),
            'users' => $users,
        ]);
    }
}
