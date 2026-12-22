<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PanelGalleryController extends Controller
{
    public function index(): View
    {
        $items = Gallery::with('user')
            ->latest()
            ->paginate(12);

        return view('panel.galeri.index', [
            'items' => $items,
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('panel.galeri.form', [
            'item' => null,
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:workshop,rapat,pelatihan,lainnya'],
            'description' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['nullable', 'date'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul dokumentasi wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'image.required' => 'Foto dokumentasi wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $path = $request->file('image')->store('galleries', 'public');

        $item = Gallery::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'image_path' => $path,
            'is_published' => $request->boolean('is_published'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Mengunggah foto galeri: {$item->title}.",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('panel.galeri.index')
            ->with('success', 'Foto dokumentasi berhasil ditambahkan ke galeri.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('panel.galeri.form', [
            'item' => $gallery,
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:workshop,rapat,pelatihan,lainnya'],
            'description' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul dokumentasi wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $path = $gallery->image_path;
        if ($request->hasFile('image')) {
            if ($gallery->image_path) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            $path = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'image_path' => $path,
            'is_published' => $request->boolean('is_published'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Memperbarui foto galeri: {$gallery->title}.",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('panel.galeri.index')
            ->with('success', 'Foto dokumentasi berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $title = $gallery->title;
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Menghapus foto galeri: {$title}.",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('panel.galeri.index')
            ->with('success', "Foto \"{$title}\" berhasil dihapus.");
    }
}
