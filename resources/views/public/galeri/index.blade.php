@extends('layouts.app')

@section('title', 'Galeri Kegiatan')
@section('og_title', 'Galeri Kegiatan — MGMP Informatika & KKA SMK Kab. Mojokerto')
@section('og_description', 'Dokumentasi foto workshop, rapat koordinasi, pelatihan, dan kegiatan MGMP Informatika & KKA SMK Kabupaten Mojokerto.')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Dokumentasi</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Galeri Kegiatan
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                Momen kolaborasi, workshop, rapat koordinasi, dan praktik baik guru Informatika &amp; KKA SMK se-Kabupaten Mojokerto.
            </p>

            {{-- Filter Kategori --}}
            <div class="mt-6 flex flex-wrap gap-2">
                <a
                    href="{{ route('galeri.index') }}"
                    class="inline-flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold transition {{ $selectedCategory === '' ? 'bg-blue-900 text-white shadow-sm' : 'border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $key => $label)
                    <a
                        href="{{ route('galeri.index', ['kategori' => $key]) }}"
                        class="inline-flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold transition {{ $selectedCategory === $key ? 'bg-teal-600 text-white shadow-sm' : 'border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($items->isEmpty())
            <x-empty-state
                title="Belum Ada Dokumentasi"
                description="Foto dokumentasi kegiatan MGMP akan tampil di galeri ini setelah diunggah pengurus."
                :action-url="$selectedCategory !== '' ? route('galeri.index') : null"
                :action-label="$selectedCategory !== '' ? 'Lihat Semua Foto' : null"
            />
        @else
            @php
                $lightboxItems = $items->map(fn ($it) => [
                    'src' => asset('storage/' . $it->image_path),
                    'title' => $it->title,
                    'category' => $categories[$it->category] ?? ucfirst($it->category),
                    'date' => $it->event_date?->translatedFormat('d F Y') ?? $it->created_at?->translatedFormat('d F Y'),
                    'description' => $it->description ?? '',
                ])->values()->all();
            @endphp

            <div
                x-data="{
                    open: false,
                    idx: 0,
                    photos: @js($lightboxItems),
                    show(i) { this.idx = i; this.open = true; },
                    next() { this.idx = (this.idx + 1) % this.photos.length; },
                    prev() { this.idx = (this.idx - 1 + this.photos.length) % this.photos.length; },
                }"
                @keydown.escape.window="open = false"
                @keydown.arrow-right.window="if (open) next()"
                @keydown.arrow-left.window="if (open) prev()"
            >
                <div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
                    @foreach ($items as $i => $item)
                        <button
                            type="button"
                            @click="show({{ $i }})"
                            class="group relative flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white text-left shadow-xs transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-lg"
                        >
                            <div class="aspect-[4/3] w-full overflow-hidden bg-slate-100">
                                <img
                                    src="{{ asset('storage/' . $item->image_path) }}"
                                    alt="{{ $item->title }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                >
                            </div>
                            <div class="p-3 sm:p-4">
                                <span class="rounded-md bg-teal-50 px-2 py-0.5 text-[10px] font-bold text-teal-700 uppercase">
                                    {{ $categories[$item->category] ?? ucfirst($item->category) }}
                                </span>
                                <h2 class="mt-1.5 line-clamp-2 text-xs font-bold leading-snug text-slate-900 sm:text-sm">
                                    {{ $item->title }}
                                </h2>
                                <p class="mt-1 text-[11px] text-slate-400">
                                    {{ $item->event_date?->translatedFormat('d M Y') ?? $item->created_at?->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Lightbox Modal Interaktif --}}
                <div
                    x-show="open"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 p-4 backdrop-blur-sm"
                    @click.self="open = false"
                >
                    <button
                        type="button"
                        @click="open = false"
                        aria-label="Tutup"
                        class="absolute top-4 right-4 flex h-11 w-11 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/25"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>

                    <button
                        type="button"
                        x-show="photos.length > 1"
                        @click="prev()"
                        aria-label="Foto sebelumnya"
                        class="absolute left-3 flex h-11 w-11 cursor-pointer items-center justify-center rounded-full bg-white/15 text-white hover:bg-white/30 sm:left-6"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"></path></svg>
                    </button>

                    <div class="max-h-[90vh] w-full max-w-4xl overflow-hidden rounded-2xl bg-slate-900 shadow-2xl">
                        <template x-if="photos[idx]">
                            <div>
                                <div class="flex max-h-[68vh] items-center justify-center bg-black">
                                    <img :src="photos[idx].src" :alt="photos[idx].title" class="max-h-[68vh] w-auto object-contain">
                                </div>
                                <div class="p-4 text-white sm:p-5">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="rounded bg-teal-500/20 px-2 py-0.5 font-bold text-teal-300" x-text="photos[idx].category"></span>
                                        <span class="text-slate-400" x-text="photos[idx].date"></span>
                                        <span class="ml-auto text-slate-400" x-text="(idx + 1) + ' / ' + photos.length"></span>
                                    </div>
                                    <h3 class="mt-2 text-base font-bold sm:text-lg" x-text="photos[idx].title"></h3>
                                    <p x-show="photos[idx].description" class="mt-1 text-sm text-slate-300" x-text="photos[idx].description"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    <button
                        type="button"
                        x-show="photos.length > 1"
                        @click="next()"
                        aria-label="Foto berikutnya"
                        class="absolute right-3 flex h-11 w-11 cursor-pointer items-center justify-center rounded-full bg-white/15 text-white hover:bg-white/30 sm:right-6"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"></path></svg>
                    </button>
                </div>
            </div>

            <div class="mt-10">
                {{ $items->links() }}
            </div>
        @endif
    </section>
@endsection
