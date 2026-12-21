@extends('layouts.panel')

@section('title', 'Kelola ' . $label)
@section('heading', 'Kelola ' . $label)

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-600">
            Kelola publikasi {{ strtolower($label) }} resmi MGMP Informatika &amp; KKA SMK Kabupaten Mojokerto.
        </p>
        <a
            href="{{ route($routePrefix . '.create') }}"
            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Tambah {{ $label }}
        </a>
    </div>

    @if ($posts->isEmpty())
        <x-empty-state
            :title="'Belum Ada ' . $label"
            :description="'Mulai publikasikan ' . strtolower($label) . ' pertama Anda agar tampil di halaman publik.'"
            :action-url="route($routePrefix . '.create')"
            :action-label="'Buat ' . $label . ' Baru'"
        />
    @else
        {{-- Desktop Table --}}
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Judul</th>
                            <th class="px-5 py-3.5">Penulis</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($posts as $post)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($post->thumbnail)
                                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="" loading="lazy" class="h-11 w-16 shrink-0 rounded-lg object-cover">
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900">{{ $post->title }}</p>
                                            <p class="truncate text-xs text-slate-400">/{{ $post->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $post->user->name ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    @if ($post->is_published)
                                        <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-bold text-teal-700">Terbit</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">Draf</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500">{{ $post->created_at?->translatedFormat('d M Y') }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route($routePrefix . '.edit', $post) }}" class="inline-flex min-h-[38px] items-center rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route($routePrefix . '.destroy', $post) }}" onsubmit="return confirm('Hapus {{ addslashes($post->title) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl border border-rose-200 bg-rose-50 px-3 text-xs font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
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

        {{-- Mobile Cards --}}
        <div class="space-y-4 md:hidden">
            @foreach ($posts as $post)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                    <div class="flex items-start justify-between gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $post->is_published ? 'bg-teal-50 text-teal-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $post->is_published ? 'Terbit' : 'Draf' }}
                        </span>
                        <span class="text-xs text-slate-400">{{ $post->created_at?->translatedFormat('d M Y') }}</span>
                    </div>
                    <h2 class="mt-2.5 text-base font-bold leading-snug text-slate-900">{{ $post->title }}</h2>
                    <p class="mt-1 text-xs text-slate-500">Oleh {{ $post->user->name ?? '-' }}</p>
                    <div class="mt-4 grid grid-cols-2 gap-2.5">
                        <a href="{{ route($routePrefix . '.edit', $post) }}" class="flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">
                            Edit
                        </a>
                        <form method="POST" action="{{ route($routePrefix . '.destroy', $post) }}" onsubmit="return confirm('Hapus {{ addslashes($post->title) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-xl border border-rose-200 bg-rose-50 text-sm font-semibold text-rose-700">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    @endif
@endsection
