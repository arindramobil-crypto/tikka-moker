@extends('layouts.app')

@section('title', 'Berita Kegiatan')
@section('og_title', 'Berita Kegiatan — MGMP Informatika & KKA SMK Kab. Mojokerto')
@section('og_description', 'Kumpulan berita, dokumentasi workshop, dan praktik baik guru Informatika & KKA SMK Kabupaten Mojokerto.')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Publikasi</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Berita Kegiatan
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                Liputan kegiatan workshop, rapat koordinasi, dan berbagi praktik baik guru Informatika &amp; KKA SMK se-Kabupaten Mojokerto.
            </p>

            <form method="GET" action="{{ route('berita.index') }}" class="mt-6 flex max-w-xl flex-col gap-2.5 sm:flex-row">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul atau isi berita..."
                    class="min-h-[44px] flex-1 rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >
                <button
                    type="submit"
                    class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white transition hover:bg-teal-600"
                >
                    Cari Berita
                </button>
                @if ($search !== '')
                    <a
                        href="{{ route('berita.index') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-4 text-sm font-semibold text-slate-600 hover:bg-slate-100"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($posts->isEmpty())
            <x-empty-state
                title="Berita Tidak Ditemukan"
                :description="$search !== '' ? 'Tidak ada berita yang cocok dengan kata kunci \"' . $search . '\".' : 'Belum ada berita yang dipublikasikan saat ini.'"
                :action-url="$search !== '' ? route('berita.index') : null"
                :action-label="$search !== '' ? 'Lihat Semua Berita' : null"
            />
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-slate-900/5">
                        <a href="{{ route('berita.show', $post->slug) }}" class="relative block aspect-[16/9] overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-teal-700">
                            @if ($post->thumbnail)
                                <img
                                    src="{{ asset('storage/' . $post->thumbnail) }}"
                                    alt="{{ $post->title }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                >
                            @else
                                <div class="flex h-full w-full items-center justify-center p-6">
                                    <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-cyan-200">
                                        Berita MGMP
                                    </span>
                                </div>
                            @endif
                        </a>

                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <time datetime="{{ $post->created_at->toDateString() }}">
                                    {{ $post->created_at->translatedFormat('d M Y') }}
                                </time>
                                <span>&bull;</span>
                                <span class="truncate">{{ $post->user->name ?? 'Pengurus MGMP' }}</span>
                            </div>

                            <h2 class="mt-2 line-clamp-2 text-lg font-bold leading-snug text-slate-900 group-hover:text-blue-900">
                                <a href="{{ route('berita.show', $post->slug) }}">{{ $post->title }}</a>
                            </h2>

                            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 130) }}
                            </p>

                            <a href="{{ route('berita.show', $post->slug) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-teal-700 hover:text-teal-800">
                                Baca selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
@endsection
