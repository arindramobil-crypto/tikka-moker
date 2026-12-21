@extends('layouts.app')

@section('title', 'Bank Modul Ajar')
@section('og_title', 'Bank Modul Ajar — MGMP Informatika & KKA SMK Kab. Mojokerto')
@section('og_description', 'Koleksi terkurasi modul ajar Informatika, KKA (Koding & AI), kisi-kisi soal, dan media lab yang siap diakses melalui Google Drive.')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Repositori Perangkat Ajar</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Bank Modul
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                Temukan perangkat ajar Informatika, panduan KKA, kisi-kisi penilaian, serta SOP media laboratorium yang telah disetujui pengurus.
            </p>

            {{-- Filter Kategori + Pencarian --}}
            <form method="GET" action="{{ route('bank-modul.index') }}" class="mt-6 space-y-4">
                <div class="flex flex-wrap gap-2">
                    <a
                        href="{{ route('bank-modul.index', $search !== '' ? ['q' => $search] : []) }}"
                        class="inline-flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold transition {{ $selectedCategory === '' ? 'bg-blue-900 text-white shadow-sm' : 'border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100' }}"
                    >
                        Semua Kategori
                    </a>
                    @foreach ($categories as $key => $cat)
                        <a
                            href="{{ route('bank-modul.index', array_filter(['kategori' => $key, 'q' => $search])) }}"
                            class="inline-flex min-h-[44px] items-center rounded-xl px-4 text-sm font-semibold transition {{ $selectedCategory === $key ? 'bg-teal-600 text-white shadow-sm' : 'border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100' }}"
                        >
                            {{ $cat['label'] }}
                        </a>
                    @endforeach
                </div>

                @if ($selectedCategory !== '')
                    <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                @endif

                <div class="flex max-w-xl flex-col gap-2.5 sm:flex-row">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul atau deskripsi modul..."
                        class="min-h-[44px] flex-1 rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white transition hover:bg-teal-600"
                    >
                        Cari Modul
                    </button>
                    @if ($search !== '' || $selectedCategory !== '')
                        <a
                            href="{{ route('bank-modul.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-4 text-sm font-semibold text-slate-600 hover:bg-slate-100"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($resources->isEmpty())
            <x-empty-state
                title="Modul Belum Tersedia"
                description="Belum ada perangkat ajar yang sesuai dengan filter atau pencarian Anda saat ini."
                :action-url="($search !== '' || $selectedCategory !== '') ? route('bank-modul.index') : null"
                :action-label="($search !== '' || $selectedCategory !== '') ? 'Tampilkan Semua Modul' : null"
            />
        @else
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($resources as $resource)
                    @php
                        $catLabel = $categories[$resource->category]['label'] ?? ucfirst($resource->category);
                        $badgeColor = match ($resource->category) {
                            'informatika' => 'bg-blue-50 text-blue-900',
                            'kka' => 'bg-cyan-50 text-cyan-800',
                            'kisi_kisi' => 'bg-teal-50 text-teal-800',
                            'media_lab' => 'bg-indigo-50 text-indigo-800',
                            default => 'bg-slate-100 text-slate-700',
                        };
                    @endphp
                    <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-lg hover:shadow-slate-900/5">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-md px-2.5 py-1 text-xs font-bold {{ $badgeColor }}">
                                    {{ $catLabel }}
                                </span>
                                <span class="text-xs text-slate-400">
                                    {{ $resource->created_at->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <h2 class="mt-3 text-base font-bold leading-snug text-slate-900">
                                {{ $resource->title }}
                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                {{ $resource->description ?: 'Perangkat ajar terkurasi oleh pengurus MGMP.' }}
                            </p>
                        </div>

                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <p class="mb-3 truncate text-xs text-slate-500">
                                Kontributor: <span class="font-semibold text-slate-700">{{ $resource->user->name ?? 'Anggota MGMP' }}</span>
                                @if ($resource->user?->school_name)
                                    &bull; {{ $resource->user->school_name }}
                                @endif
                            </p>

                            <a
                                href="{{ $resource->gdrive_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-4 text-sm font-semibold text-white transition hover:from-blue-800 hover:to-teal-500"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                    <polyline points="15 3 21 3 21 9"></polyline>
                                    <line x1="10" y1="14" x2="21" y2="3"></line>
                                </svg>
                                Buka di Google Drive
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $resources->links() }}
            </div>
        @endif
    </section>
@endsection
