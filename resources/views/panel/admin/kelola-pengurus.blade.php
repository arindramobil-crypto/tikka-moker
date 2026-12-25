@extends('layouts.panel')

@section('title', 'Kelola Pengurus')
@section('heading', 'Kelola Pengurus & Anggota Aktif')

@section('content')
    <div
        x-data="{
            resetOpen: false,
            resetAction: '',
            resetName: '',
            resetEmail: '',
            newPassword: '',
            openReset(action, name, email) {
                this.resetAction = action;
                this.resetName = name;
                this.resetEmail = email;
                this.newPassword = '';
                this.resetOpen = true;
            },
            generatePass() {
                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
                let part = '';
                for (let i = 0; i < 6; i++) {
                    part += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                this.newPassword = 'Tikka-' + part;
            }
        }"
    >
    @if (session('success'))
        <div class="mb-4 flex items-start justify-between gap-3 rounded-2xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-900">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-600">
            Kelola seluruh akun pengguna, cari berdasarkan nama/SMK/NIP, ubah peran, atau ekspor data anggota ke CSV/Excel.
        </p>
        <a
            href="{{ route('panel.admin.kelola-pengurus.export', request()->query()) }}"
            class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700"
        >
            Export CSV / Excel
        </a>
    </div>

    {{-- Bar Filter & Pencarian Lanjutan --}}
    <form method="GET" action="{{ route('panel.admin.kelola-pengurus') }}" class="mb-5 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:grid-cols-12">
        <div class="sm:col-span-5">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama, email, asal SMK, atau NIP..."
                class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
            >
        </div>
        <div class="sm:col-span-2">
            <select name="role" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none">
                <option value="all" {{ $roleFilter === 'all' ? 'selected' : '' }}>Semua Peran</option>
                <option value="super_admin" {{ $roleFilter === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                <option value="pembina" {{ $roleFilter === 'pembina' ? 'selected' : '' }}>Pembina</option>
                <option value="pengurus" {{ $roleFilter === 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                <option value="anggota" {{ $roleFilter === 'anggota' ? 'selected' : '' }}>Anggota</option>
            </select>
        </div>
        <div class="sm:col-span-3">
            <select name="status" class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none">
                <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Aktif ({{ $counts['active'] }})</option>
                <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Pending ({{ $counts['pending'] }})</option>
                <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Ditolak ({{ $counts['rejected'] }})</option>
                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
            </select>
        </div>
        <div class="flex gap-2 sm:col-span-2">
            <button type="submit" class="inline-flex min-h-[44px] flex-1 cursor-pointer items-center justify-center rounded-xl bg-blue-900 px-4 text-sm font-semibold text-white hover:bg-teal-600">
                Filter
            </button>
            @if ($search !== '' || $roleFilter !== 'all' || $statusFilter !== 'active')
                <a href="{{ route('panel.admin.kelola-pengurus') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-3 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Reset
                </a>
            @endif
        </div>
    </form>

    @if ($users->isEmpty())
        <x-empty-state
            title="Data Pengguna Tidak Ditemukan"
            description="Tidak ada akun yang cocok dengan filter atau kata kunci pencarian Anda."
            :action-url="route('panel.admin.kelola-pengurus')"
            action-label="Reset Filter"
        />
    @else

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
                                'pembina' => 'bg-violet-100 text-violet-800',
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
                                    @if ($user->status === 'active')
                                        <a href="{{ route('panel.anggota.kartu', $user) }}" class="inline-flex min-h-[38px] items-center gap-1 rounded-xl bg-blue-50 px-3 text-xs font-semibold text-blue-900 hover:bg-blue-100">
                                            Kartu
                                        </a>
                                    @endif
                                    @if (! $isSelf && $user->role !== 'super_admin')
                                        <button
                                            type="button"
                                            @click="openReset('{{ route('panel.admin.kelola-pengurus.reset-password', $user) }}', '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}')"
                                            class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl border border-amber-200 bg-amber-50 px-3 text-xs font-semibold text-amber-800 hover:bg-amber-100"
                                        >
                                            Reset Sandi
                                        </button>
                                        <form method="POST" action="{{ route('panel.admin.kelola-pengurus.role', $user) }}" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="min-h-[38px] rounded-xl border border-slate-300 bg-white px-2.5 text-xs font-semibold text-slate-700 focus:border-teal-500 focus:outline-none">
                                                <option value="anggota" {{ $user->role === 'anggota' ? 'selected' : '' }}>Anggota</option>
                                                <option value="pengurus" {{ $user->role === 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                                                <option value="pembina" {{ $user->role === 'pembina' ? 'selected' : '' }}>Pembina</option>
                                            </select>
                                            <button type="submit" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl bg-teal-600 px-3 text-xs font-semibold text-white hover:bg-teal-700">
                                                Simpan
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
                    'pembina' => 'bg-violet-100 text-violet-800',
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

                @if ($user->status === 'active')
                    <a href="{{ route('panel.anggota.kartu', $user) }}" class="mt-3 flex min-h-[44px] w-full items-center justify-center rounded-xl bg-blue-50 text-sm font-semibold text-blue-900 hover:bg-blue-100">
                        Lihat Kartu Anggota
                    </a>
                @endif

                @if (! $isSelf && $user->role !== 'super_admin')
                    <div class="mt-4 space-y-2">
                        <form method="POST" action="{{ route('panel.admin.kelola-pengurus.role', $user) }}" class="flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="role" class="min-h-[44px] flex-1 rounded-xl border border-slate-300 bg-slate-50 px-3 text-sm font-semibold text-slate-700">
                                <option value="anggota" {{ $user->role === 'anggota' ? 'selected' : '' }}>Anggota</option>
                                <option value="pengurus" {{ $user->role === 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                                <option value="pembina" {{ $user->role === 'pembina' ? 'selected' : '' }}>Pembina</option>
                            </select>
                            <button type="submit" class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-teal-600 px-4 text-sm font-semibold text-white">
                                Simpan
                            </button>
                        </form>
                        <button
                            type="button"
                            @click="openReset('{{ route('panel.admin.kelola-pengurus.reset-password', $user) }}', '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}')"
                            class="flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-xl border border-amber-200 bg-amber-50 text-sm font-semibold text-amber-800 hover:bg-amber-100"
                        >
                            Reset Password
                        </button>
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
    @endif

    {{-- Modal Reset Password Anggota --}}
    <div
        x-show="resetOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @keydown.escape.window="resetOpen = false"
        @click.self="resetOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs"
    >
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
            <h3 class="text-lg font-extrabold text-slate-900">Reset Password Anggota</h3>
            <p class="mt-1 text-sm text-slate-500">
                Akun: <strong class="text-slate-800" x-text="resetName"></strong>
                <span class="block text-xs text-slate-400" x-text="resetEmail"></span>
            </p>

            <form method="POST" :action="resetAction" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="new_password" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Password Baru <span class="text-xs font-normal text-slate-400">(min. 8 karakter)</span>
                    </label>
                    <div class="flex gap-2">
                        <input
                            id="new_password"
                            name="new_password"
                            type="text"
                            x-model="newPassword"
                            placeholder="Kosongkan untuk acak otomatis"
                            class="min-h-[44px] flex-1 rounded-xl border border-slate-300 bg-slate-50 px-3.5 font-mono text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none"
                        >
                        <button
                            type="button"
                            @click="generatePass()"
                            class="inline-flex min-h-[44px] shrink-0 cursor-pointer items-center rounded-xl border border-blue-200 bg-blue-50 px-3.5 text-xs font-bold text-blue-900 hover:bg-blue-100"
                        >
                            Acak
                        </button>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500">
                        Setelah disimpan, password baru akan ditampilkan di halaman agar mudah disalin &amp; dikirim ke anggota.
                    </p>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button
                        type="button"
                        @click="resetOpen = false"
                        class="inline-flex min-h-[44px] cursor-pointer items-center rounded-xl border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] cursor-pointer items-center rounded-xl bg-amber-500 px-5 text-sm font-bold text-slate-950 hover:bg-amber-400"
                    >
                        Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>
@endsection
