@extends('layouts.member')

@section('title', 'Dashboard Anggota')
@section('heading', 'Dashboard Anggota')

@section('content')
    <div class="mb-6 rounded-2xl bg-gradient-to-r from-slate-950 via-blue-950 to-teal-800 p-6 text-white shadow-md">
        <h2 class="text-xl font-extrabold sm:text-2xl">Selamat datang, {{ auth()->user()->name }}!</h2>
        <p class="mt-1.5 max-w-2xl text-sm text-blue-100/85">
            Bagikan perangkat ajar Informatika, KKA, kisi-kisi soal, atau media lab Anda. Modul yang Anda ajukan akan ditinjau pengurus sebelum tampil di Bank Modul publik.
        </p>
        <div class="mt-5 flex flex-wrap gap-3">
            <a
                href="{{ route('modul-saya.create') }}"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl bg-teal-400 px-5 text-sm font-bold text-slate-950 transition hover:bg-teal-300"
            >
                + Tambah Modul Ajar
            </a>
            <a
                href="{{ route('kartu-anggota.index') }}"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 text-sm font-semibold text-white transition hover:bg-white/20"
            >
                Lihat Kartu Anggota
            </a>
        </div>
    </div>

    {{-- Statistik Modul Milik Sendiri --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Total Modul Saya</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($stats['total']) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-bold tracking-wider text-teal-700 uppercase">Disetujui</p>
            <p class="mt-2 text-3xl font-extrabold text-teal-700">{{ number_format($stats['approved']) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-bold tracking-wider text-amber-700 uppercase">Menunggu Moderasi</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ number_format($stats['pending']) }}</p>
        </div>
    </div>

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Modul Terbaru Saya</h3>
            <a href="{{ route('modul-saya.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">Kelola semua &rarr;</a>
        </div>

        @if ($recentResources->isEmpty())
            <p class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                Anda belum mengajukan modul ajar. Klik tombol <strong>+ Tambah Modul Ajar</strong> untuk mulai berkontribusi.
            </p>
        @else
            <ul class="mt-4 divide-y divide-slate-100">
                @foreach ($recentResources as $item)
                    <li class="flex flex-col justify-between gap-2 py-3 sm:flex-row sm:items-center">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $item->title }}</p>
                            <p class="text-xs text-slate-500">{{ $categories[$item->category]['label'] ?? ucfirst($item->category) }} &bull; {{ $item->created_at?->translatedFormat('d M Y') }}</p>
                        </div>
                        <span class="w-fit shrink-0 rounded-full px-2.5 py-0.5 text-xs font-bold {{ $item->status === 'approved' ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $item->status === 'approved' ? 'Disetujui' : 'Pending' }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
