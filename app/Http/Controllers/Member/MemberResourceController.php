<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicController;
use App\Models\ActivityLog;
use App\Models\Resource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class MemberResourceController extends Controller
{
    /**
     * Display a list of the authenticated member's own modules.
     */
    public function index(): View
    {
        $resources = Resource::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('member.modul.index', [
            'resources' => $resources,
            'categories' => PublicController::CATEGORIES,
        ]);
    }

    /**
     * Show the form for submitting a new module.
     */
    public function create(): View
    {
        return view('member.modul.form', [
            'resource' => null,
            'categories' => PublicController::CATEGORIES,
        ]);
    }

    /**
     * Store a newly submitted module with default status pending.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:informatika,kka,kisi_kisi,media_lab'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1500'],
            'gdrive_url' => ['required', 'url', 'max:500', 'regex:/^https?:\/\//i'],
        ], [
            'category.required' => 'Kategori modul wajib dipilih.',
            'title.required' => 'Judul modul wajib diisi.',
            'gdrive_url.required' => 'Tautan Google Drive wajib diisi.',
            'gdrive_url.url' => 'Format tautan Google Drive tidak valid (gunakan https://...).',
        ]);

        $resource = Resource::create([
            'user_id' => Auth::id(),
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'gdrive_url' => $validated['gdrive_url'],
            'status' => 'pending',
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Mengajukan modul baru: {$resource->title}.",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('modul-saya.index')
            ->with('success', 'Modul berhasil diajukan dan sedang menunggu moderasi pengurus.');
    }

    /**
     * Show the form for editing the member's own module.
     */
    public function edit(Resource $resource): View
    {
        abort_if($resource->user_id !== Auth::id(), 403, 'Anda hanya dapat mengedit modul milik Anda sendiri.');

        return view('member.modul.form', [
            'resource' => $resource,
            'categories' => PublicController::CATEGORIES,
        ]);
    }

    /**
     * Update the member's own module and set status back to pending for re-moderation.
     */
    public function update(Request $request, Resource $resource): RedirectResponse
    {
        abort_if($resource->user_id !== Auth::id(), 403, 'Anda hanya dapat mengubah modul milik Anda sendiri.');

        $validated = $request->validate([
            'category' => ['required', 'in:informatika,kka,kisi_kisi,media_lab'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1500'],
            'gdrive_url' => ['required', 'url', 'max:500', 'regex:/^https?:\/\//i'],
        ], [
            'category.required' => 'Kategori modul wajib dipilih.',
            'title.required' => 'Judul modul wajib diisi.',
            'gdrive_url.required' => 'Tautan Google Drive wajib diisi.',
            'gdrive_url.url' => 'Format tautan Google Drive tidak valid (gunakan https://...).',
        ]);

        $resource->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'gdrive_url' => $validated['gdrive_url'],
            'status' => 'pending',
        ]);

        Cache::forget('public.home.stats');
        Cache::forget('public.home.category_counts');

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Memperbarui modul: {$resource->title} (kembali menunggu moderasi).",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('modul-saya.index')
            ->with('success', 'Modul berhasil diperbarui dan menunggu moderasi ulang oleh pengurus.');
    }

    /**
     * Delete the member's own module.
     */
    public function destroy(Resource $resource): RedirectResponse
    {
        abort_if($resource->user_id !== Auth::id(), 403, 'Anda hanya dapat menghapus modul milik Anda sendiri.');

        $title = $resource->title;
        $resource->delete();

        Cache::forget('public.home.stats');
        Cache::forget('public.home.category_counts');

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Menghapus modul milik sendiri: {$title}.",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('modul-saya.index')
            ->with('success', "Modul \"{$title}\" berhasil dihapus.");
    }
}
