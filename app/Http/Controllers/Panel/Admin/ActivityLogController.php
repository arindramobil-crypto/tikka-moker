<?php

namespace App\Http\Controllers\Panel\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Display paginated activity logs.
     */
    public function index(): View
    {
        $logs = ActivityLog::with('user')
            ->latest('created_at')
            ->paginate(20);

        return view('panel.admin.log-aktivitas', [
            'logs' => $logs,
        ]);
    }
}
