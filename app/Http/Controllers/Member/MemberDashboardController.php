<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicController;
use App\Models\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberDashboardController extends Controller
{
    /**
     * Display the verified member dashboard.
     */
    public function index(): View
    {
        $userId = Auth::id();

        $stats = [
            'total' => Resource::where('user_id', $userId)->count(),
            'approved' => Resource::where('user_id', $userId)->where('status', 'approved')->count(),
            'pending' => Resource::where('user_id', $userId)->where('status', 'pending')->count(),
        ];

        $recentResources = Resource::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('member.dashboard', [
            'stats' => $stats,
            'recentResources' => $recentResources,
            'categories' => PublicController::CATEGORIES,
        ]);
    }
}
