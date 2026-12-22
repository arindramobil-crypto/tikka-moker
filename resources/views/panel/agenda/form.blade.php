@extends('layouts.panel')

@section('title', $event ? 'Edit Agenda' : 'Tambah Agenda')
@section('heading', $event ? 'Edit Agenda Kegiatan' : 'Tambah Agenda Kegiatan')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('panel.agenda.index') }}" class="mb-4 inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 hover:text-teal-700">
            &larr; Kembali ke daftar agenda
        </a>

        <form method="POST" action="{{ $event ? route('panel.agenda.update', $event) : route('panel.agenda.store') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            @csrf
            @if ($event)
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Kegiatan <span class="text-rose-500">*</span></label>
                <input id="title" name="title" type="text" required value="{{ old('title', $event?->title) }}" placeholder="Contoh: Workshop Implementasi KKA SMK Mojokerto" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="event_date" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal <span class="text-rose-500">*</span></label>
                    <input id="event_date" name="event_date" type="date" required value="{{ old('event_date', $event?->event_date?->format('Y-m-d')) }}" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label for="start_time" class="mb-1.5 block text-sm font-semibold text-slate-700">Jam Mulai</label>
                    <input id="start_time" name="start_time" type="text" placeholder="08:00" value="{{ old('start_time', $event?->start_time) }}" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label for="end_time" class="mb-1.5 block text-sm font-semibold text-slate-700">Jam Selesai</label>
                    <input id="end_time" name="end_time" type="text" placeholder="12:00" value="{{ old('end_time', $event?->end_time) }}" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="location" class="mb-1.5 block text-sm font-semibold text-slate-700">Lokasi / Link Meeting</label>
                    <input id="location" name="location" type="text" placeholder="Aula SMKN 1 Mojokerto / Zoom" value="{{ old('location', $event?->location) }}" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label for="certificate_code_prefix" class="mb-1.5 block text-sm font-semibold text-slate-700">Prefix No. Sertifikat</label>
                    <input id="certificate_code_prefix" name="certificate_code_prefix" type="text" value="{{ old('certificate_code_prefix', $event?->certificate_code_prefix ?? 'MGMP-MJK') }}" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm uppercase focus:border-teal-500 focus:bg-white focus:outline-none">
                </div>
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">Deskripsi Kegiatan</label>
                <textarea id="description" name="description" rows="5" placeholder="Rincian agenda, narasumber, atau perlengkapan peserta..." class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">{{ old('description', $event?->description) }}</textarea>
            </div>

            <div class="space-y-2.5 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <label class="flex cursor-pointer items-center gap-3 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $event ? $event->is_published : true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-teal-600">
                    Tampilkan di halaman publik Agenda
                </label>
                <label class="flex cursor-pointer items-center gap-3 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="is_attendance_open" value="1" {{ old('is_attendance_open', $event?->is_attendance_open) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-teal-600">
                    Buka pengisian daftar hadir (presensi) sekarang
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a href="{{ route('panel.agenda.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700">Batal</a>
                <button type="submit" class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-semibold text-white shadow-sm hover:from-blue-800 hover:to-teal-500">
                    {{ $event ? 'Simpan Perubahan' : 'Simpan Agenda' }}
                </button>
            </div>
        </form>
    </div>
@endsection
