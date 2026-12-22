@extends('layouts.panel')

@section('title', 'Agenda & Presensi')
@section('heading', 'Kelola Agenda & Daftar Hadir')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-600">Buat jadwal kegiatan, buka/tutup daftar hadir, dan ekspor rekap peserta ke CSV.</p>
        <a
            href="{{ route('panel.agenda.create') }}"
            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-semibold text-white shadow-sm hover:from-blue-800 hover:to-teal-500"
        >
            + Tambah Agenda
        </a>
    </div>

    @if ($events->isEmpty())
        <x-empty-state
            title="Belum Ada Agenda Kegiatan"
            description="Tambahkan jadwal workshop, rapat koordinasi, atau pelatihan agar anggota dapat mengisi presensi."
            :action-url="route('panel.agenda.create')"
            action-label="Buat Agenda Pertama"
        />
    @else
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Kegiatan</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Peserta</th>
                            <th class="px-5 py-3.5">Presensi</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($events as $event)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">{{ $event->title }}</p>
                                    <p class="text-xs text-slate-500">{{ $event->location ?: '-' }}</p>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600">
                                    {{ $event->event_date->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('panel.agenda.peserta', $event) }}" class="font-semibold text-teal-700 hover:underline">
                                        {{ $event->attendances_count }} hadir
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('panel.agenda.toggle-presensi', $event) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="cursor-pointer rounded-full px-3 py-1 text-xs font-bold {{ $event->is_attendance_open ? 'bg-teal-100 text-teal-800 hover:bg-teal-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                            {{ $event->is_attendance_open ? 'Dibuka (Tutup?)' : 'Ditutup (Buka?)' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('panel.agenda.peserta', $event) }}" class="inline-flex min-h-[36px] items-center rounded-xl bg-blue-50 px-3 text-xs font-semibold text-blue-900 hover:bg-blue-100">
                                            Rekap
                                        </a>
                                        <a href="{{ route('panel.agenda.edit', $event) }}" class="inline-flex min-h-[36px] items-center rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('panel.agenda.destroy', $event) }}" onsubmit="return confirm('Hapus agenda {{ addslashes($event->title) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-[36px] cursor-pointer items-center rounded-xl border border-rose-200 bg-rose-50 px-3 text-xs font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-4 md:hidden">
            @foreach ($events as $event)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-slate-500">{{ $event->event_date->translatedFormat('d M Y') }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $event->is_attendance_open ? 'bg-teal-50 text-teal-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $event->is_attendance_open ? 'Presensi Dibuka' : 'Ditutup' }}
                        </span>
                    </div>
                    <h2 class="mt-2 text-base font-bold text-slate-900">{{ $event->title }}</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ $event->attendances_count }} peserta hadir</p>
                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <a href="{{ route('panel.agenda.peserta', $event) }}" class="flex min-h-[44px] items-center justify-center rounded-xl bg-blue-50 text-xs font-semibold text-blue-900">Rekap Peserta</a>
                        <a href="{{ route('panel.agenda.edit', $event) }}" class="flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">Edit</a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $events->links() }}
        </div>
    @endif
@endsection
