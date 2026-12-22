@extends('layouts.panel')

@section('title', 'Log Aktivitas')
@section('heading', 'Log Aktivitas Sistem')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-600">
            Riwayat aksi pengguna dan pengurus MGMP beserta waktu pelaksanaan.
        </p>

        <form method="GET" action="{{ route('panel.admin.log-aktivitas') }}" class="flex w-full gap-2 sm:max-w-sm">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari aksi atau nama pelaku..."
                class="min-h-[44px] flex-1 rounded-xl border border-slate-300 bg-white px-4 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:outline-none"
            >
            <button type="submit" class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-blue-900 px-4 text-sm font-semibold text-white hover:bg-teal-600">
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ route('panel.admin.log-aktivitas') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Reset
                </a>
            @endif
        </form>
    </div>

    @if ($logs->isEmpty())
        <x-empty-state
            title="Belum Ada Log Aktivitas"
            description="Setiap aktivitas penting akan otomatis tercatat di halaman ini."
        />
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <ul class="divide-y divide-slate-100">
                @foreach ($logs as $log)
                    <li class="flex flex-col gap-1 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="text-sm text-slate-800">
                                <span class="font-bold text-slate-900">{{ $log->user->name ?? 'Sistem' }}</span>
                                @if ($log->user)
                                    <span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600 uppercase">
                                        {{ str_replace('_', ' ', $log->user->role) }}
                                    </span>
                                @endif
                            </p>
                            <p class="mt-0.5 text-sm text-slate-600">{{ $log->action }}</p>
                        </div>
                        <time datetime="{{ $log->created_at?->toIso8601String() }}" class="shrink-0 text-xs font-medium text-slate-400">
                            {{ $log->created_at?->translatedFormat('d M Y, H:i') }}
                        </time>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-6">
            {{ $logs->links() }}
        </div>
    @endif
@endsection
