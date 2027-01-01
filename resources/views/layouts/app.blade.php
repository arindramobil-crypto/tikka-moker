<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-favicon />

    <title>@yield('title', 'Beranda') — MGMP Informatika &amp; KKA SMK Kab. Mojokerto</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi MGMP Informatika & KKA SMK Kabupaten Mojokerto. Wadah kolaborasi, informasi, berita kegiatan, dan bank modul ajar guru SMK.')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">

    {{-- Canonical & Open Graph / WhatsApp Link Preview --}}
    @php
        $resolvedCanonical = trim($__env->yieldContent('canonical')) ?: url()->current();
        $defaultOgImage = !empty($siteSettings['site_logo'])
            ? asset('storage/' . $siteSettings['site_logo'])
            : asset('favicon.svg');
        $resolvedOgImage = trim($__env->yieldContent('og_image')) ?: $defaultOgImage;
        $resolvedOgUrl = trim($__env->yieldContent('og_url')) ?: $resolvedCanonical;
        $resolvedOgTitle = trim($__env->yieldContent('og_title')) ?: ($siteSettings['site_name'] ?? 'MGMP Informatika & KKA SMK Kabupaten Mojokerto');
        $resolvedOgDesc = trim($__env->yieldContent('og_description')) ?: ($siteSettings['site_tagline'] ?? 'Wadah kolaborasi, inovasi, informasi resmi, dan bank modul ajar Guru Informatika & KKA SMK Kabupaten Mojokerto.');
    @endphp
    <link rel="canonical" href="{{ $resolvedCanonical }}">
    <meta property="og:site_name" content="{{ $siteSettings['site_name'] ?? 'MGMP Informatika & KKA SMK Kab. Mojokerto' }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $resolvedOgTitle }}">
    <meta property="og:description" content="{{ $resolvedOgDesc }}">
    <meta property="og:image" content="{{ $resolvedOgImage }}">
    <meta property="og:image:secure_url" content="{{ str_replace('http://', 'https://', $resolvedOgImage) }}">
    <meta property="og:image:alt" content="{{ $resolvedOgTitle }}">
    <meta property="og:url" content="{{ $resolvedOgUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $resolvedOgTitle }}">
    <meta name="twitter:description" content="{{ $resolvedOgDesc }}">
    <meta name="twitter:image" content="{{ $resolvedOgImage }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('head_extra')
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-800 antialiased">
    {{-- Navbar Responsif Profesional (Clean & Grouped dengan Dropdown Alpine.js) --}}
    <header
        x-data="{ mobileOpen: false, infoOpen: false }"
        class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 shadow-[0_2px_16px_rgba(15,23,42,0.04)] backdrop-blur-lg"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-[70px] items-center justify-between gap-4">
                {{-- Brand (shrink-0 agar tidak pernah terpotong/menumpuk) --}}
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 whitespace-nowrap focus:outline-none">
                    @if (!empty($siteSettings['site_logo']))
                        <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-10 w-10 shrink-0 rounded-xl border border-slate-200 bg-white object-contain p-0.5 shadow-sm">
                    @else
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-slate-900 via-blue-900 to-teal-600 shadow-sm">
                            <svg class="h-5 w-5 text-cyan-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="12" rx="2"></rect>
                                <path d="M8 20h8"></path>
                                <path d="M12 16v4"></path>
                                <path d="M9.5 9.5 8 11l1.5 1.5"></path>
                                <path d="m14.5 9.5 1.5 1.5-1.5 1.5"></path>
                                <path d="m12.5 8.5-1 5"></path>
                            </svg>
                        </div>
                    @endif
                    <div class="leading-tight">
                        <span class="block text-sm font-extrabold tracking-tight text-slate-900 sm:text-[15px]">
                            MGMP <span class="text-blue-900">Informatika</span> &amp; <span class="text-teal-700">KKA</span>
                        </span>
                        <span class="block text-[11px] font-medium text-slate-500">
                            SMK Kabupaten Mojokerto
                        </span>
                    </div>
                </a>

                {{-- Menu Desktop (Rapi 5 Item Utama + Dropdown Informasi) --}}
                <nav class="hidden items-center gap-1 rounded-2xl border border-slate-200/70 bg-slate-50/80 p-1 whitespace-nowrap lg:flex" aria-label="Navigasi Utama">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex h-10 items-center rounded-xl px-4 text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-white text-blue-950 shadow-xs ring-1 ring-slate-200/80' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}"
                    >
                        Beranda
                    </a>

                    <a
                        href="{{ route('profil-mgmp') }}"
                        class="inline-flex h-10 items-center rounded-xl px-4 text-sm font-semibold transition {{ request()->routeIs('profil-mgmp') ? 'bg-white text-blue-950 shadow-xs ring-1 ring-slate-200/80' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}"
                    >
                        Profil
                    </a>

                    {{-- Dropdown Informasi (Berita, Pengumuman, Agenda, Galeri) --}}
                    @php
                        $infoActive = request()->routeIs('berita.*', 'pengumuman.*', 'agenda.*', 'galeri.*');
                    @endphp
                    <div class="relative" @mouseenter="infoOpen = true" @mouseleave="infoOpen = false">
                        <button
                            type="button"
                            @click="infoOpen = !infoOpen"
                            @keydown.escape.window="infoOpen = false"
                            :aria-expanded="infoOpen.toString()"
                            class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-xl px-4 text-sm font-semibold transition {{ $infoActive ? 'bg-white text-blue-950 shadow-xs ring-1 ring-slate-200/80' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}"
                        >
                            <span>Informasi</span>
                            <svg class="h-4 w-4 text-slate-400 transition-transform duration-200" :class="infoOpen ? 'rotate-180 text-teal-600' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"></path></svg>
                        </button>

                        <div
                            x-show="infoOpen"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1.5 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                            @click.outside="infoOpen = false"
                            class="absolute left-0 mt-2 w-72 rounded-2xl border border-slate-200/90 bg-white p-2 shadow-xl shadow-slate-900/10"
                        >
                            <a href="{{ route('berita.index') }}" class="flex items-start gap-3 rounded-xl p-2.5 transition {{ request()->routeIs('berita.*') ? 'bg-blue-50/80' : 'hover:bg-slate-50' }}">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-900">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"></path><path d="M18 14h-8"></path></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Berita Kegiatan</p>
                                    <p class="text-xs text-slate-500">Liputan workshop &amp; praktik baik</p>
                                </div>
                            </a>

                            <a href="{{ route('pengumuman.index') }}" class="flex items-start gap-3 rounded-xl p-2.5 transition {{ request()->routeIs('pengumuman.*') ? 'bg-teal-50/80' : 'hover:bg-slate-50' }}">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-teal-50 text-teal-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 11 18-5v12L3 14v-3z"></path><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Pengumuman Resmi</p>
                                    <p class="text-xs text-slate-500">Edaran &amp; jadwal penting MGMP</p>
                                </div>
                            </a>

                            <a href="{{ route('agenda.index') }}" class="flex items-start gap-3 rounded-xl p-2.5 transition {{ request()->routeIs('agenda.*') ? 'bg-amber-50/80' : 'hover:bg-slate-50' }}">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Agenda &amp; Presensi</p>
                                    <p class="text-xs text-slate-500">Daftar hadir &amp; E-Sertifikat</p>
                                </div>
                            </a>

                            <a href="{{ route('galeri.index') }}" class="flex items-start gap-3 rounded-xl p-2.5 transition {{ request()->routeIs('galeri.*') ? 'bg-cyan-50/80' : 'hover:bg-slate-50' }}">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-cyan-50 text-cyan-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Galeri Kegiatan</p>
                                    <p class="text-xs text-slate-500">Album foto &amp; dokumentasi</p>
                                </div>
                            </a>

                            <a href="{{ route('pojok-tools.index') }}" class="flex items-start gap-3 rounded-xl p-2.5 transition {{ request()->routeIs('pojok-tools.*') ? 'bg-violet-50/80' : 'hover:bg-slate-50' }}">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7L12 16.5 5.7 21l2.3-7-6-4.6h7.6z"></path></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Pojok Kuis &amp; Tools AI</p>
                                    <p class="text-xs text-slate-500">Prompt ajar, kuis, &amp; kalkulator lab</p>
                                </div>
                            </a>

                            <a href="{{ route('lab.index') }}" class="flex items-start gap-3 rounded-xl p-2.5 transition {{ request()->routeIs('lab.*') ? 'bg-emerald-50' : 'hover:bg-emerald-50/70' }}">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"></path></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">PicoSim Lab</p>
                                    <p class="text-xs text-slate-500">Simulator Raspberry Pi Pico</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <a
                        href="{{ route('bank-modul.index') }}"
                        class="inline-flex h-10 items-center rounded-xl px-4 text-sm font-semibold transition {{ request()->routeIs('bank-modul.*') ? 'bg-white text-teal-700 shadow-xs ring-1 ring-slate-200/80' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}"
                    >
                        Bank Modul
                    </a>

                    <a
                        href="{{ route('forum.index') }}"
                        class="inline-flex h-10 items-center rounded-xl px-4 text-sm font-semibold transition {{ request()->routeIs('forum.*') ? 'bg-white text-blue-950 shadow-xs ring-1 ring-slate-200/80' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}"
                    >
                        Forum
                    </a>
                </nav>

                {{-- Tombol Auth Desktop + Dark Mode --}}
                <div class="hidden shrink-0 items-center gap-2 whitespace-nowrap lg:flex">
                    <x-theme-toggle />
                    @auth
                        @php
                            $panelRoute = in_array(auth()->user()->role, ['super_admin', 'pengurus', 'pembina'], true)
                                ? route('panel.index')
                                : route('dashboard');
                            $panelLabel = in_array(auth()->user()->role, ['super_admin', 'pengurus', 'pembina'], true)
                                ? 'Panel Pengurus'
                                : 'Dashboard';
                        @endphp
                        <a
                            href="{{ $panelRoute }}"
                            class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-gradient-to-r from-blue-950 via-blue-900 to-teal-700 px-4 text-sm font-semibold text-white shadow-sm transition hover:opacity-95"
                        >
                            {{ $panelLabel }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex h-10 cursor-pointer items-center rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700"
                            >
                                Keluar
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex h-10 items-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-900"
                        >
                            Masuk
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex h-10 items-center rounded-xl bg-gradient-to-r from-blue-950 to-teal-600 px-4 text-sm font-semibold text-white shadow-sm transition hover:opacity-95"
                        >
                            Daftar
                        </a>
                    @endauth
                </div>

                {{-- Dark Mode & Tombol Hamburger Mobile (tap target >= 44px) --}}
                <div class="flex items-center gap-2 lg:hidden">
                    <x-theme-toggle />
                    <button
                        type="button"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen.toString()"
                        aria-label="Toggle menu navigasi"
                        class="inline-flex h-11 w-11 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-slate-200 text-slate-700 transition hover:bg-slate-100 focus:ring-2 focus:ring-teal-500 focus:outline-none"
                    >
                        <svg x-show="!mobileOpen" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" y1="7" x2="20" y2="7"></line>
                            <line x1="4" y1="12" x2="20" y2="12"></line>
                            <line x1="4" y1="17" x2="20" y2="17"></line>
                        </svg>
                        <svg x-show="mobileOpen" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Drawer Menu Mobile --}}
        <div
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @click.outside="mobileOpen = false"
            class="border-t border-slate-200 bg-white lg:hidden"
        >
            <nav class="space-y-1 px-4 pt-3 pb-4" aria-label="Navigasi Mobile">
                <a
                    href="{{ route('home') }}"
                    class="flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('profil-mgmp') }}"
                    class="flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold {{ request()->routeIs('profil-mgmp') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    Profil MGMP
                </a>
                <a
                    href="{{ route('berita.index') }}"
                    class="flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold {{ request()->routeIs('berita.*') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    Berita
                </a>
                <a
                    href="{{ route('pengumuman.index') }}"
                    class="flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold {{ request()->routeIs('pengumuman.*') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    Pengumuman
                </a>
                <a
                    href="{{ route('bank-modul.index') }}"
                    class="flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold {{ request()->routeIs('bank-modul.*') ? 'bg-teal-50 text-teal-800' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    Bank Modul
                </a>
                <a
                    href="{{ route('agenda.index') }}"
                    class="flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold {{ request()->routeIs('agenda.*') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    Agenda
                </a>
                <a
                    href="{{ route('galeri.index') }}"
                    class="flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold {{ request()->routeIs('galeri.*') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    Galeri Kegiatan
                </a>
                <a
                    href="{{ route('forum.index') }}"
                    class="flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold {{ request()->routeIs('forum.*') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    Forum Diskusi
                </a>
                <a
                    href="{{ route('pojok-tools.index') }}"
                    class="flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold {{ request()->routeIs('pojok-tools.*') ? 'bg-teal-50 text-teal-800' : 'text-slate-700 hover:bg-slate-100' }}"
                >
                    Pojok Kuis &amp; Tools AI
                </a>
                <a
                    href="{{ route('lab.index') }}"
                    class="flex min-h-[44px] items-center justify-between rounded-xl bg-emerald-50/70 px-4 text-sm font-semibold text-emerald-800"
                >
                    <span>PicoSim Lab (Simulator Pi Pico)</span>
                </a>

                <div class="mt-3 grid grid-cols-1 gap-2.5 border-t border-slate-100 pt-3 sm:grid-cols-2">
                    @auth
                        <a
                            href="{{ in_array(auth()->user()->role, ['super_admin', 'pengurus'], true) ? route('panel.index') : route('dashboard') }}"
                            class="flex min-h-[44px] items-center justify-center rounded-xl bg-blue-900 px-4 text-sm font-semibold text-white"
                        >
                            {{ in_array(auth()->user()->role, ['super_admin', 'pengurus'], true) ? 'Panel Pengurus' : 'Dashboard' }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-xl border border-slate-300 px-4 text-sm font-semibold text-slate-700"
                            >
                                Keluar
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                        >
                            Masuk
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="flex min-h-[44px] items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-4 text-sm font-semibold text-white shadow-sm"
                        >
                            Daftar Anggota
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="animate-page-in flex-1">
        @yield('content')
    </main>

    {{-- Footer Profesional --}}
    <footer class="mobile-safe-pb mt-16 border-t border-slate-800 bg-slate-950 text-slate-300 lg:pb-0">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div class="md:col-span-1">
                    <div class="flex items-center gap-3">
                        @if (!empty($siteSettings['site_logo']))
                            <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-10 w-10 shrink-0 rounded-xl bg-white object-contain p-0.5 shadow-sm">
                        @else
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-teal-400 to-cyan-500">
                                <svg class="h-5 w-5 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="12" rx="2"></rect>
                                    <path d="M8 20h8"></path>
                                    <path d="M12 16v4"></path>
                                    <path d="M9.5 9.5 8 11l1.5 1.5"></path>
                                    <path d="m14.5 9.5 1.5 1.5-1.5 1.5"></path>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-bold text-white">MGMP Informatika &amp; KKA</p>
                            <p class="text-xs text-cyan-300">SMK Kabupaten Mojokerto</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-slate-400">
                        {{ $siteSettings['site_tagline'] ?? 'Wadah kolaborasi, pengembangan kompetensi, dan berbagi perangkat ajar Guru Informatika serta Koding dan Kecerdasan Artifisial (KKA) SMK se-Kabupaten Mojokerto.' }}
                    </p>
                    @if (!empty($siteSettings['secretariat_address']))
                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            {{ $siteSettings['secretariat_address'] }}
                        </p>
                    @endif
                    @if (!empty($siteSettings['contact_email']))
                        <p class="mt-1.5 text-xs text-slate-400">
                            <a href="mailto:{{ $siteSettings['contact_email'] }}" class="hover:text-cyan-300">{{ $siteSettings['contact_email'] }}</a>
                        </p>
                    @endif
                    @if (!empty($siteSettings['whatsapp_group_url']))
                        <a
                            href="{{ $siteSettings['whatsapp_group_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-4 inline-flex min-h-[40px] items-center gap-2 rounded-xl bg-emerald-600/20 px-3.5 text-xs font-semibold text-emerald-300 ring-1 ring-emerald-500/30 transition hover:bg-emerald-600 hover:text-white"
                        >
                            Gabung Grup WhatsApp Resmi &nearr;
                        </a>
                    @endif
                </div>

                <div>
                    <h3 class="text-sm font-semibold tracking-wider text-white uppercase">Tautan Cepat</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="text-slate-400 transition hover:text-cyan-300">Beranda</a></li>
                        <li><a href="{{ route('profil-mgmp') }}" class="text-slate-400 transition hover:text-cyan-300">Profil MGMP</a></li>
                        <li><a href="{{ route('berita.index') }}" class="text-slate-400 transition hover:text-cyan-300">Berita Kegiatan</a></li>
                        <li><a href="{{ route('pengumuman.index') }}" class="text-slate-400 transition hover:text-cyan-300">Pengumuman Resmi</a></li>
                        <li><a href="{{ route('bank-modul.index') }}" class="text-slate-400 transition hover:text-cyan-300">Bank Modul Ajar</a></li>
                        <li><a href="{{ route('agenda.index') }}" class="text-slate-400 transition hover:text-cyan-300">Agenda Kegiatan</a></li>
                        <li><a href="{{ route('galeri.index') }}" class="text-slate-400 transition hover:text-cyan-300">Galeri Kegiatan</a></li>
                        <li><a href="{{ route('forum.index') }}" class="text-slate-400 transition hover:text-cyan-300">Forum Diskusi</a></li>
                        <li><a href="{{ route('pojok-tools.index') }}" class="text-slate-400 transition hover:text-cyan-300">Pojok Kuis &amp; Tools AI</a></li>
                        <li><a href="{{ route('lab.index') }}" class="text-emerald-400 transition hover:text-emerald-300">PicoSim Lab (Pi Pico)</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold tracking-wider text-white uppercase">Keanggotaan</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('register') }}" class="text-slate-400 transition hover:text-cyan-300">Daftar Guru Baru</a></li>
                        <li><a href="{{ route('login') }}" class="text-slate-400 transition hover:text-cyan-300">Masuk ke Portal</a></li>
                        <li><a href="{{ route('bank-modul.index', ['kategori' => 'kka']) }}" class="text-slate-400 transition hover:text-cyan-300">Modul KKA (Koding &amp; AI)</a></li>
                        <li><a href="{{ route('bank-modul.index', ['kategori' => 'informatika']) }}" class="text-slate-400 transition hover:text-cyan-300">Modul Informatika</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-slate-800/80 pt-6 text-xs text-slate-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} MGMP Informatika &amp; KKA SMK Kabupaten Mojokerto. Hak cipta dilindungi.</p>
                <p>Dibangun ringan dengan Laravel, Blade, Tailwind CSS &amp; Alpine.js.</p>
            </div>
        </div>
    </footer>

    <x-bottom-nav-public />
    <x-pwa-install />
</body>
</html>
