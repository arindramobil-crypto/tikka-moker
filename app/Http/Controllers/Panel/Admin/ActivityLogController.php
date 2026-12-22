<?php

namespace App\Http\Controllers\Panel\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Display paginated activity logs with optional search filter.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $logs = ActivityLog::with('user')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('action', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            })
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('panel.admin.log-aktivitas', [
            'logs' => $logs,
            'search' => $search,
        ]);
    }
}
