<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PanelPostController extends Controller
{
    /**
     * List posts filtered by type (berita or pengumuman).
     */
    public function index(Request $request): View
    {
        $type = $this->resolveType($request);

        $posts = Post::with('user')
            ->where('type', $type)
            ->latest()
            ->paginate(10);

        return view('panel.posts.index', [
            'type' => $type,
            'label' => $this->typeLabel($type),
            'routePrefix' => $this->routePrefix($type),
            'posts' => $posts,
        ]);
    }

    /**
     * Show the create form for a post.
     */
    public function create(Request $request): View
    {
        $type = $this->resolveType($request);

        return view('panel.posts.form', [
            'type' => $type,
            'label' => $this->typeLabel($type),
            'routePrefix' => $this->routePrefix($type),
            'post' => null,
        ]);
    }

    /**
     * Store a newly created post.
     */
    public function store(Request $request): RedirectResponse
    {
        $type = $this->resolveType($request);
        $label = $this->typeLabel($type);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul wajib diisi.',
            'content.required' => 'Isi konten wajib diisi.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, JPEG, PNG, atau WebP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store("thumbnails/{$type}", 'public');
        }

        $isPublished = $request->boolean('is_published');

        $post = Post::create([
            'user_id' => Auth::id(),
            'type' => $type,
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'is_published' => $isPublished,
        ]);

        $statusWord = $isPublished ? 'Mempublikasikan' : 'Menyimpan draf';
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "{$statusWord} {$label}: {$post->title}.",
            'created_at' => now(),
        ]);

        Cache::forget('public.home.stats');

        return redirect()
            ->route($this->routePrefix($type) . '.index')
            ->with('success', "{$label} berhasil ditambahkan.");
    }

    /**
     * Show the edit form for a post.
     */
    public function edit(Request $request, Post $post): View
    {
        $type = $this->resolveType($request);
        abort_if($post->type !== $type, 404);

        return view('panel.posts.form', [
            'type' => $type,
            'label' => $this->typeLabel($type),
            'routePrefix' => $this->routePrefix($type),
            'post' => $post,
        ]);
    }

    /**
     * Update an existing post.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $type = $this->resolveType($request);
        abort_if($post->type !== $type, 404);
        $label = $this->typeLabel($type);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul wajib diisi.',
            'content.required' => 'Isi konten wajib diisi.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, JPEG, PNG, atau WebP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);

        $thumbnailPath = $post->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store("thumbnails/{$type}", 'public');
        }

        $slug = $post->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $post->id)
            : $post->slug;

        $post->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'is_published' => $request->boolean('is_published'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Memperbarui {$label}: {$post->title}.",
            'created_at' => now(),
        ]);

        Cache::forget('public.home.stats');

        return redirect()
            ->route($this->routePrefix($type) . '.index')
            ->with('success', "{$label} berhasil diperbarui.");
    }

    /**
     * Delete a post and its thumbnail if present.
     */
    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $type = $this->resolveType($request);
        abort_if($post->type !== $type, 404);
        $label = $this->typeLabel($type);

        $title = $post->title;
        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        $post->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Menghapus {$label}: {$title}.",
            'created_at' => now(),
        ]);

        Cache::forget('public.home.stats');

        return redirect()
            ->route($this->routePrefix($type) . '.index')
            ->with('success', "{$label} berhasil dihapus.");
    }

    protected function resolveType(Request $request): string
    {
        return $request->routeIs('panel.pengumuman.*') ? 'pengumuman' : 'berita';
    }

    protected function typeLabel(string $type): string
    {
        return $type === 'pengumuman' ? 'Pengumuman' : 'Berita';
    }

    protected function routePrefix(string $type): string
    {
        return $type === 'pengumuman' ? 'panel.pengumuman' : 'panel.berita';
    }

    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'postingan';
        $slug = $base;
        $counter = 2;

        while (
            Post::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
