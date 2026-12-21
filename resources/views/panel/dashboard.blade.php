@extends('layouts.panel')

@section('title', 'Dashboard')
@section('heading', 'Ringkasan Panel Pengurus')

@section('content')
    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('panel.verifikasi-user.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-amber-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold tracking-wider text-slate-500 uppercase">Guru Pending</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ number_format($summary['pending_users']) }}</p>
            <p class="mt-1 text-xs text-amber-700 group-hover:underline">Menunggu verifikasi &rarr;</p>
        </a>

        <a href="{{ route('panel.berita.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-blue-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold tracking-wider text-slate-500 uppercase">Total Berita</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-900">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"></path><path d="M18 14h-8"></path></svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ number_format($summary['total_berita']) }}</p>
            <p class="mt-1 text-xs text-blue-800 group-hover:underline">Kelola berita &rarr;</p>
        </a>

        <a href="{{ route('panel.pengumuman.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-teal-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold tracking-wider text-slate-500 uppercase">Pengumuman</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 11 18-5v12L3 14v-3z"></path><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path></svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ number_format($summary['total_pengumuman']) }}</p>
            <p class="mt-1 text-xs text-teal-700 group-hover:underline">Kelola pengumuman &rarr;</p>
        </a>

        <a href="{{ route('panel.moderasi-modul.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-cyan-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold tracking-wider text-slate-500 uppercase">Modul Pending</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path></svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ number_format($summary['pending_resources']) }}</p>
            <p class="mt-1 text-xs text-cyan-700 group-hover:underline">Moderasi modul &rarr;</p>
        </a>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Antrean Verifikasi Guru --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Guru Menunggu Verifikasi</h2>
                <a href="{{ route('panel.verifikasi-user.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua</a>
            </div>
            @if ($recentPendingUsers->isEmpty())
                <p class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Semua pendaftaran guru telah diverifikasi.</p>
            @else
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach ($recentPendingUsers as $user)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $user->school_name ?: '-' }} &bull; {{ $user->email }}</p>
                            </div>
                            <a href="{{ route('panel.verifikasi-user.index') }}" class="shrink-0 rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 hover:bg-amber-100">
                                Tinjau
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Aktivitas Terbaru --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Aktivitas Terbaru</h2>
                @if (auth()->user()->role === 'super_admin')
                    <a href="{{ route('panel.admin.log-aktivitas') }}" class="text-xs font-semibold text-teal-700 hover:underline">Log lengkap</a>
                @endif
            </div>
            @if ($recentLogs->isEmpty())
                <p class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada aktivitas tercatat.</p>
            @else
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach ($recentLogs as $log)
                        <li class="py-3">
                            <p class="text-sm text-slate-800">
                                <span class="font-semibold">{{ $log->user->name ?? 'Sistem' }}</span> — {{ $log->action }}
                            </p>
                            <p class="mt-0.5 text-xs text-slate-400">{{ $log->created_at?->diffForHumans() }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
