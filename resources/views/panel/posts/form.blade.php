@extends('layouts.panel')

@section('title', ($post ? 'Edit ' : 'Tambah ') . $label)
@section('heading', ($post ? 'Edit ' : 'Tambah ') . $label)

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route($routePrefix . '.index') }}" class="mb-4 inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 hover:text-teal-700">
            &larr; Kembali ke daftar {{ strtolower($label) }}
        </a>

        <form
            method="POST"
            action="{{ $post ? route($routePrefix . '.update', $post) : route($routePrefix . '.store') }}"
            enctype="multipart/form-data"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8"
        >
            @csrf
            @if ($post)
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
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Judul {{ $label }} <span class="text-rose-500">*</span>
                </label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    required
                    value="{{ old('title', $post?->title) }}"
                    placeholder="Masukkan judul yang jelas dan informatif"
                    class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >
                <p class="mt-1 text-xs text-slate-400">Slug URL akan dibuat otomatis dari judul.</p>
            </div>

            <div>
                <label for="thumbnail" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Gambar Thumbnail <span class="text-xs font-normal text-slate-400">(opsional)</span>
                </label>
                @if ($post?->thumbnail)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="Thumbnail saat ini" class="h-36 w-auto rounded-xl border border-slate-200 object-cover">
                    </div>
                @endif
                <input
                    id="thumbnail"
                    name="thumbnail"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-900 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-teal-600"
                >
                <p class="mt-1 text-xs text-slate-500">
                    Maksimal 2 MB. Format JPG, PNG, atau <strong>WebP (direkomendasikan agar ringan saat dimuat)</strong>.
                </p>
            </div>

            <div>
                <label for="content" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Isi {{ $label }} <span class="text-rose-500">*</span>
                </label>
                <textarea
                    id="content"
                    name="content"
                    rows="10"
                    required
                    placeholder="Tuliskan isi lengkap {{ strtolower($label) }} di sini..."
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm leading-relaxed text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >{{ old('content', $post?->content) }}</textarea>
            </div>

            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <input
                    id="is_published"
                    name="is_published"
                    type="checkbox"
                    value="1"
                    {{ old('is_published', $post ? $post->is_published : true) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                >
                <label for="is_published" class="cursor-pointer text-sm font-medium text-slate-700">
                    Publikasikan sekarang (tampilkan di halaman publik)
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a
                    href="{{ route($routePrefix . '.index') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500"
                >
                    {{ $post ? 'Simpan Perubahan' : 'Publikasikan ' . $label }}
                </button>
            </div>
        </form>
    </div>
@endsection
