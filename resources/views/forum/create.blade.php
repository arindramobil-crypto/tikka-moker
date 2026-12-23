@extends('layouts.app')

@section('title', 'Buat Topik Diskusi')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('forum.index') }}" class="mb-5 inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 hover:text-teal-700">
            &larr; Kembali ke Forum Diskusi
        </a>

        <form method="POST" action="{{ route('forum.store') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf

            <div>
                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Buat Topik Diskusi Baru</h1>
                <p class="mt-1 text-sm text-slate-500">Tuliskan pertanyaan atau bahan diskusi secara jelas agar mudah dijawab rekan guru.</p>
            </div>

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
                <label for="category" class="mb-1.5 block text-sm font-semibold text-slate-700">Kategori <span class="text-rose-500">*</span></label>
                <select id="category" name="category" required class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">
                    @foreach ($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">Judul Topik / Pertanyaan <span class="text-rose-500">*</span></label>
                <input id="title" name="title" type="text" required value="{{ old('title') }}" placeholder="Contoh: Rekomendasi project AI sederhana untuk kelas X SMK?" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none">
            </div>

            <div>
                <label for="body" class="mb-1.5 block text-sm font-semibold text-slate-700">Isi Diskusi / Pertanyaan <span class="text-rose-500">*</span></label>
                <textarea id="body" name="body" rows="7" required placeholder="Jelaskan konteks, kendala yang dihadapi, atau pengalaman yang ingin dibagikan..." class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm leading-relaxed focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none">{{ old('body') }}</textarea>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a href="{{ route('forum.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Batal</a>
                <button type="submit" class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-semibold text-white shadow-sm hover:from-blue-800 hover:to-teal-500">
                    Publikasikan Topik
                </button>
            </div>
        </form>
    </div>
@endsection
