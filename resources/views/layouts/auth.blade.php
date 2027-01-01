<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <x-favicon />
    <title>@yield('title', 'Autentikasi') — MGMP Informatika &amp; KKA SMK Kab. Mojokerto</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 font-sans text-slate-900 antialiased">
    <div class="relative flex min-h-screen flex-col justify-center overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 px-4 py-10 sm:px-6 lg:px-8">
        {{-- Dekorasi latar tipis dengan aksen Teal/Cyan --}}
        <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-cyan-500/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-teal-500/15 blur-3xl"></div>

        <div class="relative mx-auto w-full max-w-md">
            {{-- Header Brand --}}
            <div class="mb-7 text-center">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-3 focus:outline-none">
                    @if (!empty($siteSettings['site_logo']))
                        <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-14 w-14 rounded-2xl bg-white object-contain p-1 shadow-lg shadow-cyan-500/20 ring-1 ring-white/20">
                    @else
                        <div class="flex h-13 w-13 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-400 to-cyan-500 shadow-lg shadow-cyan-500/20 ring-1 ring-white/20">
                            <svg class="h-7 w-7 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="12" rx="2"></rect>
                                <path d="M8 20h8"></path>
                                <path d="M12 16v4"></path>
                                <path d="M9.5 9.5 8 11l1.5 1.5"></path>
                                <path d="m14.5 9.5 1.5 1.5-1.5 1.5"></path>
                                <path d="m12.5 8.5-1 5"></path>
                            </svg>
                        </div>
                    @endif
                    <div>
                        <p class="text-xs font-semibold tracking-widest text-cyan-300 uppercase">Portal Resmi Guru SMK</p>
                        <h1 class="mt-1 text-lg font-bold leading-snug text-white sm:text-xl">
                            MGMP Informatika &amp; KKA
                        </h1>
                        <p class="text-xs text-blue-200/80">SMK Kabupaten Mojokerto</p>
                    </div>
                </a>
            </div>

            {{-- Kartu Utama --}}
            <div class="rounded-2xl border border-white/15 bg-white p-6 shadow-2xl shadow-slate-950/50 sm:p-8">
                @yield('content')
            </div>

            {{-- Footer --}}
            <div class="mt-6 text-center text-xs text-blue-200/70">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-medium text-cyan-300 transition hover:text-cyan-200">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>
                    Kembali ke Beranda
                </a>
                <p class="mt-3">&copy; {{ date('Y') }} MGMP Informatika &amp; KKA SMK Kabupaten Mojokerto.</p>
            </div>
        </div>
    </div>
</body>
</html>
