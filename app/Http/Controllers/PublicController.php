<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Post;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Category metadata used across public Bank Modul views.
     *
     * @var array<string, array{label: string, short: string, description: string}>
     */
    public const CATEGORIES = [
        'informatika' => [
            'label' => 'Informatika',
            'short' => 'Modul Ajar & LKPD',
            'description' => 'ATP, modul ajar, dan lembar kerja berpikir komputasional, algoritma, serta jaringan.',
        ],
        'kka' => [
            'label' => 'KKA',
            'short' => 'Koding & AI',
            'description' => 'Panduan praktikum koding, Python, dan kecerdasan artifisial terapan untuk siswa SMK.',
        ],
        'kisi_kisi' => [
            'label' => 'Kisi-Kisi',
            'short' => 'Asesmen & Soal',
            'description' => 'Kumpulan kisi-kisi, kartu soal, dan rubrik penilaian STS/SAS berbasis literasi.',
        ],
        'media_lab' => [
            'label' => 'Media Lab',
            'short' => 'SOP & Praktikum',
            'description' => 'Dokumentasi konfigurasi lab komputer, panduan praktikum, dan media pembelajaran interaktif.',
        ],
    ];

    /**
     * Display the public landing page.
     */
    public function home(): View
    {
        $stats = Cache::remember('public.home.stats', now()->addMinutes(10), function () {
            return [
                'active_teachers' => User::where('status', 'active')->count(),
                'total_posts' => Post::where('is_published', true)->count(),
                'total_resources' => Resource::where('status', 'approved')->count(),
            ];
        });

        $categoryCounts = Cache::remember('public.home.category_counts', now()->addMinutes(10), function () {
            return Resource::where('status', 'approved')
                ->selectRaw('category, COUNT(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category')
                ->all();
        });

        $latestAnnouncements = Post::with('user')
            ->where('type', 'pengumuman')
            ->where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        $latestNews = Post::with('user')
            ->where('type', 'berita')
            ->where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        $latestGalleries = Schema::hasTable('galleries')
            ? Gallery::where('is_published', true)
                ->orderByDesc('event_date')
                ->latest()
                ->take(8)
                ->get()
            : collect();

        return view('public.home', [
            'stats' => $stats,
            'categories' => self::CATEGORIES,
            'categoryCounts' => $categoryCounts,
            'latestAnnouncements' => $latestAnnouncements,
            'latestNews' => $latestNews,
            'latestGalleries' => $latestGalleries,
        ]);
    }

    /**
     * Display the paginated list of published news articles.
     */
    public function news(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $posts = Post::with('user')
            ->where('type', 'berita')
            ->where('is_published', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.berita.index', [
            'posts' => $posts,
            'search' => $search,
        ]);
    }

    /**
     * Display a single published news article or announcement by slug.
     */
    public function showNews(string $slug): View
    {
        $post = Post::with('user')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Increment view counter once per session for each post
        $sessionKey = 'viewed_post_' . $post->id;
        if (! session()->has($sessionKey)) {
            try {
                $post->increment('views_count');
                session()->put($sessionKey, true);
            } catch (\Throwable) {
                // Abaikan jika kolom views_count belum dimigrasi di server
            }
        }

        $relatedPosts = Post::with('user')
            ->where('type', $post->type)
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.berita.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    /**
     * Display the paginated list of published announcements.
     */
    public function announcements(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $announcements = Post::with('user')
            ->where('type', 'pengumuman')
            ->where('is_published', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('public.pengumuman.index', [
            'announcements' => $announcements,
            'search' => $search,
        ]);
    }

    /**
     * Display the public Bank Modul catalog with category filter and search.
     */
    public function resources(Request $request): View
    {
        $selectedCategory = (string) $request->query('kategori', '');
        if (! array_key_exists($selectedCategory, self::CATEGORIES)) {
            $selectedCategory = '';
        }

        $search = trim((string) $request->query('q', ''));

        $resources = Resource::with('user')
            ->where('status', 'approved')
            ->when($selectedCategory !== '', fn ($query) => $query->where('category', $selectedCategory))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.bank-modul.index', [
            'resources' => $resources,
            'categories' => self::CATEGORIES,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
        ]);
    }

    /**
     * Display the public MGMP organization profile page.
     */
    public function profile(): View
    {
        $stats = Cache::remember('public.home.stats', now()->addMinutes(10), function () {
            return [
                'active_teachers' => User::where('status', 'active')->count(),
                'total_posts' => Post::where('is_published', true)->count(),
                'total_resources' => Resource::where('status', 'approved')->count(),
            ];
        });

        $members = User::where('status', 'active')
            ->orderByRaw("CASE role WHEN 'pembina' THEN 1 WHEN 'super_admin' THEN 2 WHEN 'pengurus' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->get();

        return view('public.profil-mgmp', [
            'stats' => $stats,
            'members' => $members,
        ]);
    }
}
