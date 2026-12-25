@extends('layouts.panel')

@section('title', 'Data Anggota')
@section('heading', 'Data Anggota Terdaftar')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-600">
            Lihat seluruh guru yang telah registrasi (aktif, pending, maupun ditolak), periksa asal SMK, serta buka &amp; cetak <strong>Kartu Anggota</strong> peserta aktif.
        </p>

        @if (auth()->user()->role === 'super_admin')
            <a
                href="{{ route('panel.admin.kelola-pengurus.export', request()->query()) }}"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700"
            >
                Export CSV / Excel
            </a>
        @endif
    </div>

    {{-- Tab Status Ringkas --}}
    <div class="mb-4 flex flex-wrap gap-2">
        <a
            href="{{ route('panel.anggota.index', array_filter(['q' => $search, 'role' => $roleFilter !== 'all' ? $roleFilter : null, 'status' => 'all'])) }}"
            class="inline-flex min-h-[40px] items-center rounded-xl px-4 text-xs font-bold transition {{ $statusFilter === 'all' ? 'bg-blue-900 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
        >
            Semua ({{ $counts['all'] }})
        </a>
        <a
            href="{{ route('panel.anggota.index', array_filter(['q' => $search, 'role' => $roleFilter !== 'all' ? $roleFilter : null, 'status' => 'active'])) }}"
            class="inline-flex min-h-[40px] items-center rounded-xl px-4 text-xs font-bold transition {{ $statusFilter === 'active' ? 'bg-emerald-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
        >
            Aktif ({{ $counts['active'] }})
        </a>
        <a
            href="{{ route('panel.anggota.index', array_filter(['q' => $search, 'role' => $roleFilter !== 'all' ? $roleFilter : null, 'status' => 'pending'])) }}"
            class="inline-flex min-h-[40px] items-center rounded-xl px-4 text-xs font-bold transition {{ $statusFilter === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
        >
            Pending ({{ $counts['pending'] }})
        </a>
        <a
            href="{{ route('panel.anggota.index', array_filter(['q' => $search, 'role' => $roleFilter !== 'all' ? $roleFilter : null, 'status' => 'rejected'])) }}"
            class="inline-flex min-h-[40px] items-center rounded-xl px-4 text-xs font-bold transition {{ $statusFilter === 'rejected' ? 'bg-rose-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
        >
            Ditolak ({{ $counts['rejected'] }})
        </a>
    </div>

    {{-- Bar Pencarian & Filter Peran --}}
    <form method="GET" action="{{ route('panel.anggota.index') }}" class="mb-5 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:grid-cols-12">
        <input type="hidden" name="status" value="{{ $statusFilter }}">
        <div class="sm:col-span-6">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama, email, asal SMK, atau NIP..."
                class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
            >
        </div>
        <div class="sm:col-span-3">
            <select name="role" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none">
                <option value="all" {{ $roleFilter === 'all' ? 'selected' : '' }}>Semua Peran</option>
                <option value="super_admin" {{ $roleFilter === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                <option value="pembina" {{ $roleFilter === 'pembina' ? 'selected' : '' }}>Pembina</option>
                <option value="pengurus" {{ $roleFilter === 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                <option value="anggota" {{ $roleFilter === 'anggota' ? 'selected' : '' }}>Anggota</option>
            </select>
        </div>
        <div class="flex gap-2 sm:col-span-3">
            <button type="submit" class="inline-flex min-h-[44px] flex-1 cursor-pointer items-center justify-center rounded-xl bg-blue-900 px-4 text-sm font-semibold text-white hover:bg-teal-600">
                Cari
            </button>
            @if ($search !== '' || $roleFilter !== 'all' || $statusFilter !== 'all')
                <a href="{{ route('panel.anggota.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-3 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Reset
                </a>
            @endif
        </div>
    </form>

    @if ($members->isEmpty())
        <x-empty-state
            title="Data Anggota Tidak Ditemukan"
            description="Tidak ada guru terdaftar yang sesuai dengan pencarian atau filter Anda."
            :action-url="route('panel.anggota.index')"
            action-label="Tampilkan Semua Anggota"
        />
    @else
        {{-- Tampilan Tabel Desktop (>= md) --}}
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Anggota</th>
                            <th class="px-5 py-3.5">Asal SMK &amp; NIP</th>
                            <th class="px-5 py-3.5">Peran</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Aktivitas</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($members as $member)
                            @php
                                $roleBadge = match ($member->role) {
                                    'super_admin' => 'bg-blue-900 text-white',
                                    'pembina' => 'bg-violet-100 text-violet-800',
                                    'pengurus' => 'bg-teal-50 text-teal-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                                $statusBadge = match ($member->status) {
                                    'active' => 'bg-emerald-50 text-emerald-700',
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    default => 'bg-rose-50 text-rose-700',
                                };
                                $statusLabel = match ($member->status) {
                                    'active' => 'Aktif',
                                    'pending' => 'Pending',
                                    default => 'Ditolak',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($member->avatar)
                                            <img src="{{ asset('storage/' . $member->avatar) }}" alt="" loading="lazy" class="h-10 w-10 shrink-0 rounded-full border border-slate-200 object-cover">
                                        @else
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-900 to-teal-600 text-xs font-bold text-white">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900">{{ $member->name }}</p>
                                            <p class="truncate text-xs text-slate-500">{{ $member->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-slate-800">{{ $member->school_name ?: '-' }}</p>
                                    <p class="font-mono text-xs text-slate-500">NIP: {{ $member->nip ?: '-' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $roleBadge }}">
                                        {{ str_replace('_', ' ', ucfirst($member->role)) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $statusBadge }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500">
                                    <p><strong class="text-slate-700">{{ $member->resources_count }}</strong> modul</p>
                                    <p><strong class="text-slate-700">{{ $member->event_attendances_count }}</strong> hadir</p>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    @if ($member->status === 'active')
                                        <a
                                            href="{{ route('panel.anggota.kartu', $member) }}"
                                            class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-3.5 text-xs font-semibold text-white shadow-xs transition hover:from-blue-800 hover:to-teal-500"
                                        >
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                                            Lihat Kartu
                                        </a>
                                    @elseif ($member->status === 'pending')
                                        <a
                                            href="{{ route('panel.verifikasi-user.index') }}"
                                            class="inline-flex min-h-[38px] items-center rounded-xl bg-amber-50 px-3.5 text-xs font-semibold text-amber-800 ring-1 ring-amber-200 hover:bg-amber-100"
                                        >
                                            Verifikasi
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">Non-aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tampilan Card Mobile (< md) --}}
        <div class="space-y-4 md:hidden">
            @foreach ($members as $member)
                @php
                    $roleBadge = match ($member->role) {
                        'super_admin' => 'bg-blue-900 text-white',
                        'pembina' => 'bg-violet-100 text-violet-800',
                        'pengurus' => 'bg-teal-50 text-teal-700',
                        default => 'bg-slate-100 text-slate-700',
                    };
                    $statusBadge = match ($member->status) {
                        'active' => 'bg-emerald-50 text-emerald-700',
                        'pending' => 'bg-amber-50 text-amber-700',
                        default => 'bg-rose-50 text-rose-700',
                    };
                    $statusLabel = match ($member->status) {
                        'active' => 'Aktif',
                        'pending' => 'Pending',
                        default => 'Ditolak',
                    };
                @endphp
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div class="flex items-start gap-3">
                        @if ($member->avatar)
                            <img src="{{ asset('storage/' . $member->avatar) }}" alt="" loading="lazy" class="h-12 w-12 shrink-0 rounded-full border border-slate-200 object-cover">
                        @else
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-900 to-teal-600 text-sm font-bold text-white">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate text-sm font-bold text-slate-900">{{ $member->name }}</h2>
                            <p class="truncate text-xs text-slate-500">{{ $member->email }}</p>
                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $roleBadge }}">
                                    {{ str_replace('_', ' ', ucfirst($member->role)) }}
                                </span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $statusBadge }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <dl class="mt-4 space-y-1 border-t border-slate-100 pt-3 text-xs">
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Asal SMK</dt>
                            <dd class="text-right font-medium text-slate-800">{{ $member->school_name ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">NIP</dt>
                            <dd class="font-mono text-slate-700">{{ $member->nip ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Aktivitas</dt>
                            <dd class="text-slate-700">{{ $member->resources_count }} modul &bull; {{ $member->event_attendances_count }} hadir</dd>
                        </div>
                    </dl>

                    @if ($member->status === 'active')
                        <a
                            href="{{ route('panel.anggota.kartu', $member) }}"
                            class="mt-4 flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 text-sm font-semibold text-white"
                        >
                            Lihat Kartu Anggota
                        </a>
                    @elseif ($member->status === 'pending')
                        <a
                            href="{{ route('panel.verifikasi-user.index') }}"
                            class="mt-4 flex min-h-[44px] w-full items-center justify-center rounded-xl bg-amber-50 text-sm font-semibold text-amber-800 ring-1 ring-amber-200"
                        >
                            Tinjau / Verifikasi Akun
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $members->links() }}
        </div>
    @endif
@endsection
