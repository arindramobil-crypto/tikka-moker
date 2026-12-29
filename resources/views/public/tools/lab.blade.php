@extends('layouts.app')

@section('title', 'PicoSim Lab — Simulator Raspberry Pi Pico')
@section('og_title', 'PicoSim Lab — Simulator Raspberry Pi Pico | tikka-moker.org')
@section('og_description', 'Praktik mikrokontroler Raspberry Pi Pico, LED, sensor, dan pemrograman langsung dari browser tanpa perangkat keras tambahan.')

@section('content')
    <div
        x-data="{
            loading: true,
            isFs: false,
            toggleFullscreen() {
                const el = this.$refs.labWrap;
                if (!document.fullscreenElement) {
                    el.requestFullscreen?.().then(() => this.isFs = true).catch(() => {});
                } else {
                    document.exitFullscreen?.().then(() => this.isFs = false).catch(() => {});
                }
            },
        }"
        @fullscreenchange.document="isFs = !!document.fullscreenElement"
        class="mx-auto max-w-[1440px] px-3 py-4 sm:px-6 lg:px-8"
    >
        {{-- Bar Kontrol Atas --}}
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-slate-950 shadow-sm">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"></path></svg>
                </div>
                <div class="leading-tight">
                    <h1 class="text-sm font-extrabold text-slate-900 sm:text-base">PicoSim Lab — Simulator Raspberry Pi Pico</h1>
                    <p class="text-[11px] font-medium text-teal-700">lab.tikka-moker.org</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pojok-tools.index') }}" class="inline-flex min-h-[38px] items-center rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                    &larr; Pojok Tools
                </a>
                <button
                    type="button"
                    @click="toggleFullscreen()"
                    class="inline-flex min-h-[38px] cursor-pointer items-center gap-1.5 rounded-xl bg-blue-900 px-3.5 text-xs font-semibold text-white hover:bg-teal-600"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg>
                    <span x-text="isFs ? 'Keluar Layar Penuh' : 'Layar Penuh'">Layar Penuh</span>
                </button>
                <a
                    href="https://lab.tikka-moker.org"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex min-h-[38px] items-center rounded-xl bg-emerald-600 px-3.5 text-xs font-semibold text-white hover:bg-emerald-700"
                >
                    Tab Baru &nearr;
                </a>
            </div>
        </div>

        {{-- Bingkai Simulator PicoSim Lab --}}
        <div
            x-ref="labWrap"
            class="relative h-[calc(100vh-190px)] min-h-[560px] w-full overflow-hidden rounded-2xl border border-slate-200 bg-slate-950 shadow-xl"
        >
            <div
                x-show="loading"
                class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 bg-slate-950 text-white"
            >
                <div class="h-10 w-10 animate-spin rounded-full border-4 border-teal-400/30 border-t-teal-400"></div>
                <p class="text-sm font-semibold text-cyan-200">Memuat PicoSim Lab...</p>
            </div>

            <iframe
                src="https://lab.tikka-moker.org"
                title="PicoSim Lab — Simulator Raspberry Pi Pico"
                class="h-full w-full border-0"
                allow="fullscreen; clipboard-read; clipboard-write"
                loading="eager"
                @load="loading = false"
            ></iframe>
        </div>
    </div>
@endsection
