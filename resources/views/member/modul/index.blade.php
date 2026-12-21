@extends('layouts.member')

@section('title', 'Modul Saya')
@section('heading', 'Modul Ajar Saya')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-600">
            Kelola tautan modul ajar yang Anda kontribusikan ke Bank Modul MGMP.
        </p>
        <a
            href="{{ route('modul-saya.create') }}"
            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500"
        >
            + Tambah Modul
        </a>
    </div>

    @if ($resources->isEmpty())
        <x-empty-state
            title="Belum Ada Modul yang Diajukan"
            description="Bagikan modul ajar, kisi-kisi, atau panduan praktikum terbaik Anda kepada sesama guru Informatika & KKA."
            :action-url="route('modul-saya.create')"
            action-label="Ajukan Modul Pertama"
        />
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach ($resources as $resource)
                <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-md bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-blue-900">
                                {{ $categories[$resource->category]['label'] ?? ucfirst($resource->category) }}
                            </span>
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $resource->status === 'approved' ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $resource->status === 'approved' ? 'Disetujui' : 'Menunggu Moderasi' }}
                            </span>
                        </div>
                        <h2 class="mt-3 text-base font-bold text-slate-900">{{ $resource->title }}</h2>
                        @if ($resource->description)
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $resource->description }}</p>
                        @endif
                        <a href="{{ $resource->gdrive_url }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex text-xs font-semibold text-teal-700 hover:underline">
                            Lihat di Google Drive &nearr;
                        </a>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2.5 border-t border-slate-100 pt-4">
                        <a href="{{ route('modul-saya.edit', $resource) }}" class="flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('modul-saya.destroy', $resource) }}" onsubmit="return confirm('Hapus modul {{ addslashes($resource->title) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-xl border border-rose-200 bg-rose-50 text-sm font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $resources->links() }}
        </div>
    @endif
@endsection
