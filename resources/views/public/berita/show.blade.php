@extends('layouts.app')

@php
    $plainExcerpt = \Illuminate\Support\Str::limit(trim(strip_tags($post->content)), 155);
    $ogImage = $post->thumbnail
        ? asset('storage/' . $post->thumbnail)
        : (!empty($siteSettings['site_logo']) ? asset('storage/' . $siteSettings['site_logo']) : asset('favicon.svg'));
@endphp

@section('title', $post->title)
@section('meta_description', $plainExcerpt)
@section('og_type', 'article')
@section('og_title', $post->title)
@section('og_description', $plainExcerpt)
@section('og_image', $ogImage)
@section('og_url', route('berita.show', $post->slug))

@section('head_extra')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $plainExcerpt,
            'image' => [$ogImage],
            'datePublished' => $post->created_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $post->user->name ?? 'Pengurus MGMP',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $siteSettings['site_name'] ?? 'MGMP Informatika & KKA SMK Kabupaten Mojokerto',
            ],
            'mainEntityOfPage' => route('berita.show', $post->slug),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')
    <article class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a
                href="{{ $post->type === 'pengumuman' ? route('pengumuman.index') : route('berita.index') }}"
                class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 transition hover:text-teal-700"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>
                Kembali ke {{ $post->type === 'pengumuman' ? 'Pengumuman' : 'Berita' }}
            </a>
        </div>

        <header class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <span class="rounded-md px-2.5 py-1 font-bold uppercase {{ $post->type === 'pengumuman' ? 'bg-teal-50 text-teal-700' : 'bg-blue-50 text-blue-900' }}">
                    {{ $post->type === 'pengumuman' ? 'Pengumuman' : 'Berita' }}
                </span>
                <time datetime="{{ $post->created_at->toDateString() }}" class="font-medium text-slate-500">
                    {{ $post->created_at->translatedFormat('d F Y') }}
                </time>
                <span class="text-slate-300">&bull;</span>
                <span class="font-medium text-slate-600">
                    Oleh {{ $post->user->name ?? 'Pengurus MGMP' }}
                </span>
                <span class="text-slate-300">&bull;</span>
                <span class="inline-flex items-center gap-1 font-medium text-teal-700">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    {{ number_format($post->views_count) }}× dilihat
                </span>
            </div>

            <h1 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl">
                {{ $post->title }}
            </h1>

            @if ($post->thumbnail)
                <div class="mt-6 overflow-hidden rounded-xl bg-slate-100">
                    <img
                        src="{{ asset('storage/' . $post->thumbnail) }}"
                        alt="{{ $post->title }}"
                        loading="lazy"
                        class="max-h-[460px] w-full object-cover"
                    >
                </div>
            @endif

            @php
                $hasHtml = strip_tags($post->content) !== $post->content;
                $safeHtml = $hasHtml
                    ? strip_tags($post->content, '<p><br><b><strong><i><em><u><s><h2><h3><ul><ol><li><blockquote><span><a><hr><div>')
                    : nl2br(e($post->content));
            @endphp
            <div class="post-rich-content mt-8 text-base leading-relaxed text-slate-700 sm:text-[17px]">
                {!! $safeHtml !!}
            </div>

            {{-- Bagikan ke Media Sosial + Salin Link --}}
            @php
                $shareUrl = route('berita.show', $post->slug);
                $shareText = $post->title;
            @endphp
            <div x-data="{ copied: false }" class="mt-10 border-t border-slate-200 pt-6">
                <p class="mb-3 text-sm font-semibold text-slate-700">Bagikan informasi ini kepada rekan guru:</p>
                <div class="flex flex-wrap gap-2.5">
                    <a
                        href="https://wa.me/?text={{ urlencode($shareText . ' — ' . $shareUrl) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[42px] items-center gap-2 rounded-xl bg-emerald-600 px-4 text-xs font-bold text-white transition hover:bg-emerald-700 sm:text-sm"
                    >
                        WhatsApp
                    </a>
                    <a
                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[42px] items-center gap-2 rounded-xl bg-blue-700 px-4 text-xs font-bold text-white transition hover:bg-blue-800 sm:text-sm"
                    >
                        Facebook
                    </a>
                    <a
                        href="https://t.me/share/url?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareText) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[42px] items-center gap-2 rounded-xl bg-sky-500 px-4 text-xs font-bold text-white transition hover:bg-sky-600 sm:text-sm"
                    >
                        Telegram
                    </a>
                    <button
                        type="button"
                        @click="navigator.clipboard?.writeText('{{ $shareUrl }}').then(() => { copied = true; setTimeout(() => copied = false, 2500); })"
                        class="inline-flex min-h-[42px] cursor-pointer items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 text-xs font-bold text-slate-700 transition hover:bg-slate-100 sm:text-sm"
                    >
                        <span x-show="!copied">Salin Link</span>
                        <span x-show="copied" x-cloak class="text-teal-700">✓ Tersalin!</span>
                    </button>
                </div>
            </div>
        </header>

        @if ($relatedPosts->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-lg font-bold text-slate-900">
                    {{ $post->type === 'pengumuman' ? 'Pengumuman Lainnya' : 'Berita Terkait' }}
                </h2>
                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    @foreach ($relatedPosts as $related)
                        <a
                            href="{{ route('berita.show', $related->slug) }}"
                            class="rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-teal-300 hover:shadow-md"
                        >
                            <p class="text-xs text-slate-500">{{ $related->created_at->translatedFormat('d M Y') }}</p>
                            <h3 class="mt-1.5 line-clamp-2 text-sm font-bold leading-snug text-slate-900 hover:text-blue-900">
                                {{ $related->title }}
                            </h3>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
