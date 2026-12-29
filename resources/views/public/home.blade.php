@extends('layouts.app')

@section('title', 'Beranda')
@section('og_title', 'MGMP Informatika & KKA SMK Kabupaten Mojokerto')
@section('og_description', 'Portal resmi kolaborasi, berita kegiatan, pengumuman, dan Bank Modul Ajar Guru Informatika & KKA SMK se-Kabupaten Mojokerto.')

@section('content')
    {{-- Hero Section --}}
    <section class="hero-animated-bg relative overflow-hidden text-white">
        @if (!empty($siteSettings['hero_banner']))
            <img
                src="{{ asset('storage/' . $siteSettings['hero_banner']) }}"
                alt="Banner MGMP"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-25"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-slate-950/90 via-blue-950/80 to-slate-900/70"></div>
        @endif
        <div class="animate-float-slow pointer-events-none absolute -top-24 right-0 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl"></div>
        <div class="animate-float-slow-alt pointer-events-none absolute bottom-0 -left-24 h-72 w-72 rounded-full bg-teal-400/25 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-22 lg:px-8 lg:py-26">
            <div class="max-w-3xl">
                <span class="animate-hero-1 inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-400/10 px-3.5 py-1 text-xs font-semibold tracking-wide text-cyan-300">
                    <span class="h-2 w-2 animate-ping rounded-full bg-teal-300"></span>
                    Portal Resmi SMK Kabupaten Mojokerto
                </span>

                <h1 class="animate-hero-2 mt-5 text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl">
                    Kolaborasi Guru <span class="text-cyan-300">Informatika &amp; KKA</span> untuk Pembelajaran Masa Depan
                </h1>

                <p class="animate-hero-3 mt-5 max-w-2xl text-base leading-relaxed text-blue-100/85 sm:text-lg">
                    Wadah resmi berbagi perangkat ajar, modul koding &amp; kecerdasan artifisial (KKA), kisi-kisi asesmen, serta informasi kegiatan bagi seluruh guru Informatika SMK di Kabupaten Mojokerto.
                </p>

                <div class="animate-hero-4 mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a
                        href="{{ route('bank-modul.index') }}"
                        class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-400 to-cyan-500 px-6 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:from-teal-300 hover:to-cyan-400"
                    >
                        Jelajahi Bank Modul
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-6 text-sm font-semibold text-white backdrop-blur transition hover:border-cyan-300/60 hover:bg-white/15"
                    >
                        Gabung Anggota
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Counter Statistik Singkat (di-cache 10 menit) --}}
    <section class="relative z-10 mx-auto -mt-8 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-md shadow-slate-900/5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-900">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ number_format($stats['active_teachers']) }}</p>
                    <p class="text-xs font-medium text-slate-500 sm:text-sm">Guru Aktif</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-md shadow-slate-900/5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"></path>
                        <path d="M18 14h-8"></path>
                        <path d="M15 18h-5"></path>
                        <path d="M10 6h8v4h-8V6Z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ number_format($stats['total_posts']) }}</p>
                    <p class="text-xs font-medium text-slate-500 sm:text-sm">Berita &amp; Pengumuman</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-md shadow-slate-900/5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ number_format($stats['total_resources']) }}</p>
                    <p class="text-xs font-medium text-slate-500 sm:text-sm">Total Modul Ajar</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Highlight Bank Modul --}}
    <section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Bank Modul Terkurasi</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Kategori Perangkat Ajar
                </h2>
            </div>
            <a href="{{ route('bank-modul.index') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 transition hover:text-teal-700">
                Lihat Semua Modul
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $key => $cat)
                <a
                    href="{{ route('bank-modul.index', ['kategori' => $key]) }}"
                    class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-lg hover:shadow-slate-900/5"
                >
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-blue-900 to-teal-600 text-white shadow-sm">
                                @if ($key === 'informatika')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"></rect><path d="M8 21h8"></path><path d="M12 17v4"></path></svg>
                                @elseif ($key === 'kka')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                                @elseif ($key === 'kisi_kisi')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                                @else
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><path d="M12 18v-6"></path><path d="m9 15 3-3 3 3"></path></svg>
                                @endif
                            </span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700 group-hover:bg-teal-50 group-hover:text-teal-700">
                                {{ $categoryCounts[$key] ?? 0 }} modul
                            </span>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900 group-hover:text-blue-900">
                            {{ $cat['label'] }}
                        </h3>
                        <p class="mt-1 text-xs font-semibold text-teal-700">{{ $cat['short'] }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            {{ $cat['description'] }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Banner Integrasi PicoSim Lab (lab.tikka-moker.org) --}}
    <section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-950 via-blue-950 to-emerald-900 p-6 text-white shadow-xl sm:p-8">
            <div class="pointer-events-none absolute -top-16 -right-12 h-56 w-56 rounded-full bg-emerald-400/20 blur-3xl"></div>
            <div class="relative flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="flex items-start gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 text-slate-950 shadow-lg">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"></path></svg>
                    </div>
                    <div>
                        <span class="inline-flex rounded-full bg-emerald-400/20 px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-emerald-300 uppercase ring-1 ring-emerald-300/30">
                            Lab Virtual Gratis &bull; lab.tikka-moker.org
                        </span>
                        <h2 class="mt-2 text-xl font-extrabold sm:text-2xl">
                            PicoSim Lab — Simulator Raspberry Pi Pico
                        </h2>
                        <p class="mt-1 max-w-xl text-sm text-blue-100/85">
                            Praktik mikrokontroler, LED, sensor, dan pemrograman langsung dari browser HP atau komputer lab tanpa perlu perangkat keras!
                        </p>
                    </div>
                </div>

                <div class="flex w-full flex-col gap-2.5 sm:w-auto sm:flex-row">
                    <a
                        href="https://lab.tikka-moker.org"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-400 to-teal-400 px-6 text-sm font-extrabold text-slate-950 shadow-md transition hover:from-emerald-300 hover:to-teal-300"
                    >
                        Buka PicoSim Lab &nearr;
                    </a>
                    <a
                        href="{{ route('pojok-tools.index') }}"
                        class="inline-flex min-h-[46px] items-center justify-center rounded-xl border border-white/25 bg-white/10 px-5 text-sm font-semibold text-white transition hover:bg-white/20"
                    >
                        Kuis &amp; Tools AI
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Pengumuman Terbaru & Berita Terkini --}}
    <section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-3">
            {{-- Kolom Berita Terkini (2/3) --}}
            <div class="lg:col-span-2">
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Publikasi Kegiatan</p>
                        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Berita Terkini</h2>
                    </div>
                    <a href="{{ route('berita.index') }}" class="inline-flex min-h-[44px] items-center gap-1 text-sm font-semibold text-blue-900 hover:text-teal-700">
                        Semua Berita
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                    </a>
                </div>

                @if ($latestNews->isEmpty())
                    <div class="mt-6">
                        <x-empty-state
                            title="Belum Ada Berita"
                            description="Berita kegiatan terbaru dari MGMP Informatika & KKA SMK Kabupaten Mojokerto akan segera hadir di sini."
                        />
                    </div>
                @else
                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @foreach ($latestNews as $news)
                            <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-slate-900/5">
                                <a href="{{ route('berita.show', $news->slug) }}" class="relative block aspect-[16/9] overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-teal-700">
                                    @if ($news->thumbnail)
                                        <img
                                            src="{{ asset('storage/' . $news->thumbnail) }}"
                                            alt="{{ $news->title }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                        >
                                    @else
                                        <div class="flex h-full w-full items-center justify-center p-6 text-center">
                                            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-cyan-200 backdrop-blur">
                                                Berita MGMP
                                            </span>
                                        </div>
                                    @endif
                                </a>
                                <div class="flex flex-1 flex-col p-5">
                                    <div class="flex items-center gap-2 text-xs text-slate-500">
                                        <time datetime="{{ $news->created_at->toDateString() }}">
                                            {{ $news->created_at->translatedFormat('d M Y') }}
                                        </time>
                                        <span>&bull;</span>
                                        <span class="truncate">{{ $news->user->name ?? 'Pengurus MGMP' }}</span>
                                    </div>
                                    <h3 class="mt-2 line-clamp-2 text-base font-bold leading-snug text-slate-900 group-hover:text-blue-900">
                                        <a href="{{ route('berita.show', $news->slug) }}">
                                            {{ $news->title }}
                                        </a>
                                    </h3>
                                    <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-slate-600">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($news->content), 120) }}
                                    </p>
                                    <a href="{{ route('berita.show', $news->slug) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-teal-700 hover:text-teal-800">
                                        Baca selengkapnya &rarr;
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Kolom Pengumuman Terbaru (1/3) --}}
            <div>
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end lg:flex-row">
                    <div>
                        <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Informasi Resmi</p>
                        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Pengumuman</h2>
                    </div>
                    <a href="{{ route('pengumuman.index') }}" class="inline-flex min-h-[44px] items-center gap-1 text-sm font-semibold text-blue-900 hover:text-teal-700">
                        Semua
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                    </a>
                </div>

                @if ($latestAnnouncements->isEmpty())
                    <div class="mt-6">
                        <x-empty-state
                            title="Belum Ada Pengumuman"
                            description="Belum ada pengumuman resmi yang dipublikasikan saat ini."
                        />
                    </div>
                @else
                    <div class="mt-6 space-y-3.5">
                        @foreach ($latestAnnouncements as $announcement)
                            <article class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-teal-300 hover:shadow-md hover:shadow-slate-900/5">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-md bg-teal-50 px-2 py-0.5 text-[11px] font-bold text-teal-700 uppercase">
                                        Pengumuman
                                    </span>
                                    <time datetime="{{ $announcement->created_at->toDateString() }}" class="text-xs text-slate-500">
                                        {{ $announcement->created_at->translatedFormat('d M Y') }}
                                    </time>
                                </div>
                                <h3 class="mt-2.5 text-sm font-bold leading-snug text-slate-900 hover:text-blue-900">
                                    <a href="{{ route('berita.show', $announcement->slug) }}">
                                        {{ $announcement->title }}
                                    </a>
                                </h3>
                                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-600">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 100) }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Slider Galeri Kegiatan --}}
    <section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Dokumentasi Kegiatan</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Galeri Kegiatan
                </h2>
            </div>
            <a href="{{ route('galeri.index') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 transition hover:text-teal-700">
                Lihat Semua Galeri
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
            </a>
        </div>

        @if ($latestGalleries->isEmpty())
            <div class="mt-6">
                <x-empty-state
                    title="Belum Ada Foto di Galeri"
                    description="Dokumentasi kegiatan workshop, rapat koordinasi, dan pelatihan MGMP akan tampil di slider ini setelah diunggah pengurus."
                />
            </div>
        @else
            @php
                $slides = $latestGalleries->map(fn ($g) => [
                    'src' => asset('storage/' . $g->image_path),
                    'title' => $g->title,
                    'category' => \App\Models\Gallery::CATEGORIES[$g->category] ?? ucfirst($g->category),
                    'date' => $g->event_date?->translatedFormat('d F Y') ?? $g->created_at?->translatedFormat('d F Y'),
                    'description' => \Illuminate\Support\Str::limit($g->description ?? '', 130),
                ])->values()->all();
            @endphp

            <div
                x-data="{
                    slides: @js($slides),
                    active: 0,
                    paused: false,
                    timer: null,
                    init() {
                        if (this.slides.length > 1) {
                            this.timer = setInterval(() => {
                                if (!this.paused) this.next();
                            }, 4500);
                        }
                    },
                    next() { this.active = (this.active + 1) % this.slides.length; },
                    prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length; },
                    go(i) { this.active = i; },
                }"
                @mouseenter="paused = true"
                @mouseleave="paused = false"
                class="mt-6"
            >
                <div class="relative aspect-[16/10] w-full overflow-hidden rounded-3xl border border-slate-200 bg-slate-950 shadow-xl shadow-slate-900/10 sm:aspect-[16/7]">
                    <template x-for="(slide, index) in slides" :key="index">
                        <div
                            x-show="active === index"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 scale-[1.02]"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="absolute inset-0"
                        >
                            <img
                                :src="slide.src"
                                :alt="slide.title"
                                loading="lazy"
                                class="h-full w-full object-cover"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/25 to-transparent"></div>

                            <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-8">
                                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                    <span class="rounded-full bg-teal-400/90 px-3 py-0.5 text-slate-950 uppercase" x-text="slide.category"></span>
                                    <span class="text-cyan-100/90" x-text="slide.date"></span>
                                </div>
                                <h3 class="mt-2 line-clamp-2 text-lg font-extrabold leading-snug text-white sm:text-2xl" x-text="slide.title"></h3>
                                <p x-show="slide.description" class="mt-1 hidden max-w-2xl text-sm text-slate-200/90 sm:line-clamp-2 sm:block" x-text="slide.description"></p>
                            </div>
                        </div>
                    </template>

                    {{-- Counter Badge --}}
                    <div x-show="slides.length > 1" class="absolute top-4 right-4 z-10 rounded-full bg-slate-950/60 px-3 py-1 text-xs font-bold text-white backdrop-blur">
                        <span x-text="active + 1"></span> / <span x-text="slides.length"></span>
                    </div>

                    {{-- Tombol Prev / Next --}}
                    <button
                        type="button"
                        x-show="slides.length > 1"
                        @click="prev()"
                        aria-label="Foto sebelumnya"
                        class="absolute top-1/2 left-3 z-10 flex h-11 w-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-white/20 text-white backdrop-blur-md transition hover:bg-white/35 active:scale-95 sm:left-5"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"></path></svg>
                    </button>
                    <button
                        type="button"
                        x-show="slides.length > 1"
                        @click="next()"
                        aria-label="Foto berikutnya"
                        class="absolute top-1/2 right-3 z-10 flex h-11 w-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-white/20 text-white backdrop-blur-md transition hover:bg-white/35 active:scale-95 sm:right-5"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"></path></svg>
                    </button>
                </div>

                {{-- Dots & Strip Thumbnail (Desktop/Tablet) --}}
                <div x-show="slides.length > 1" class="mt-4 flex flex-col items-center gap-3">
                    <div class="flex items-center gap-2">
                        <template x-for="(slide, index) in slides" :key="'dot-' + index">
                            <button
                                type="button"
                                @click="go(index)"
                                :aria-label="'Slide ' + (index + 1)"
                                :class="active === index ? 'w-7 bg-teal-600' : 'w-2.5 bg-slate-300 hover:bg-slate-400'"
                                class="h-2.5 cursor-pointer rounded-full transition-all duration-300"
                            ></button>
                        </template>
                    </div>

                    <div class="hidden w-full justify-center gap-2.5 overflow-x-auto pb-1 sm:flex">
                        <template x-for="(slide, index) in slides" :key="'thumb-' + index">
                            <button
                                type="button"
                                @click="go(index)"
                                :class="active === index ? 'ring-2 ring-teal-500 opacity-100 scale-[1.03]' : 'opacity-60 hover:opacity-90'"
                                class="h-14 w-22 shrink-0 cursor-pointer overflow-hidden rounded-xl transition"
                            >
                                <img :src="slide.src" :alt="slide.title" class="h-full w-full object-cover">
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection
