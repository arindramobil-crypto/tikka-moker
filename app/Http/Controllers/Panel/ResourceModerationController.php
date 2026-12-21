<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicController;
use App\Models\ActivityLog;
use App\Models\Resource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ResourceModerationController extends Controller
{
    /**
     * List submitted modules with optional status filter.
     */
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'pending');
        if (! in_array($statusFilter, ['pending', 'approved', 'all'], true)) {
            $statusFilter = 'pending';
        }

        $resources = Resource::with('user')
            ->when($statusFilter !== 'all', fn ($q) => $q->where('status', $statusFilter))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'pending' => Resource::where('status', 'pending')->count(),
            'approved' => Resource::where('status', 'approved')->count(),
            'all' => Resource::count(),
        ];

        return view('panel.moderasi-modul.index', [
            'resources' => $resources,
            'statusFilter' => $statusFilter,
            'counts' => $counts,
            'categories' => PublicController::CATEGORIES,
        ]);
    }

    /**
     * Approve a submitted module.
     */
    public function update(Resource $resource): RedirectResponse
    {
        if ($resource->status === 'approved') {
            return back()->with('error', 'Modul ini sudah disetujui sebelumnya.');
        }

        $resource->update(['status' => 'approved']);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Menyetujui modul: {$resource->title}.",
            'created_at' => now(),
        ]);

        Cache::forget('public.home.stats');
        Cache::forget('public.home.category_counts');

        return back()->with('success', "Modul \"{$resource->title}\" berhasil disetujui dan tampil di Bank Modul.");
    }

    /**
     * Delete a submitted module.
     */
    public function destroy(Resource $resource): RedirectResponse
    {
        $title = $resource->title;
        $resource->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Menghapus modul: {$title}.",
            'created_at' => now(),
        ]);

        Cache::forget('public.home.stats');
        Cache::forget('public.home.category_counts');

        return back()->with('success', "Modul \"{$title}\" berhasil dihapus.");
    }
}
