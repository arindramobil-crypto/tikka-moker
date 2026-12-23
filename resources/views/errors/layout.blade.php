<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-favicon />
    <title>@yield('code') — @yield('title') | MGMP Informatika &amp; KKA</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 font-sans text-white antialiased">
    <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 px-4 py-12 text-center">
        <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-cyan-500/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-teal-500/15 blur-3xl"></div>

        <div class="relative w-full max-w-lg rounded-3xl border border-white/15 bg-white/5 p-8 shadow-2xl backdrop-blur-md sm:p-10">
            @if (!empty($siteSettings['site_logo']))
                <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="mx-auto h-14 w-14 rounded-2xl bg-white object-contain p-1 shadow-lg shadow-cyan-500/20">
            @else
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-400 to-cyan-500 shadow-lg shadow-cyan-500/20">
                    <svg class="h-6 w-6 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="12" rx="2"></rect>
                        <path d="M8 20h8"></path>
                        <path d="M12 16v4"></path>
                    </svg>
                </div>
            @endif
            <p class="mt-3 text-xs font-bold tracking-widest text-cyan-300 uppercase">
                MGMP Informatika &amp; KKA SMK Kab. Mojokerto
            </p>

            <p class="mt-6 bg-gradient-to-r from-teal-300 to-cyan-400 bg-clip-text text-6xl font-extrabold tracking-tight text-transparent sm:text-7xl">
                @yield('code')
            </p>
            <h1 class="mt-3 text-xl font-bold text-white sm:text-2xl">@yield('title')</h1>
            <p class="mt-2.5 text-sm leading-relaxed text-blue-100/80">@yield('message')</p>

            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a
                    href="{{ url('/') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-gradient-to-r from-teal-400 to-cyan-500 px-6 text-sm font-bold text-slate-950 transition hover:from-teal-300 hover:to-cyan-400"
                >
                    Kembali ke Beranda
                </a>
                @auth
                    @php
                        $dashUrl = in_array(auth()->user()->role, ['super_admin', 'pengurus', 'pembina'], true) ? url('/panel') : url('/dashboard');
                    @endphp
                    <a
                        href="{{ $dashUrl }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-white/25 bg-white/10 px-6 text-sm font-semibold text-white transition hover:bg-white/20"
                    >
                        Buka Dashboard
                    </a>
                @endauth
            </div>
        </div>
    </div>
</body>
</html>
