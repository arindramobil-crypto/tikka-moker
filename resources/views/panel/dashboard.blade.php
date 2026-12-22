@extends('layouts.panel')

@section('title', 'Dashboard & Analitik')
@section('heading', 'Dashboard Analitik Pengurus')

@section('content')
    {{-- Kartu KPI Ringkasan --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-6">
        <a href="{{ route('panel.verifikasi-user.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-amber-300 hover:shadow-md">
            <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Guru Pending</p>
            <p class="mt-2 text-2xl font-extrabold text-amber-600 sm:text-3xl">{{ number_format($summary['pending_users']) }}</p>
            <p class="mt-1 text-[11px] font-medium text-amber-700 group-hover:underline">Verifikasi &rarr;</p>
        </a>

        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Guru Aktif</p>
            <p class="mt-2 text-2xl font-extrabold text-blue-950 sm:text-3xl">{{ number_format($summary['active_users']) }}</p>
            <p class="mt-1 text-[11px] text-slate-400">Anggota terverifikasi</p>
        </div>

        <a href="{{ route('panel.berita.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-blue-300 hover:shadow-md">
            <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Berita</p>
            <p class="mt-2 text-2xl font-extrabold text-blue-900 sm:text-3xl">{{ number_format($summary['total_berita']) }}</p>
            <p class="mt-1 text-[11px] font-medium text-blue-800 group-hover:underline">Kelola &rarr;</p>
        </a>

        <a href="{{ route('panel.pengumuman.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-teal-300 hover:shadow-md">
            <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Pengumuman</p>
            <p class="mt-2 text-2xl font-extrabold text-teal-700 sm:text-3xl">{{ number_format($summary['total_pengumuman']) }}</p>
            <p class="mt-1 text-[11px] font-medium text-teal-700 group-hover:underline">Kelola &rarr;</p>
        </a>

        <a href="{{ route('panel.moderasi-modul.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-cyan-300 hover:shadow-md">
            <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Modul Pending</p>
            <p class="mt-2 text-2xl font-extrabold text-cyan-700 sm:text-3xl">{{ number_format($summary['pending_resources']) }}</p>
            <p class="mt-1 text-[11px] font-medium text-cyan-700 group-hover:underline">Moderasi &rarr;</p>
        </a>

        <a href="{{ route('panel.agenda.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Agenda</p>
            <p class="mt-2 text-2xl font-extrabold text-emerald-700 sm:text-3xl">{{ number_format($summary['total_events']) }}</p>
            <p class="mt-1 text-[11px] font-medium text-emerald-700 group-hover:underline">Kelola &rarr;</p>
        </a>
    </div>

    {{-- Grid Grafik Interaktif (Chart.js) --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Grafik 1: Tren Pertumbuhan 6 Bulan Terakhir --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-2">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Tren Pertumbuhan Anggota &amp; Modul</h2>
                    <p class="text-xs text-slate-500">Statistik pendaftaran guru dan modul disetujui dalam 6 bulan terakhir.</p>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-blue-900">6 Bulan</span>
            </div>
            <div class="relative h-64">
                <canvas id="chartTrend"></canvas>
            </div>
        </section>

        {{-- Grafik 2: Distribusi Modul per Kategori --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="mb-4">
                <h2 class="text-base font-bold text-slate-900">Distribusi Bank Modul</h2>
                <p class="text-xs text-slate-500">Komposisi {{ $summary['approved_resources'] }} modul ajar yang telah disetujui.</p>
            </div>
            <div class="relative h-64">
                <canvas id="chartCategories"></canvas>
            </div>
        </section>

        {{-- Grafik 3: Top SMK Paling Aktif --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-2">
            <div class="mb-4">
                <h2 class="text-base font-bold text-slate-900">Top 6 SMK Paling Aktif</h2>
                <p class="text-xs text-slate-500">Berdasarkan jumlah guru anggota aktif dari masing-masing sekolah.</p>
            </div>
            @if (empty($chartData['schools']['labels']))
                <p class="rounded-xl bg-slate-50 p-6 text-center text-sm text-slate-500">Belum ada data sekolah aktif untuk ditampilkan.</p>
            @else
                <div class="relative h-60">
                    <canvas id="chartSchools"></canvas>
                </div>
            @endif
        </section>

        {{-- Grafik 4: Kehadiran Agenda --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="mb-4">
                <h2 class="text-base font-bold text-slate-900">Kehadiran Agenda</h2>
                <p class="text-xs text-slate-500">Jumlah peserta hadir pada agenda kegiatan terbaru.</p>
            </div>
            @if (empty($chartData['events']['labels']))
                <div class="flex h-60 flex-col items-center justify-center rounded-xl bg-slate-50 p-6 text-center">
                    <p class="text-sm font-medium text-slate-600">Belum ada data agenda.</p>
                    <a href="{{ route('panel.agenda.create') }}" class="mt-2 text-xs font-semibold text-teal-700 hover:underline">+ Buat Agenda Pertama</a>
                </div>
            @else
                <div class="relative h-60">
                    <canvas id="chartEvents"></canvas>
                </div>
            @endif
        </section>
    </div>

    {{-- Panel Antrean & Aktivitas --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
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

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof window.Chart === 'undefined') return;

            const data = @json($chartData);
            const commonFont = { family: "'Plus Jakarta Sans', system-ui, sans-serif" };

            // 1. Line Chart: Tren Anggota & Modul
            const trendEl = document.getElementById('chartTrend');
            if (trendEl) {
                new window.Chart(trendEl, {
                    type: 'line',
                    data: {
                        labels: data.trend.labels,
                        datasets: [
                            {
                                label: 'Pendaftar Baru',
                                data: data.trend.users,
                                borderColor: '#1e3a8a',
                                backgroundColor: 'rgba(30, 58, 138, 0.12)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2.5,
                                pointRadius: 4,
                                pointBackgroundColor: '#1e3a8a',
                            },
                            {
                                label: 'Modul Disetujui',
                                data: data.trend.resources,
                                borderColor: '#0d9488',
                                backgroundColor: 'rgba(13, 148, 136, 0.12)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2.5,
                                pointRadius: 4,
                                pointBackgroundColor: '#0d9488',
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { position: 'top', labels: { font: commonFont, usePointStyle: true } },
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0, font: commonFont }, grid: { color: '#f1f5f9' } },
                            x: { ticks: { font: commonFont }, grid: { display: false } },
                        },
                    },
                });
            }

            // 2. Doughnut Chart: Kategori Bank Modul
            const catEl = document.getElementById('chartCategories');
            if (catEl) {
                new window.Chart(catEl, {
                    type: 'doughnut',
                    data: {
                        labels: data.categories.labels,
                        datasets: [{
                            data: data.categories.values,
                            backgroundColor: ['#0f2963', '#0d9488', '#f59e0b', '#06b6d4'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: { position: 'bottom', labels: { font: commonFont, usePointStyle: true, padding: 14 } },
                        },
                    },
                });
            }

            // 3. Horizontal Bar Chart: Top 6 SMK
            const schoolEl = document.getElementById('chartSchools');
            if (schoolEl && data.schools.labels.length) {
                new window.Chart(schoolEl, {
                    type: 'bar',
                    data: {
                        labels: data.schools.labels,
                        datasets: [{
                            label: 'Guru Aktif',
                            data: data.schools.values,
                            backgroundColor: '#1d4ed8',
                            borderRadius: 8,
                            barThickness: 22,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { precision: 0, font: commonFont }, grid: { color: '#f1f5f9' } },
                            y: { ticks: { font: commonFont }, grid: { display: false } },
                        },
                    },
                });
            }

            // 4. Bar Chart: Kehadiran Agenda
            const eventEl = document.getElementById('chartEvents');
            if (eventEl && data.events.labels.length) {
                new window.Chart(eventEl, {
                    type: 'bar',
                    data: {
                        labels: data.events.labels,
                        datasets: [{
                            label: 'Peserta Hadir',
                            data: data.events.values,
                            backgroundColor: '#0d9488',
                            borderRadius: 8,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0, font: commonFont }, grid: { color: '#f1f5f9' } },
                            x: { ticks: { font: { ...commonFont, size: 10 } }, grid: { display: false } },
                        },
                    },
                });
            }
        });
    </script>
@endsection
