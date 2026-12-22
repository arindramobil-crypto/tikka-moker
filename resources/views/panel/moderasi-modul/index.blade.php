@extends('layouts.panel')

@section('title', 'Moderasi Modul')
@section('heading', 'Moderasi Bank Modul')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('panel.moderasi-modul.index', ['status' => 'pending']) }}"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl px-4 text-sm font-semibold transition {{ $statusFilter === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                Menunggu ({{ $counts['pending'] }})
            </a>
            <a
                href="{{ route('panel.moderasi-modul.index', ['status' => 'approved']) }}"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl px-4 text-sm font-semibold transition {{ $statusFilter === 'approved' ? 'bg-teal-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                Disetujui ({{ $counts['approved'] }})
            </a>
            <a
                href="{{ route('panel.moderasi-modul.index', ['status' => 'all']) }}"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl px-4 text-sm font-semibold transition {{ $statusFilter === 'all' ? 'bg-blue-900 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
            >
                Semua ({{ $counts['all'] }})
            </a>
        </div>

        <a
            href="{{ route('panel.moderasi-modul.create') }}"
            class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Upload Modul Baru
        </a>
    </div>

    @if ($resources->isEmpty())
        <x-empty-state
            title="Tidak Ada Modul pada Filter Ini"
            description="Belum ada modul ajar yang sesuai dengan status yang dipilih."
        />
    @else
        {{-- Desktop Table --}}
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Judul Modul</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Pengunggah</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($resources as $resource)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">{{ $resource->title }}</p>
                                    <a href="{{ $resource->gdrive_url }}" target="_blank" rel="noopener noreferrer" class="mt-0.5 inline-flex items-center gap-1 text-xs font-medium text-teal-700 hover:underline">
                                        Buka Google Drive &nearr;
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-900">
                                        {{ $categories[$resource->category]['label'] ?? ucfirst($resource->category) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-slate-800">{{ $resource->user->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $resource->user->school_name ?? '' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($resource->status === 'approved')
                                        <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-bold text-teal-700">Disetujui</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700">Pending</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($resource->status === 'pending')
                                            <form method="POST" action="{{ route('panel.moderasi-modul.update', $resource) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl bg-teal-600 px-3.5 text-xs font-semibold text-white hover:bg-teal-700">
                                                    Setujui
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('panel.moderasi-modul.edit', $resource) }}" class="inline-flex min-h-[38px] items-center rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('panel.moderasi-modul.destroy', $resource) }}" onsubmit="return confirm('Hapus modul {{ addslashes($resource->title) }}?')">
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
            @foreach ($resources as $resource)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-md bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-blue-900">
                            {{ $categories[$resource->category]['label'] ?? ucfirst($resource->category) }}
                        </span>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $resource->status === 'approved' ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $resource->status === 'approved' ? 'Disetujui' : 'Pending' }}
                        </span>
                    </div>
                    <h2 class="mt-2.5 text-base font-bold text-slate-900">{{ $resource->title }}</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Oleh {{ $resource->user->name ?? '-' }} {{ $resource->user?->school_name ? '(' . $resource->user->school_name . ')' : '' }}
                    </p>
                    <a href="{{ $resource->gdrive_url }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex min-h-[40px] items-center text-xs font-semibold text-teal-700 hover:underline">
                        Cek tautan Google Drive &nearr;
                    </a>

                    <div class="mt-3 grid {{ $resource->status === 'pending' ? 'grid-cols-3' : 'grid-cols-2' }} gap-2">
                        @if ($resource->status === 'pending')
                            <form method="POST" action="{{ route('panel.moderasi-modul.update', $resource) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-xl bg-teal-600 text-xs font-semibold text-white">
                                    Setujui
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('panel.moderasi-modul.edit', $resource) }}" class="flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('panel.moderasi-modul.destroy', $resource) }}" onsubmit="return confirm('Hapus modul {{ addslashes($resource->title) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-xl border border-rose-200 bg-rose-50 text-xs font-semibold text-rose-700">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $resources->links() }}
        </div>
    @endif
@endsection
