@extends('layouts.panel')

@section('title', 'Rekap Peserta')
@section('heading', 'Rekap Daftar Hadir')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('panel.agenda.index') }}" class="text-xs font-semibold text-blue-900 hover:text-teal-700">&larr; Kembali ke Agenda</a>
            <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $event->title }}</h2>
            <p class="text-xs text-slate-500">{{ $event->event_date->translatedFormat('d F Y') }} &bull; Total {{ $attendances->total() }} peserta</p>
        </div>
        <a
            href="{{ route('panel.agenda.peserta.export', $event) }}"
            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-emerald-600 px-5 text-sm font-semibold text-white hover:bg-emerald-700"
        >
            Export CSV / Excel
        </a>
    </div>

    @if ($attendances->isEmpty())
        <x-empty-state
            title="Belum Ada Peserta Hadir"
            description="Peserta yang mengisi daftar hadir akan muncul otomatis di tabel ini."
        />
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Peserta</th>
                            <th class="px-5 py-3.5">Asal SMK</th>
                            <th class="px-5 py-3.5">No. Sertifikat</th>
                            <th class="px-5 py-3.5">Waktu Hadir</th>
                            <th class="px-5 py-3.5 text-right">Sertifikat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($attendances as $row)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $row->user->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $row->user->email ?? '' }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $row->user->school_name ?? '-' }}</td>
                                <td class="px-5 py-3.5 font-mono text-xs text-slate-600">{{ $row->certificate_number }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-500">{{ $row->attended_at?->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('sertifikat.cetak', $row) }}" target="_blank" class="text-xs font-semibold text-teal-700 hover:underline">
                                        Cetak &nearr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $attendances->links() }}
        </div>
    @endif
@endsection
