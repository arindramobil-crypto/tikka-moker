@extends('layouts.panel')

@section('title', 'Galeri Kegiatan')
@section('heading', 'Kelola Galeri Kegiatan')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-600">Unggah dan kelola dokumentasi foto kegiatan MGMP yang tampil di halaman publik Galeri.</p>
        <a
            href="{{ route('panel.galeri.create') }}"
            class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-semibold text-white shadow-sm hover:from-blue-800 hover:to-teal-500"
        >
            + Upload Foto
        </a>
    </div>

    @if ($items->isEmpty())
        <x-empty-state
            title="Belum Ada Foto Galeri"
            description="Mulai unggah dokumentasi workshop, rapat koordinasi, atau pelatihan pertama Anda."
            :action-url="route('panel.galeri.create')"
            action-label="Upload Foto Pertama"
        />
    @else
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($items as $item)
                <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                    <div class="aspect-[4/3] w-full overflow-hidden bg-slate-100">
                        <img
                            src="{{ asset('storage/' . $item->image_path) }}"
                            alt="{{ $item->title }}"
                            loading="lazy"
                            class="h-full w-full object-cover"
                        >
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex items-center justify-between gap-2 text-[11px]">
                            <span class="rounded-md bg-teal-50 px-2 py-0.5 font-bold text-teal-700">
                                {{ $categories[$item->category] ?? ucfirst($item->category) }}
                            </span>
                            <span class="rounded-full px-2 py-0.5 font-bold {{ $item->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $item->is_published ? 'Tampil' : 'Draf' }}
                            </span>
                        </div>
                        <h2 class="mt-2 line-clamp-2 text-sm font-bold text-slate-900">{{ $item->title }}</h2>
                        <p class="mt-1 text-xs text-slate-400">
                            {{ $item->event_date?->translatedFormat('d M Y') ?? $item->created_at?->translatedFormat('d M Y') }}
                        </p>

                        <div class="mt-auto grid grid-cols-2 gap-2 pt-4">
                            <a href="{{ route('panel.galeri.edit', $item) }}" class="flex min-h-[40px] items-center justify-center rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('panel.galeri.destroy', $item) }}" onsubmit="return confirm('Hapus foto {{ addslashes($item->title) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex min-h-[40px] w-full cursor-pointer items-center justify-center rounded-xl border border-rose-200 bg-rose-50 text-xs font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $items->links() }}
        </div>
    @endif
@endsection
