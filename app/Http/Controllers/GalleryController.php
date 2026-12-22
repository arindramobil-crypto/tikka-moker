<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Public gallery page with category filter and Alpine.js lightbox.
     */
    public function index(Request $request): View
    {
        $selectedCategory = (string) $request->query('kategori', '');
        if (! array_key_exists($selectedCategory, Gallery::CATEGORIES)) {
            $selectedCategory = '';
        }

        $items = Gallery::with('user')
            ->where('is_published', true)
            ->when($selectedCategory !== '', fn ($q) => $q->where('category', $selectedCategory))
            ->orderByDesc('event_date')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.galeri.index', [
            'items' => $items,
            'categories' => Gallery::CATEGORIES,
            'selectedCategory' => $selectedCategory,
        ]);
    }
}
