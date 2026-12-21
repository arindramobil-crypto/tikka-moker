@extends('layouts.auth')

@section('title', 'Daftar Guru Baru')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Pendaftaran Anggota</h2>
        <p class="mt-1 text-sm text-slate-500">
            Lengkapi data diri Anda. Akun akan aktif setelah diverifikasi pengurus MGMP.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <ul class="space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">
                Nama Lengkap <span class="text-rose-500">*</span>
            </label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Contoh: Budi Santoso, S.Kom."
                class="block w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none @error('name') border-rose-400 bg-rose-50/40 @enderror"
            >
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">
                Alamat Email <span class="text-rose-500">*</span>
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="nama@tikka-moker.org"
                class="block w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none @error('email') border-rose-400 bg-rose-50/40 @enderror"
            >
        </div>

        <div>
            <label for="school_name" class="mb-1.5 block text-sm font-medium text-slate-700">
                Asal SMK <span class="text-rose-500">*</span>
            </label>
            <input
                id="school_name"
                name="school_name"
                type="text"
                value="{{ old('school_name') }}"
                required
                placeholder="Contoh: SMKN 1 Mojokerto"
                class="block w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none @error('school_name') border-rose-400 bg-rose-50/40 @enderror"
            >
        </div>

        <div>
            <label for="nip" class="mb-1.5 block text-sm font-medium text-slate-700">
                NIP <span class="text-xs font-normal text-slate-400">(opsional)</span>
            </label>
            <input
                id="nip"
                name="nip"
                type="text"
                value="{{ old('nip') }}"
                placeholder="Masukkan NIP jika ada"
                class="block w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none @error('nip') border-rose-400 bg-rose-50/40 @enderror"
            >
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Kata Sandi <span class="text-rose-500">*</span>
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Min. 8 karakter"
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none @error('password') border-rose-400 bg-rose-50/40 @enderror"
                >
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Konfirmasi Sandi <span class="text-rose-500">*</span>
                </label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi"
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >
            </div>
        </div>

        <div class="rounded-xl border border-cyan-100 bg-cyan-50/70 px-3.5 py-2.5 text-xs leading-relaxed text-blue-900">
            <strong class="font-semibold text-teal-700">Info:</strong> Pendaftar baru otomatis mendapat peran <strong>Anggota</strong> dengan status <strong>Menunggu Verifikasi</strong>. Pengurus akan mengaktifkan akun Anda setelah pengecekan data sekolah.
        </div>

        <button
            type="submit"
            class="mt-1 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-900 to-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-900/20 transition hover:from-blue-800 hover:to-teal-600 focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 focus:outline-none"
        >
            Daftar Sekarang
        </button>
    </form>

    <div class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-teal-600 transition hover:text-teal-700 hover:underline">
            Masuk di sini
        </a>
    </div>
@endsection
