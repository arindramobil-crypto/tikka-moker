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
     * Show the form for pengurus/super_admin to upload a new module directly.
     */
    public function create(): View
    {
        return view('panel.moderasi-modul.form', [
            'resource' => null,
            'categories' => PublicController::CATEGORIES,
        ]);
    }

    /**
     * Store a newly uploaded module from the management panel.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:informatika,kka,kisi_kisi,media_lab'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1500'],
            'gdrive_url' => ['required', 'url', 'max:500', 'regex:/^https?:\/\//i'],
            'auto_approve' => ['nullable', 'boolean'],
        ], [
            'category.required' => 'Kategori modul wajib dipilih.',
            'title.required' => 'Judul modul wajib diisi.',
            'gdrive_url.required' => 'Tautan Google Drive wajib diisi.',
            'gdrive_url.url' => 'Format tautan Google Drive tidak valid (gunakan https://...).',
        ]);

        $status = $request->boolean('auto_approve') ? 'approved' : 'pending';

        $resource = Resource::create([
            'user_id' => Auth::id(),
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'gdrive_url' => $validated['gdrive_url'],
            'status' => $status,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Mengunggah modul baru ({$status}): {$resource->title}.",
            'created_at' => now(),
        ]);

        Cache::forget('public.home.stats');
        Cache::forget('public.home.category_counts');

        return redirect()
            ->route('panel.moderasi-modul.index', ['status' => $status])
            ->with('success', $status === 'approved'
                ? "Modul \"{$resource->title}\" berhasil diunggah dan langsung tampil di Bank Modul."
                : "Modul \"{$resource->title}\" berhasil diunggah dengan status Pending.");
    }

    /**
     * Show the edit form for an existing module.
     */
    public function edit(Resource $resource): View
    {
        return view('panel.moderasi-modul.form', [
            'resource' => $resource,
            'categories' => PublicController::CATEGORIES,
        ]);
    }

    /**
     * Update an existing module from the management panel.
     */
    public function updateDetails(Request $request, Resource $resource): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:informatika,kka,kisi_kisi,media_lab'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1500'],
            'gdrive_url' => ['required', 'url', 'max:500', 'regex:/^https?:\/\//i'],
            'auto_approve' => ['nullable', 'boolean'],
        ], [
            'category.required' => 'Kategori modul wajib dipilih.',
            'title.required' => 'Judul modul wajib diisi.',
            'gdrive_url.required' => 'Tautan Google Drive wajib diisi.',
            'gdrive_url.url' => 'Format tautan Google Drive tidak valid (gunakan https://...).',
        ]);

        $status = $request->boolean('auto_approve') ? 'approved' : 'pending';

        $resource->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'gdrive_url' => $validated['gdrive_url'],
            'status' => $status,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Memperbarui modul: {$resource->title}.",
            'created_at' => now(),
        ]);

        Cache::forget('public.home.stats');
        Cache::forget('public.home.category_counts');

        return redirect()
            ->route('panel.moderasi-modul.index', ['status' => $status])
            ->with('success', "Modul \"{$resource->title}\" berhasil diperbarui.");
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
