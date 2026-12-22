@extends('layouts.app')

@section('title', 'Agenda Kegiatan')
@section('og_title', 'Agenda Kegiatan — MGMP Informatika & KKA SMK Kab. Mojokerto')
@section('og_description', 'Jadwal workshop, rapat koordinasi, daftar hadir, dan e-sertifikat kegiatan MGMP Informatika & KKA SMK Kabupaten Mojokerto.')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Jadwal &amp; Kehadiran</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Agenda Kegiatan
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                Ikuti jadwal kegiatan resmi MGMP. Anggota aktif dapat langsung mengisi daftar hadir dan mengunduh E-Sertifikat kegiatan.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($events->isEmpty())
            <x-empty-state
                title="Belum Ada Agenda Kegiatan"
                description="Jadwal kegiatan workshop dan rapat koordinasi MGMP akan tampil di halaman ini."
            />
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($events as $event)
                    <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-lg hover:shadow-slate-900/5">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-gradient-to-br from-blue-900 to-teal-600 text-white">
                                    <span class="text-[11px] font-semibold uppercase">{{ $event->event_date->translatedFormat('M') }}</span>
                                    <span class="text-xl leading-none font-extrabold">{{ $event->event_date->format('d') }}</span>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $event->is_attendance_open ? 'bg-teal-50 text-teal-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $event->is_attendance_open ? 'Presensi Dibuka' : 'Presensi Ditutup' }}
                                </span>
                            </div>

                            <h2 class="mt-4 text-lg font-bold leading-snug text-slate-900">
                                <a href="{{ route('agenda.show', $event->slug) }}" class="hover:text-blue-900">
                                    {{ $event->title }}
                                </a>
                            </h2>

                            <div class="mt-3 space-y-1.5 text-xs text-slate-500">
                                <p>{{ $event->event_date->translatedFormat('l, d F Y') }}
                                    @if ($event->start_time)
                                        &bull; {{ $event->start_time }}{{ $event->end_time ? ' - ' . $event->end_time : '' }} WIB
                                    @endif
                                </p>
                                @if ($event->location)
                                    <p class="truncate">Lokasi: <span class="font-medium text-slate-700">{{ $event->location }}</span></p>
                                @endif
                                <p>{{ $event->attendances_count }} peserta tercatat hadir</p>
                            </div>
                        </div>

                        <a
                            href="{{ route('agenda.show', $event->slug) }}"
                            class="mt-5 inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-blue-900 px-4 text-sm font-semibold text-white transition hover:bg-teal-600"
                        >
                            Lihat Detail &amp; Presensi
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $events->links() }}
            </div>
        @endif
    </section>
@endsection
