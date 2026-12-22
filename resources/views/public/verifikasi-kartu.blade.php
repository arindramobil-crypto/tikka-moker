@extends('layouts.app')

@section('title', 'Verifikasi Kartu Anggota')
@section('og_title', 'Verifikasi Kartu Anggota — MGMP Informatika & KKA SMK Kab. Mojokerto')

@section('content')
    <section class="mx-auto max-w-xl px-4 py-14 sm:px-6">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5">
            <div class="px-6 py-8 text-center text-white {{ $isValid ? 'bg-gradient-to-br from-slate-950 via-blue-950 to-teal-700' : 'bg-gradient-to-br from-slate-900 to-rose-900' }}">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full {{ $isValid ? 'bg-emerald-400/20 text-emerald-300 ring-2 ring-emerald-300/40' : 'bg-rose-400/20 text-rose-300 ring-2 ring-rose-300/40' }}">
                    @if ($isValid)
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    @else
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                    @endif
                </div>

                <h1 class="mt-4 text-xl font-extrabold sm:text-2xl">
                    {{ $isValid ? 'Keanggotaan Terverifikasi Aktif' : 'Kartu Tidak Valid / Tidak Aktif' }}
                </h1>
                <p class="mt-1 font-mono text-xs text-white/80">{{ $code }}</p>
            </div>

            <div class="p-6 sm:p-8">
                @if ($isValid)
                    <div class="mb-6 flex items-center gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-2xl object-cover">
                        @else
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-900 to-teal-600 text-2xl font-extrabold text-white">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-base font-extrabold text-slate-900">{{ $user->name }}</p>
                            <p class="text-sm font-medium text-teal-700">{{ $user->school_name ?: 'SMK Kabupaten Mojokerto' }}</p>
                        </div>
                    </div>

                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">Status</dt>
                            <dd class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">AKTIF</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">Peran</dt>
                            <dd class="font-semibold text-slate-900">{{ str_replace('_', ' ', ucfirst($user->role)) }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">NIP</dt>
                            <dd class="font-semibold text-slate-900">{{ $user->nip ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Terdaftar Sejak</dt>
                            <dd class="font-semibold text-slate-900">{{ $user->created_at?->translatedFormat('d F Y') }}</dd>
                        </div>
                    </dl>
                @else
                    <p class="text-center text-sm leading-relaxed text-slate-600">
                        Nomor anggota <span class="font-mono font-semibold text-slate-800">{{ $code }}</span> tidak ditemukan dalam database aktif MGMP Informatika &amp; KKA SMK Kabupaten Mojokerto.
                    </p>
                @endif

                <div class="mt-8 text-center">
                    <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-blue-900 px-6 text-sm font-semibold text-white transition hover:bg-teal-600">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
