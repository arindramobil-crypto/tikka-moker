<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicController;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Post;
use App\Models\Resource;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class PanelDashboardController extends Controller
{
    /**
     * Display the management panel dashboard overview with interactive analytics.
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
            'total_events' => Event::count(),
        ];

        $recentPendingUsers = User::where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentLogs = ActivityLog::with('user')
            ->latest('created_at')
            ->take(6)
            ->get();

        // 1. Tren 6 bulan terakhir (kompatibel SQLite & MySQL)
        $months = collect(range(5, 0))->map(fn (int $i) => Carbon::now()->startOfMonth()->subMonths($i));
        $rangeStart = $months->first()->copy()->startOfMonth();

        $usersByMonth = User::where('created_at', '>=', $rangeStart)
            ->get(['created_at'])
            ->groupBy(fn (User $u) => $u->created_at->format('Y-m'))
            ->map->count();

        $resourcesByMonth = Resource::where('status', 'approved')
            ->where('created_at', '>=', $rangeStart)
            ->get(['created_at'])
            ->groupBy(fn (Resource $r) => $r->created_at->format('Y-m'))
            ->map->count();

        $trendLabels = $months->map(fn (Carbon $m) => $m->translatedFormat('M Y'))->values()->all();
        $trendUsers = $months->map(fn (Carbon $m) => (int) ($usersByMonth[$m->format('Y-m')] ?? 0))->values()->all();
        $trendResources = $months->map(fn (Carbon $m) => (int) ($resourcesByMonth[$m->format('Y-m')] ?? 0))->values()->all();

        // 2. Distribusi Bank Modul per Kategori
        $catCountsRaw = Resource::where('status', 'approved')
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->all();

        $categoryLabels = [];
        $categoryValues = [];
        foreach (PublicController::CATEGORIES as $key => $meta) {
            $categoryLabels[] = $meta['label'];
            $categoryValues[] = (int) ($catCountsRaw[$key] ?? 0);
        }

        // 3. Top 6 SMK Paling Aktif (jumlah guru aktif)
        $topSchools = User::where('status', 'active')
            ->whereNotNull('school_name')
            ->where('school_name', '!=', '')
            ->selectRaw('school_name, COUNT(*) as total')
            ->groupBy('school_name')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        // 4. Kehadiran 6 Agenda Terbaru
        $recentEvents = Event::withCount('attendances')
            ->orderByDesc('event_date')
            ->take(6)
            ->get()
            ->reverse()
            ->values();

        $chartData = [
            'trend' => [
                'labels' => $trendLabels,
                'users' => $trendUsers,
                'resources' => $trendResources,
            ],
            'categories' => [
                'labels' => $categoryLabels,
                'values' => $categoryValues,
            ],
            'schools' => [
                'labels' => $topSchools->pluck('school_name')->all(),
                'values' => $topSchools->pluck('total')->map(fn ($v) => (int) $v)->all(),
            ],
            'events' => [
                'labels' => $recentEvents->map(fn (Event $e) => \Illuminate\Support\Str::limit($e->title, 22))->all(),
                'values' => $recentEvents->pluck('attendances_count')->map(fn ($v) => (int) $v)->all(),
            ],
        ];

        return view('panel.dashboard', [
            'summary' => $summary,
            'recentPendingUsers' => $recentPendingUsers,
            'recentLogs' => $recentLogs,
            'chartData' => $chartData,
        ]);
    }
}
