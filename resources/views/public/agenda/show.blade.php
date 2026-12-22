@extends('layouts.app')

@section('title', $event->title)
@section('og_title', $event->title)
@section('og_description', \Illuminate\Support\Str::limit(strip_tags($event->description ?: 'Agenda kegiatan MGMP Informatika & KKA SMK Kabupaten Mojokerto.'), 155))

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('agenda.index') }}" class="mb-6 inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 hover:text-teal-700">
            &larr; Kembali ke Daftar Agenda
        </a>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                {{ session('error') }}
            </div>
        @endif

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <span class="rounded-full px-3 py-1 font-bold {{ $event->is_attendance_open ? 'bg-teal-50 text-teal-700' : 'bg-slate-100 text-slate-600' }}">
                    {{ $event->is_attendance_open ? 'Presensi Dibuka' : 'Presensi Ditutup' }}
                </span>
                <span class="font-medium text-slate-500">{{ $event->attendances_count }} peserta hadir</span>
            </div>

            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                {{ $event->title }}
            </h1>

            <dl class="mt-5 grid grid-cols-1 gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4 text-sm sm:grid-cols-3">
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Tanggal</dt>
                    <dd class="mt-1 font-semibold text-slate-800">{{ $event->event_date->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Waktu</dt>
                    <dd class="mt-1 font-semibold text-slate-800">
                        {{ $event->start_time ? $event->start_time . ($event->end_time ? ' - ' . $event->end_time : '') . ' WIB' : 'Menyesuaikan' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Lokasi</dt>
                    <dd class="mt-1 font-semibold text-slate-800">{{ $event->location ?: 'Akan diumumkan' }}</dd>
                </div>
            </dl>

            @if ($event->description)
                <div class="mt-6 text-base leading-relaxed text-slate-700">
                    {!! nl2br(e($event->description)) !!}
                </div>
            @endif

            {{-- Panel Daftar Hadir & E-Sertifikat --}}
            <div class="mt-8 rounded-2xl border border-cyan-200 bg-cyan-50/60 p-5 sm:p-6">
                @auth
                    @if ($myAttendance)
                        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-sm font-bold text-teal-800">Anda sudah tercatat hadir!</p>
                                <p class="mt-1 text-xs text-slate-600">
                                    Nomor E-Sertifikat: <span class="font-mono font-semibold text-slate-900">{{ $myAttendance->certificate_number }}</span>
                                </p>
                            </div>
                            <a
                                href="{{ route('sertifikat.cetak', $myAttendance) }}"
                                target="_blank"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500"
                            >
                                Cetak E-Sertifikat
                            </a>
                        </div>
                    @elseif ($event->is_attendance_open)
                        <form method="POST" action="{{ route('agenda.attend', $event) }}" class="space-y-3">
                            @csrf
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Isi Daftar Hadir</h2>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Tercatat sebagai <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->school_name ?: '-' }}).
                                </p>
                            </div>
                            <div>
                                <label for="notes" class="mb-1 block text-xs font-semibold text-slate-700">Catatan / Umpan Balik Singkat (opsional)</label>
                                <input
                                    id="notes"
                                    name="notes"
                                    type="text"
                                    placeholder="Contoh: Hadir tepat waktu / sesi luring"
                                    class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-white px-4 text-sm text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                                >
                            </div>
                            <button
                                type="submit"
                                class="inline-flex min-h-[46px] w-full cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-bold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500 sm:w-auto"
                            >
                                Konfirmasi Kehadiran Sekarang
                            </button>
                        </form>
                    @else
                        <p class="text-sm font-medium text-slate-700">Daftar hadir untuk kegiatan ini sedang ditutup oleh pengurus.</p>
                    @endif
                @else
                    <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Ingin mengisi daftar hadir &amp; mengunduh E-Sertifikat?</h2>
                            <p class="mt-0.5 text-xs text-slate-600">Silakan masuk menggunakan akun guru MGMP aktif Anda terlebih dahulu.</p>
                        </div>
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white hover:bg-teal-600"
                        >
                            Masuk ke Akun
                        </a>
                    </div>
                @endauth
            </div>
        </article>
    </div>
@endsection
