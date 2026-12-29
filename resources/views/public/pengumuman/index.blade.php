@extends('layouts.app')

@section('title', 'Pengumuman')
@section('og_title', 'Pengumuman Resmi — MGMP Informatika & KKA SMK Kab. Mojokerto')
@section('og_description', 'Informasi resmi jadwal rapat, agenda kegiatan, dan pengumuman penting MGMP Informatika & KKA SMK Kabupaten Mojokerto.')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Informasi Resmi</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Pengumuman
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                Jadwal kegiatan, edaran rapat koordinasi, dan pengumuman penting bagi seluruh pengurus serta anggota.
            </p>

            <form method="GET" action="{{ route('pengumuman.index') }}" class="mt-6 flex max-w-xl flex-col gap-2.5 sm:flex-row">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari pengumuman..."
                    class="min-h-[44px] flex-1 rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >
                <button
                    type="submit"
                    class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white transition hover:bg-teal-600"
                >
                    Cari
                </button>
                @if ($search !== '')
                    <a
                        href="{{ route('pengumuman.index') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-4 text-sm font-semibold text-slate-600 hover:bg-slate-100"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($announcements->isEmpty())
            <x-empty-state
                title="Pengumuman Belum Tersedia"
                :description="$search !== '' ? 'Tidak ditemukan pengumuman dengan kata kunci \"' . $search . '\".' : 'Belum ada pengumuman resmi yang dipublikasikan saat ini.'"
                :action-url="$search !== '' ? route('pengumuman.index') : null"
                :action-label="$search !== '' ? 'Lihat Semua Pengumuman' : null"
            />
        @else
            <div class="space-y-4">
                @foreach ($announcements as $item)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-teal-300 hover:shadow-md sm:p-6">
                        <div class="flex flex-wrap items-center gap-2.5 text-xs">
                            <span class="rounded-md bg-teal-50 px-2.5 py-0.5 font-bold text-teal-700 uppercase">
                                Pengumuman
                            </span>
                            <time datetime="{{ $item->created_at->toDateString() }}" class="text-slate-500">
                                {{ $item->created_at->translatedFormat('d F Y') }}
                            </time>
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-500">{{ number_format($item->views_count) }}× dilihat</span>
                        </div>

                        <h2 class="mt-3 text-lg font-bold leading-snug text-slate-900 hover:text-blue-900 sm:text-xl">
                            <a href="{{ route('berita.show', $item->slug) }}">{{ $item->title }}</a>
                        </h2>

                        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 220) }}
                        </p>

                        <a
                            href="{{ route('berita.show', $item->slug) }}"
                            class="mt-4 inline-flex min-h-[44px] items-center gap-1 text-sm font-semibold text-teal-700 hover:text-teal-800"
                        >
                            Baca detail pengumuman &rarr;
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $announcements->links() }}
            </div>
        @endif
    </section>
@endsection
