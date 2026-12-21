@extends('layouts.panel')

@section('title', 'Verifikasi User')
@section('heading', 'Verifikasi Anggota Baru')

@section('content')
    <div class="mb-5">
        <p class="text-sm text-slate-600">
            Tinjau pendaftaran guru baru sebelum mengaktifkan akses mereka ke Dashboard Anggota dan pengajuan Bank Modul.
        </p>
    </div>

    @if ($pendingUsers->isEmpty())
        <x-empty-state
            title="Tidak Ada Akun Menunggu Verifikasi"
            description="Saat ini seluruh pendaftar baru telah diproses."
        />
    @else
        {{-- Tampilan Tabel Desktop (>= md) --}}
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Nama &amp; Email</th>
                            <th class="px-5 py-3.5">Asal SMK</th>
                            <th class="px-5 py-3.5">NIP</th>
                            <th class="px-5 py-3.5">Tanggal Daftar</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($pendingUsers as $user)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                </td>
                                <td class="px-5 py-4 text-slate-700">{{ $user->school_name ?: '-' }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $user->nip ?: '-' }}</td>
                                <td class="px-5 py-4 text-xs text-slate-500">
                                    {{ $user->created_at?->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('panel.verifikasi-user.update', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="approve">
                                            <button
                                                type="submit"
                                                class="inline-flex min-h-[40px] cursor-pointer items-center gap-1.5 rounded-xl bg-teal-600 px-3.5 text-xs font-semibold text-white transition hover:bg-teal-700"
                                            >
                                                Approve
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('panel.verifikasi-user.update', $user) }}" onsubmit="return confirm('Tolak pendaftaran akun {{ addslashes($user->name) }}?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="reject">
                                            <button
                                                type="submit"
                                                class="inline-flex min-h-[40px] cursor-pointer items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white"
                                            >
                                                Reject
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

        {{-- Tampilan Tumpukan Card Mobile (< md) --}}
        <div class="space-y-4 md:hidden">
            @foreach ($pendingUsers as $user)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="text-base font-bold text-slate-900">{{ $user->name }}</h2>
                            <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700">
                            Pending
                        </span>
                    </div>

                    <dl class="mt-4 space-y-1.5 border-t border-slate-100 pt-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-slate-500">Asal SMK</dt>
                            <dd class="text-right font-medium text-slate-800">{{ $user->school_name ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-slate-500">NIP</dt>
                            <dd class="text-right font-medium text-slate-800">{{ $user->nip ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-slate-500">Daftar</dt>
                            <dd class="text-right text-xs text-slate-600">{{ $user->created_at?->translatedFormat('d M Y, H:i') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 grid grid-cols-2 gap-2.5">
                        <form method="POST" action="{{ route('panel.verifikasi-user.update', $user) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="approve">
                            <button
                                type="submit"
                                class="flex min-h-[46px] w-full cursor-pointer items-center justify-center rounded-xl bg-teal-600 px-4 text-sm font-semibold text-white transition active:scale-[0.99]"
                            >
                                Approve
                            </button>
                        </form>
                        <form method="POST" action="{{ route('panel.verifikasi-user.update', $user) }}" onsubmit="return confirm('Tolak pendaftaran akun {{ addslashes($user->name) }}?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="reject">
                            <button
                                type="submit"
                                class="flex min-h-[46px] w-full cursor-pointer items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-4 text-sm font-semibold text-rose-700 transition active:scale-[0.99]"
                            >
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $pendingUsers->links() }}
        </div>
    @endif
@endsection
