@extends('layouts.panel')

@section('title', $resource ? 'Edit Modul' : 'Upload Modul Baru')
@section('heading', $resource ? 'Edit Modul Ajar' : 'Upload Modul Ajar Baru')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('panel.moderasi-modul.index') }}" class="mb-4 inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 hover:text-teal-700">
            &larr; Kembali ke Moderasi Modul
        </a>

        <form
            method="POST"
            action="{{ $resource ? route('panel.moderasi-modul.update-details', $resource) : route('panel.moderasi-modul.store') }}"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8"
        >
            @csrf
            @if ($resource)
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
                <label for="category" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Kategori Modul <span class="text-rose-500">*</span>
                </label>
                <select
                    id="category"
                    name="category"
                    required
                    class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >
                    <option value="">Pilih kategori...</option>
                    @foreach ($categories as $key => $cat)
                        <option value="{{ $key }}" {{ old('category', $resource?->category) === $key ? 'selected' : '' }}>
                            {{ $cat['label'] }} — {{ $cat['short'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Judul Modul <span class="text-rose-500">*</span>
                </label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    required
                    value="{{ old('title', $resource?->title) }}"
                    placeholder="Contoh: Modul Ajar KKA Kelas X - Dasar AI & Python"
                    class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Deskripsi Singkat <span class="text-xs font-normal text-slate-400">(opsional)</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Jelaskan isi perangkat ajar, jenjang kelas, atau materi yang dibahas..."
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >{{ old('description', $resource?->description) }}</textarea>
            </div>

            <div>
                <label for="gdrive_url" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Tautan Google Drive <span class="text-rose-500">*</span>
                </label>
                <input
                    id="gdrive_url"
                    name="gdrive_url"
                    type="url"
                    required
                    value="{{ old('gdrive_url', $resource?->gdrive_url) }}"
                    placeholder="https://drive.google.com/drive/folders/..."
                    class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >
                <p class="mt-1 text-xs text-slate-500">Pastikan akses Google Drive diatur ke <em>"Siapa saja yang memiliki link dapat melihat"</em>.</p>
            </div>

            <div class="flex items-center gap-3 rounded-xl border border-teal-200 bg-teal-50/70 px-4 py-3">
                <input
                    id="auto_approve"
                    name="auto_approve"
                    type="checkbox"
                    value="1"
                    {{ old('auto_approve', $resource ? $resource->status === 'approved' : true) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                >
                <label for="auto_approve" class="cursor-pointer text-sm font-medium text-teal-900">
                    Langsung setujui &amp; tampilkan di Bank Modul publik
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a href="{{ route('panel.moderasi-modul.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                    Batal
                </a>
                <button type="submit" class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500">
                    {{ $resource ? 'Simpan Perubahan' : 'Simpan & Upload Modul' }}
                </button>
            </div>
        </form>
    </div>
@endsection
