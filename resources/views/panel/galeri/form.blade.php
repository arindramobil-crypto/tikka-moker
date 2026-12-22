@extends('layouts.panel')

@section('title', $item ? 'Edit Foto Galeri' : 'Upload Foto Galeri')
@section('heading', $item ? 'Edit Dokumentasi Galeri' : 'Upload Foto Dokumentasi')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('panel.galeri.index') }}" class="mb-4 inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 hover:text-teal-700">
            &larr; Kembali ke Galeri Kegiatan
        </a>

        <form
            method="POST"
            action="{{ $item ? route('panel.galeri.update', $item) : route('panel.galeri.store') }}"
            enctype="multipart/form-data"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8"
        >
            @csrf
            @if ($item)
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
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">Judul Dokumentasi <span class="text-rose-500">*</span></label>
                <input id="title" name="title" type="text" required value="{{ old('title', $item?->title) }}" placeholder="Contoh: Foto Bersama Workshop KKA 2026" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="category" class="mb-1.5 block text-sm font-semibold text-slate-700">Kategori <span class="text-rose-500">*</span></label>
                    <select id="category" name="category" required class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $item?->category ?? 'workshop') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="event_date" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal Kegiatan <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                    <input id="event_date" name="event_date" type="date" value="{{ old('event_date', $item?->event_date?->format('Y-m-d')) }}" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">
                </div>
            </div>

            <div>
                <label for="image" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Foto Dokumentasi @if(!$item)<span class="text-rose-500">*</span>@endif
                </label>
                @if ($item?->image_path)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="h-44 w-auto rounded-xl border border-slate-200 object-cover">
                    </div>
                @endif
                <input
                    id="image"
                    name="image"
                    type="file"
                    {{ $item ? '' : 'required' }}
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-900 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-teal-600"
                >
                <p class="mt-1 text-xs text-slate-500">Maksimal 4 MB. Format JPG, PNG, atau WebP.</p>
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">Keterangan Singkat <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                <textarea id="description" name="description" rows="3" placeholder="Tambahkan cerita atau keterangan lokasi singkat..." class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">{{ old('description', $item?->description) }}</textarea>
            </div>

            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <input id="is_published" name="is_published" type="checkbox" value="1" {{ old('is_published', $item ? $item->is_published : true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-teal-600">
                <label for="is_published" class="cursor-pointer text-sm font-medium text-slate-700">Tampilkan di halaman publik Galeri</label>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a href="{{ route('panel.galeri.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Batal</a>
                <button type="submit" class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-semibold text-white shadow-sm hover:from-blue-800 hover:to-teal-500">
                    {{ $item ? 'Simpan Perubahan' : 'Upload ke Galeri' }}
                </button>
            </div>
        </form>
    </div>
@endsection
