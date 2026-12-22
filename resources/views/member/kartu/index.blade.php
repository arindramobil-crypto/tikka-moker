@extends($layout)

@section('title', 'Kartu Keanggotaan')
@section('heading', 'Kartu Tanda Anggota Digital')

@section('content')
    <style>
        .kta-perspective {
            perspective: 1400px;
        }
        .kta-inner {
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .kta-inner.is-flipped {
            transform: rotateY(180deg);
        }
        .kta-face {
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        .kta-back {
            transform: rotateY(180deg);
        }
        .kta-grid-bg {
            background-image:
                radial-gradient(rgba(56, 189, 248, 0.14) 1px, transparent 1px),
                linear-gradient(125deg, rgba(20, 184, 166, 0.12) 0%, transparent 45%, rgba(37, 99, 235, 0.16) 100%);
            background-size: 16px 16px, 100% 100%;
        }
        @media print {
            body { background: #fff !important; }
            aside, header, .no-print { display: none !important; }
            main { padding: 0 !important; }
            .print-sheet {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: wrap !important;
                justify-content: center !important;
                gap: 12mm !important;
                padding: 12mm !important;
            }
            .print-card {
                width: 85.6mm !important;
                height: 54mm !important;
                box-shadow: none !important;
                border: 0.3mm solid #cbd5e1 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                break-inside: avoid !important;
            }
        }
    </style>

    @php
        $roleLabel = match ($user->role) {
            'super_admin' => 'SUPER ADMIN',
            'pengurus' => 'PENGURUS INTI',
            default => 'ANGGOTA AKTIF',
        };
        $roleBadge = match ($user->role) {
            'super_admin' => 'bg-cyan-400/20 text-cyan-200 ring-cyan-300/40',
            'pengurus' => 'bg-teal-400/20 text-teal-200 ring-teal-300/40',
            default => 'bg-blue-400/20 text-blue-100 ring-blue-300/40',
        };
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=6&color=0f172a&data=' . urlencode($verifyUrl);
        $validUntil = ($user->created_at?->copy()->addYears(2)->format('Y') ?? (date('Y') + 2));
    @endphp

    <div x-data="{ flipped: false, showBoth: false }" class="mx-auto max-w-4xl">
        {{-- Header & Kontrol --}}
        <div class="no-print mb-6 flex flex-col justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Kartu Anggota Resmi MGMP</h2>
                <p class="mt-0.5 text-sm text-slate-500">
                    Dilengkapi QR Code verifikasi aktif yang terhubung ke <span class="font-semibold text-teal-700">tikka-moker.org</span>.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="showBoth = false; flipped = !flipped"
                    class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="17 1 21 5 17 9"></polyline><path d="M3 11V9a4 4 0 0 1 4-4h14"></path><polyline points="7 23 3 19 7 15"></polyline><path d="M21 13v2a4 4 0 0 1-4 4H3"></path></svg>
                    <span x-text="flipped ? 'Lihat Sisi Depan' : 'Balik Kartu'">Balik Kartu</span>
                </button>
                <button
                    type="button"
                    @click="showBoth = !showBoth"
                    class="inline-flex min-h-[44px] cursor-pointer items-center rounded-xl border border-teal-200 bg-teal-50 px-4 text-sm font-semibold text-teal-800 transition hover:bg-teal-100"
                >
                    <span x-text="showBoth ? 'Mode 3D Interaktif' : 'Lihat 2 Sisi'">Lihat 2 Sisi</span>
                </button>
                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>

        {{-- Mode 3D Flip Interaktif (Layar) --}}
        <div x-show="!showBoth" class="no-print kta-perspective mx-auto max-w-[540px]">
            <div
                @click="flipped = !flipped"
                :class="flipped ? 'is-flipped' : ''"
                class="kta-inner relative aspect-[1.586/1] w-full cursor-pointer select-none"
                title="Klik kartu untuk membalik"
            >
                {{-- SISI DEPAN --}}
                <div class="kta-face kta-grid-bg absolute inset-0 flex flex-col justify-between overflow-hidden rounded-[22px] border border-cyan-300/25 bg-gradient-to-br from-slate-950 via-blue-950 to-teal-900 p-5 text-white shadow-2xl shadow-slate-900/35 sm:p-7">
                    {{-- Aksen Cahaya Holografik --}}
                    <div class="pointer-events-none absolute -top-16 -right-16 h-48 w-48 rounded-full bg-cyan-400/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-16 -left-12 h-40 w-40 rounded-full bg-teal-400/20 blur-2xl"></div>
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-cyan-400 via-teal-300 to-blue-500"></div>

                    {{-- Header Kartu --}}
                    <div class="relative z-10 flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2.5 sm:gap-3">
                            @if (!empty($siteSettings['site_logo']))
                                <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-10 w-10 rounded-xl bg-white object-contain p-0.5 shadow sm:h-11 sm:w-11">
                            @else
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-teal-400 to-cyan-500 shadow-lg shadow-cyan-500/25 sm:h-11 sm:w-11">
                                    <svg class="h-5 w-5 text-slate-950 sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8"></path><path d="M12 16v4"></path><path d="M9.5 9.5 8 11l1.5 1.5"></path><path d="m14.5 9.5 1.5 1.5-1.5 1.5"></path></svg>
                                </div>
                            @endif
                            <div class="leading-tight">
                                <p class="text-[10px] font-bold tracking-[0.18em] text-cyan-300 uppercase sm:text-[11px]">Kartu Tanda Anggota</p>
                                <p class="text-xs font-extrabold tracking-tight text-white sm:text-sm">MGMP Informatika &amp; KKA</p>
                                <p class="text-[10px] text-blue-200/80 sm:text-[11px]">SMK Kabupaten Mojokerto</p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-bold ring-1 {{ $roleBadge }}">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-400"></span>
                            {{ $roleLabel }}
                        </span>
                    </div>

                    {{-- Data Anggota --}}
                    <div class="relative z-10 flex items-center gap-4 sm:gap-5">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="h-18 w-18 shrink-0 rounded-2xl border-2 border-cyan-300/70 object-cover shadow-lg sm:h-22 sm:w-22">
                        @else
                            <div class="flex h-18 w-18 shrink-0 items-center justify-center rounded-2xl border-2 border-cyan-300/60 bg-gradient-to-br from-blue-800 to-teal-600 text-2xl font-extrabold text-white shadow-lg sm:h-22 sm:w-22 sm:text-3xl">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-base font-extrabold tracking-tight text-white sm:text-xl">
                                {{ $user->name }}
                            </p>
                            <p class="mt-0.5 truncate text-xs font-semibold text-cyan-200 sm:text-sm">
                                {{ $user->school_name ?: 'SMK Kabupaten Mojokerto' }}
                            </p>
                            <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-blue-200/85">
                                <span>NIP: <strong class="font-semibold text-white">{{ $user->nip ?: '-' }}</strong></span>
                                <span class="truncate">{{ $user->email }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Kartu --}}
                    <div class="relative z-10 flex items-end justify-between border-t border-white/15 pt-3">
                        <div>
                            <p class="text-[9px] font-semibold tracking-widest text-cyan-300/80 uppercase">Nomor Anggota</p>
                            <p class="font-mono text-xs font-bold tracking-wider text-white sm:text-sm">{{ $memberCode }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] font-semibold tracking-widest text-cyan-300/80 uppercase">Berlaku s.d.</p>
                            <p class="text-xs font-bold text-white sm:text-sm">Des {{ $validUntil }}</p>
                        </div>
                    </div>
                </div>

                {{-- SISI BELAKANG --}}
                <div class="kta-face kta-back absolute inset-0 flex flex-col justify-between overflow-hidden rounded-[22px] border border-slate-200 bg-white text-slate-800 shadow-2xl shadow-slate-900/25">
                    <div class="flex items-center justify-between bg-gradient-to-r from-slate-950 via-blue-950 to-teal-800 px-5 py-3 text-white sm:px-6">
                        <p class="text-[11px] font-bold tracking-[0.15em] text-cyan-300 uppercase">Verifikasi Keanggotaan</p>
                        <p class="font-mono text-[11px] font-semibold text-white/90">tikka-moker.org</p>
                    </div>

                    <div class="flex flex-1 items-center gap-4 px-5 py-4 sm:gap-6 sm:px-6">
                        <div class="shrink-0 rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
                            <img
                                src="{{ $qrUrl }}"
                                alt="QR Verifikasi {{ $memberCode }}"
                                class="h-24 w-24 object-contain sm:h-28 sm:w-28"
                            >
                        </div>
                        <div class="min-w-0 flex-1 space-y-2 text-[11px] leading-relaxed text-slate-600 sm:text-xs">
                            <p class="font-bold text-slate-900">Pindai QR Code untuk memvalidasi keaktifan anggota ini secara resmi.</p>
                            <ul class="list-inside list-disc space-y-0.5 text-[10px] text-slate-500 sm:text-[11px]">
                                <li>Kartu ini bukti keanggotaan sah MGMP Informatika &amp; KKA SMK Kab. Mojokerto.</li>
                                <li>Tidak dapat dipindahtangankan kepada pihak lain.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-slate-200 bg-slate-50 px-5 py-2.5 text-[10px] text-slate-500 sm:px-6">
                        <span class="truncate">{{ $siteSettings['contact_email'] ?? 'sekretariat@tikka-moker.org' }}</span>
                        <span class="shrink-0 font-mono font-bold text-blue-950">{{ $memberCode }}</span>
                    </div>
                </div>
            </div>

            <p class="mt-3 text-center text-xs text-slate-500">Klik kartu untuk membalik antara sisi depan dan sisi belakang.</p>
        </div>

        {{-- Mode 2 Sisi (Layar & Print Sheet CR80) --}}
        <div :class="showBoth ? 'grid' : 'hidden'" class="print-sheet grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Print Sisi Depan --}}
            <div class="print-card kta-grid-bg relative flex aspect-[1.586/1] flex-col justify-between overflow-hidden rounded-[20px] border border-cyan-300/25 bg-gradient-to-br from-slate-950 via-blue-950 to-teal-900 p-5 text-white shadow-xl">
                <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-cyan-400 via-teal-300 to-blue-500"></div>
                <div class="relative z-10 flex items-start justify-between gap-2">
                    <div class="flex items-center gap-2">
                        @if (!empty($siteSettings['site_logo']))
                            <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-8 w-8 rounded-lg bg-white object-contain p-0.5">
                        @else
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-teal-400 to-cyan-500">
                                <svg class="h-4 w-4 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8"></path><path d="M12 16v4"></path></svg>
                            </div>
                        @endif
                        <div class="leading-tight">
                            <p class="text-[8px] font-bold tracking-[0.16em] text-cyan-300 uppercase">Kartu Tanda Anggota</p>
                            <p class="text-[11px] font-extrabold text-white">MGMP Informatika &amp; KKA</p>
                            <p class="text-[8px] text-blue-200/80">SMK Kabupaten Mojokerto</p>
                        </div>
                    </div>
                    <span class="rounded-full px-2 py-0.5 text-[8px] font-bold ring-1 {{ $roleBadge }}">{{ $roleLabel }}</span>
                </div>

                <div class="relative z-10 flex items-center gap-3">
                    @if ($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="h-14 w-14 shrink-0 rounded-xl border-2 border-cyan-300/70 object-cover">
                    @else
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border-2 border-cyan-300/60 bg-gradient-to-br from-blue-800 to-teal-600 text-xl font-extrabold text-white">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-extrabold text-white">{{ $user->name }}</p>
                        <p class="truncate text-[11px] font-semibold text-cyan-200">{{ $user->school_name ?: 'SMK Kabupaten Mojokerto' }}</p>
                        <p class="mt-0.5 truncate text-[9px] text-blue-200/85">NIP: {{ $user->nip ?: '-' }}</p>
                    </div>
                </div>

                <div class="relative z-10 flex items-end justify-between border-t border-white/15 pt-2">
                    <div>
                        <p class="text-[7px] font-semibold tracking-widest text-cyan-300/80 uppercase">Nomor Anggota</p>
                        <p class="font-mono text-[11px] font-bold text-white">{{ $memberCode }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[7px] font-semibold tracking-widest text-cyan-300/80 uppercase">Berlaku s.d.</p>
                        <p class="text-[11px] font-bold text-white">Des {{ $validUntil }}</p>
                    </div>
                </div>
            </div>

            {{-- Print Sisi Belakang --}}
            <div class="print-card flex aspect-[1.586/1] flex-col justify-between overflow-hidden rounded-[20px] border border-slate-200 bg-white text-slate-800 shadow-xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-slate-950 via-blue-950 to-teal-800 px-4 py-2 text-white">
                    <p class="text-[9px] font-bold tracking-[0.14em] text-cyan-300 uppercase">Verifikasi Keanggotaan</p>
                    <p class="font-mono text-[9px] font-semibold">tikka-moker.org</p>
                </div>
                <div class="flex flex-1 items-center gap-3 px-4 py-3">
                    <div class="shrink-0 rounded-xl border border-slate-200 bg-white p-1.5">
                        <img src="{{ $qrUrl }}" alt="QR {{ $memberCode }}" class="h-20 w-20 object-contain">
                    </div>
                    <div class="space-y-1 text-[9px] leading-snug text-slate-600">
                        <p class="font-bold text-slate-900">Pindai QR untuk validasi keaktifan anggota.</p>
                        <p>Bukti resmi keanggotaan MGMP Informatika &amp; KKA SMK Kab. Mojokerto.</p>
                    </div>
                </div>
                <div class="flex items-center justify-between border-t border-slate-200 bg-slate-50 px-4 py-1.5 text-[8px] text-slate-500">
                    <span class="truncate">{{ $siteSettings['contact_email'] ?? 'sekretariat@tikka-moker.org' }}</span>
                    <span class="font-mono font-bold text-blue-950">{{ $memberCode }}</span>
                </div>
            </div>
        </div>

        {{-- Info Link Verifikasi Publik --}}
        <div class="no-print mt-8 rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-bold tracking-wider text-slate-400 uppercase">Tautan Verifikasi Publik (dari QR Code)</p>
            <div class="mt-2 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <a href="{{ $verifyUrl }}" target="_blank" class="truncate font-mono text-sm font-semibold text-teal-700 hover:underline">
                    {{ $verifyUrl }}
                </a>
                <a href="{{ $verifyUrl }}" target="_blank" class="inline-flex min-h-[40px] shrink-0 items-center justify-center rounded-xl border border-teal-200 bg-teal-50 px-4 text-xs font-semibold text-teal-800 hover:bg-teal-100">
                    Tes Halaman Verifikasi &nearr;
                </a>
            </div>
        </div>
    </div>
@endsection
