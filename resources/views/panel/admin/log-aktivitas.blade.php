@extends('layouts.panel')

@section('title', 'Log Aktivitas')
@section('heading', 'Log Aktivitas Sistem')

@section('content')
    <p class="mb-5 text-sm text-slate-600">
        Riwayat aksi pengguna dan pengurus MGMP beserta waktu pelaksanaan.
    </p>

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
