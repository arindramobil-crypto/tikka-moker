@extends('layouts.panel')

@section('title', 'Kelola Pengurus')
@section('heading', 'Kelola Pengurus & Anggota Aktif')

@section('content')
    <p class="mb-5 text-sm text-slate-600">
        Kelola seluruh akun aktif. Anda dapat menaikkan peran <strong>anggota</strong> menjadi <strong>pengurus</strong>, menurunkan kembali ke anggota, atau menghapus akun (akun Super Admin sendiri dilindungi).
    </p>

    {{-- Desktop Table --}}
    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs md:block">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold tracking-wider text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Nama &amp; Email</th>
                        <th class="px-5 py-3.5">Asal SMK</th>
                        <th class="px-5 py-3.5">Peran</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        @php
                            $isSelf = $user->id === auth()->id();
                            $badge = match ($user->role) {
                                'super_admin' => 'bg-blue-900 text-white',
                                'pengurus' => 'bg-teal-50 text-teal-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">
                                    {{ $user->name }}
                                    @if ($isSelf)
                                        <span class="ml-1.5 rounded bg-cyan-50 px-1.5 py-0.5 text-[10px] font-bold text-cyan-700">Anda</span>
                                    @endif
                                </p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $user->school_name ?: '-' }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $badge }}">
                                    {{ str_replace('_', ' ', ucfirst($user->role)) }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($user->role === 'anggota')
                                        <form method="POST" action="{{ route('panel.admin.kelola-pengurus.role', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="pengurus">
                                            <button type="submit" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl bg-teal-600 px-3 text-xs font-semibold text-white hover:bg-teal-700">
                                                Jadikan Pengurus
                                            </button>
                                        </form>
                                    @elseif ($user->role === 'pengurus')
                                        <form method="POST" action="{{ route('panel.admin.kelola-pengurus.role', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="anggota">
                                            <button type="submit" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl border border-slate-300 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                                Turunkan ke Anggota
                                            </button>
                                        </form>
                                    @endif

                                    @if (! $isSelf)
                                        <form method="POST" action="{{ route('panel.admin.kelola-pengurus.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }} secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl border border-rose-200 bg-rose-50 px-3 text-xs font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Dilindungi</span>
                                    @endif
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
        @foreach ($users as $user)
            @php
                $isSelf = $user->id === auth()->id();
                $badge = match ($user->role) {
                    'super_admin' => 'bg-blue-900 text-white',
                    'pengurus' => 'bg-teal-50 text-teal-700',
                    default => 'bg-slate-100 text-slate-700',
                };
            @endphp
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <h2 class="text-base font-bold text-slate-900">{{ $user->name }}</h2>
                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $badge }}">
                        {{ str_replace('_', ' ', ucfirst($user->role)) }}
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-600">{{ $user->school_name ?: '-' }}</p>

                @if (! $isSelf)
                    <div class="mt-4 grid grid-cols-1 gap-2">
                        @if ($user->role === 'anggota')
                            <form method="POST" action="{{ route('panel.admin.kelola-pengurus.role', $user) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="role" value="pengurus">
                                <button type="submit" class="flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-xl bg-teal-600 text-sm font-semibold text-white">
                                    Jadikan Pengurus
                                </button>
                            </form>
                        @elseif ($user->role === 'pengurus')
                            <form method="POST" action="{{ route('panel.admin.kelola-pengurus.role', $user) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="role" value="anggota">
                                <button type="submit" class="flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">
                                    Turunkan ke Anggota
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('panel.admin.kelola-pengurus.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }} secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-xl border border-rose-200 bg-rose-50 text-sm font-semibold text-rose-700">
                                Hapus Akun
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endsection
