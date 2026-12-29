<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\ForumTopic;
use App\Models\Post;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    /**
     * Generate a dynamic XML sitemap for Google & search engines.
     */
    public function index(): Response
    {
        $urls = [];

        $staticPages = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('profil-mgmp'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('berita.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('pengumuman.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('bank-modul.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('agenda.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('galeri.index'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('forum.index'), 'priority' => '0.8', 'changefreq' => 'daily'],
        ];

        foreach ($staticPages as $page) {
            $urls[] = [
                'loc' => $page['loc'],
                'lastmod' => now()->toAtomString(),
                'changefreq' => $page['changefreq'],
                'priority' => $page['priority'],
            ];
        }

        if (Schema::hasTable('posts')) {
            Post::where('is_published', true)
                ->latest('updated_at')
                ->get(['slug', 'updated_at'])
                ->each(function (Post $post) use (&$urls): void {
                    $urls[] = [
                        'loc' => route('berita.show', $post->slug),
                        'lastmod' => $post->updated_at?->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                });
        }

        if (Schema::hasTable('events')) {
            Event::where('is_published', true)
                ->latest('updated_at')
                ->get(['slug', 'updated_at'])
                ->each(function (Event $event) use (&$urls): void {
                    $urls[] = [
                        'loc' => route('agenda.show', $event->slug),
                        'lastmod' => $event->updated_at?->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ];
                });
        }

        if (Schema::hasTable('forum_topics')) {
            ForumTopic::latest('updated_at')
                ->get(['slug', 'updated_at'])
                ->each(function (ForumTopic $topic) use (&$urls): void {
                    $urls[] = [
                        'loc' => route('forum.show', $topic->slug),
                        'lastmod' => $topic->updated_at?->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'daily',
                        'priority' => '0.6',
                    ];
                });
        }

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
