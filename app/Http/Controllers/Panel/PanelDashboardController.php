<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Post;
use App\Models\Resource;
use App\Models\User;
use Illuminate\View\View;

class PanelDashboardController extends Controller
{
    /**
     * Display the management panel dashboard overview.
     */
    public function index(): View
    {
        $summary = [
            'pending_users' => User::where('status', 'pending')->count(),
            'active_users' => User::where('status', 'active')->count(),
            'total_berita' => Post::where('type', 'berita')->count(),
            'total_pengumuman' => Post::where('type', 'pengumuman')->count(),
            'pending_resources' => Resource::where('status', 'pending')->count(),
            'approved_resources' => Resource::where('status', 'approved')->count(),
        ];

        $recentPendingUsers = User::where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentPendingResources = Resource::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentLogs = ActivityLog::with('user')
            ->latest('created_at')
            ->take(6)
            ->get();

        return view('panel.dashboard', [
            'summary' => $summary,
            'recentPendingUsers' => $recentPendingUsers,
            'recentPendingResources' => $recentPendingResources,
            'recentLogs' => $recentLogs,
        ]);
    }
}
