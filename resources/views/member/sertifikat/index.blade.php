@extends('layouts.member')

@section('title', 'Sertifikat Saya')
@section('heading', 'E-Sertifikat Kegiatan Saya')

@section('content')
    <p class="mb-5 text-sm text-slate-600">
        Daftar kegiatan MGMP yang pernah Anda hadiri beserta tombol untuk mencetak atau menyimpan E-Sertifikat sebagai PDF.
    </p>

    @if ($attendances->isEmpty())
        <x-empty-state
            title="Belum Ada Sertifikat"
            description="Isi daftar hadir pada agenda kegiatan MGMP yang sedang dibuka untuk mendapatkan E-Sertifikat otomatis."
            :action-url="route('agenda.index')"
            action-label="Lihat Agenda Kegiatan"
        />
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach ($attendances as $row)
                <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-md bg-teal-50 px-2.5 py-0.5 text-xs font-bold text-teal-700">Hadir</span>
                            <span class="text-xs text-slate-400">{{ $row->event?->event_date?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h2 class="mt-3 text-base font-bold text-slate-900">{{ $row->event?->title ?? 'Kegiatan MGMP' }}</h2>
                        <p class="mt-1 font-mono text-xs text-slate-500">No: {{ $row->certificate_number }}</p>
                        @if ($row->event?->location)
                            <p class="mt-1 text-xs text-slate-500">Lokasi: {{ $row->event->location }}</p>
                        @endif
                    </div>

                    <a
                        href="{{ route('sertifikat.cetak', $row) }}"
                        target="_blank"
                        class="mt-4 inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-4 text-sm font-semibold text-white transition hover:from-blue-800 hover:to-teal-500"
                    >
                        Cetak / Simpan PDF E-Sertifikat
                    </a>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $attendances->links() }}
        </div>
    @endif
@endsection
