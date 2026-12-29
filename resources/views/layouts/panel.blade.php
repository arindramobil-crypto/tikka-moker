<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-favicon />
    <title>@yield('title', 'Panel Pengurus') — MGMP Informatika &amp; KKA</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased">
    {{-- Toast Notifikasi Otomatis Hilang 4 Detik --}}
    @if (session('success') || session('error'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 4000)"
            x-show="show"
            x-cloak
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 translate-y-2 sm:translate-x-4 sm:translate-y-0"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            role="status"
            class="fixed top-4 right-4 z-50 flex w-[calc(100%-2rem)] max-w-sm items-start gap-3 rounded-2xl border p-4 shadow-xl {{ session('success') ? 'border-teal-200 bg-white text-slate-800' : 'border-rose-200 bg-white text-slate-800' }}"
        >
            @if (session('success'))
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <div class="flex-1 text-sm">
                    <p class="font-bold text-slate-900">Berhasil</p>
                    <p class="mt-0.5 text-slate-600">{{ session('success') }}</p>
                </div>
            @else
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                </div>
                <div class="flex-1 text-sm">
                    <p class="font-bold text-slate-900">Terjadi Kesalahan</p>
                    <p class="mt-0.5 text-slate-600">{{ session('error') }}</p>
                </div>
            @endif
            <button
                type="button"
                @click="show = false"
                aria-label="Tutup notifikasi"
                class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
    @endif

    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen">
        {{-- Backdrop Mobile --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-xs lg:hidden"
        ></div>

        {{-- Sidebar Drawer --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col bg-slate-950 text-slate-200 transition-transform duration-200 ease-out lg:static lg:translate-x-0"
        >
            {{-- Brand --}}
            <div class="flex h-16 items-center justify-between border-b border-slate-800 px-5">
                <a href="{{ route('panel.index') }}" class="flex items-center gap-3">
                    @if (!empty($siteSettings['site_logo']))
                        <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-9 w-9 shrink-0 rounded-xl bg-white object-contain p-0.5 shadow-sm">
                    @else
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-teal-400 to-cyan-500">
                            <svg class="h-5 w-5 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="12" rx="2"></rect>
                                <path d="M8 20h8"></path>
                                <path d="M12 16v4"></path>
                            </svg>
                        </div>
                    @endif
                    <div class="leading-tight">
                        <span class="block text-sm font-extrabold text-white">Panel Pengurus</span>
                        <span class="block text-[11px] font-medium text-cyan-300">MGMP Informatika &amp; KKA</span>
                    </div>
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    aria-label="Tutup menu"
                    class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>

            {{-- Navigasi --}}
            <nav class="flex-1 overflow-y-auto px-4 py-5" aria-label="Menu Panel">
                <p class="mb-2 px-3 text-[11px] font-bold tracking-widest text-slate-400 uppercase">
                    Menu Pengurus
                </p>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('panel.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.index') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect></svg>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('panel.anggota.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.anggota.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            Data Anggota
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('panel.verifikasi-user.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.verifikasi-user.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
                            Verifikasi User
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('panel.berita.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.berita.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"></path><path d="M18 14h-8"></path><path d="M15 18h-5"></path></svg>
                            Berita
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('panel.pengumuman.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.pengumuman.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 11 18-5v12L3 14v-3z"></path><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path></svg>
                            Pengumuman
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('panel.moderasi-modul.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.moderasi-modul.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path></svg>
                            Moderasi Modul
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('panel.agenda.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.agenda.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            Agenda &amp; Presensi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('panel.galeri.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.galeri.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                            Galeri Kegiatan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('forum.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('forum.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                            Forum Diskusi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profil.edit') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('profil.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            Profil Saya
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kartu-anggota.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('kartu-anggota.*') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                            Kartu Anggota
                        </a>
                    </li>
                </ul>

                {{-- Menu Khusus Super Admin --}}
                @if (auth()->user()->role === 'super_admin')
                    <p class="mt-7 mb-2 px-3 text-[11px] font-bold tracking-widest text-cyan-400 uppercase">
                        Khusus Admin
                    </p>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('panel.admin.kelola-pengurus') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.admin.kelola-pengurus') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                Kelola Pengurus
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('panel.admin.pengaturan') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.admin.pengaturan') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                                Pengaturan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('panel.admin.log-aktivitas') }}" class="flex min-h-[44px] items-center gap-3 rounded-xl px-3 text-sm font-semibold transition {{ request()->routeIs('panel.admin.log-aktivitas') ? 'bg-gradient-to-r from-blue-900 to-teal-700 text-white' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                                Log Aktivitas
                            </a>
                        </li>
                    </ul>
                @endif
            </nav>

            {{-- Footer Sidebar --}}
            <div class="border-t border-slate-800 p-4">
                <a href="{{ route('home') }}" class="mb-2 flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-slate-700 px-3 text-sm font-semibold text-slate-300 transition hover:border-cyan-500 hover:text-white">
                    Lihat Website Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-[44px] w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-rose-600/20 px-3 text-sm font-semibold text-rose-300 transition hover:bg-rose-600 hover:text-white">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu sidebar"
                        class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 lg:hidden"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="7" x2="20" y2="7"></line><line x1="4" y1="12" x2="20" y2="12"></line><line x1="4" y1="17" x2="20" y2="17"></line></svg>
                    </button>
                    <h1 class="truncate text-base font-bold text-slate-900 sm:text-lg">
                        @yield('heading', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    <x-theme-toggle />
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs font-medium text-teal-700">
                            {{ match (auth()->user()->role) {
                                'super_admin' => 'Super Admin',
                                'pembina' => 'Pembina MGMP',
                                default => 'Pengurus MGMP',
                            } }}
                        </p>
                    </div>
                    @if (auth()->user()->avatar)
                        <a href="{{ route('profil.edit') }}" class="shrink-0">
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="" class="h-10 w-10 rounded-full border border-slate-200 object-cover">
                        </a>
                    @else
                        <a href="{{ route('profil.edit') }}" class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-blue-900 to-teal-600 text-sm font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </a>
                    @endif
                </div>
            </header>

            <main class="mobile-safe-pb animate-page-in flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>

        {{-- Bottom Navigation Bar Mobile (Panel Pengurus) --}}
        <nav
            aria-label="Navigasi Cepat Panel Mobile"
            class="bottom-nav-bar no-print fixed inset-x-0 bottom-0 z-30 border-t border-slate-200/90 bg-white/95 shadow-[0_-6px_24px_rgba(15,23,42,0.08)] backdrop-blur-lg lg:hidden"
        >
            <div class="mx-auto grid h-16 max-w-lg grid-cols-5 items-center px-1">
                <a href="{{ route('panel.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold transition active:scale-95 {{ request()->routeIs('panel.index') ? 'text-blue-900' : 'text-slate-500' }}">
                    <span class="flex h-7 w-10 items-center justify-center rounded-full {{ request()->routeIs('panel.index') ? 'bg-blue-100 text-blue-900' : '' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect></svg>
                    </span>
                    <span>Analitik</span>
                </a>
                <a href="{{ route('panel.verifikasi-user.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold transition active:scale-95 {{ request()->routeIs('panel.verifikasi-user.*') ? 'text-blue-900' : 'text-slate-500' }}">
                    <span class="flex h-7 w-10 items-center justify-center rounded-full {{ request()->routeIs('panel.verifikasi-user.*') ? 'bg-blue-100 text-blue-900' : '' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
                    </span>
                    <span>User</span>
                </a>
                <a href="{{ route('panel.moderasi-modul.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-bold transition active:scale-95 {{ request()->routeIs('panel.moderasi-modul.*') ? 'text-teal-700' : 'text-slate-600' }}">
                    <span class="-mt-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-900 to-teal-500 text-white shadow-lg shadow-teal-600/30 ring-4 ring-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path></svg>
                    </span>
                    <span>Modul</span>
                </a>
                <a href="{{ route('panel.agenda.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold transition active:scale-95 {{ request()->routeIs('panel.agenda.*') ? 'text-blue-900' : 'text-slate-500' }}">
                    <span class="flex h-7 w-10 items-center justify-center rounded-full {{ request()->routeIs('panel.agenda.*') ? 'bg-blue-100 text-blue-900' : '' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    </span>
                    <span>Agenda</span>
                </a>
                <button type="button" @click="sidebarOpen = true" class="flex cursor-pointer flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold text-slate-500 transition active:scale-95">
                    <span class="flex h-7 w-10 items-center justify-center rounded-full">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="7" x2="20" y2="7"></line><line x1="4" y1="12" x2="20" y2="12"></line><line x1="4" y1="17" x2="20" y2="17"></line></svg>
                    </span>
                    <span>Menu</span>
                </button>
            </div>
        </nav>
    </div>
</body>
</html>
