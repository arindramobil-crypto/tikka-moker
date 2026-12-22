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
        .kta-gold-line {
            background: linear-gradient(90deg, #b45309 0%, #f59e0b 28%, #fef08a 52%, #d97706 78%, #92400e 100%);
        }
        .kta-pearl-bg {
            background:
                radial-gradient(circle at 92% 88%, rgba(13, 148, 136, 0.08) 0%, transparent 42%),
                radial-gradient(circle at 8% 30%, rgba(30, 64, 175, 0.06) 0%, transparent 38%),
                linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }
        .kta-header-bg {
            background: linear-gradient(125deg, #071636 0%, #0d3b7a 58%, #0f766e 100%);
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
            .print-photo-3x4 {
                width: 22.5mm !important;
                height: 30mm !important;
            }
        }
    </style>

    @php
        $roleLabel = match ($user->role) {
            'super_admin' => 'SUPER ADMIN',
            'pengurus' => 'PENGURUS INTI',
            default => 'ANGGOTA AKTIF',
        };
        $rolePill = match ($user->role) {
            'super_admin' => 'bg-gradient-to-r from-amber-400 to-yellow-300 text-slate-950 shadow-sm',
            'pengurus' => 'bg-gradient-to-r from-teal-300 to-cyan-200 text-slate-950 shadow-sm',
            default => 'bg-white/20 text-white ring-1 ring-white/40 backdrop-blur',
        };
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=6&color=071636&data=' . urlencode($verifyUrl);
        $validUntil = ($user->created_at?->copy()->addYears(2)->format('Y') ?? (date('Y') + 2));
    @endphp

    <div x-data="{ flipped: false, showBoth: false }" class="mx-auto max-w-4xl">
        {{-- Header & Kontrol --}}
        <div class="no-print mb-6 flex flex-col justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Kartu Anggota Resmi MGMP</h2>
                <p class="mt-0.5 text-sm text-slate-500">
                    Desain resmi Royal Blue, Teal &amp; Aksen Emas dengan QR verifikasi <span class="font-semibold text-teal-700">tikka-moker.org</span>.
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
                    class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-blue-950 via-blue-800 to-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:opacity-95"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>

        {{-- Mode 3D Flip Interaktif (Layar) --}}
        <div x-show="!showBoth" class="no-print kta-perspective mx-auto max-w-[560px]">
            <div
                @click="flipped = !flipped"
                :class="flipped ? 'is-flipped' : ''"
                class="kta-inner relative aspect-[1.586/1] w-full cursor-pointer select-none"
                title="Klik kartu untuk membalik"
            >
                {{-- SISI DEPAN — Dual-Tone Executive (Royal Blue/Teal + Aksen Emas + Pearl White) --}}
                <div class="kta-face kta-pearl-bg absolute inset-0 flex flex-col justify-between overflow-hidden rounded-[22px] border border-slate-200/90 shadow-2xl shadow-slate-900/20">
                    {{-- Watermark Geometris Halus --}}
                    <svg class="pointer-events-none absolute right-2 bottom-10 h-40 w-40 text-blue-950/[0.04]" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true">
                        <polygon points="50,2 95,27 95,73 50,98 5,73 5,27"></polygon>
                    </svg>

                    {{-- Header Royal Blue -> Teal --}}
                    <div class="relative">
                        <div class="kta-header-bg relative flex items-center justify-between gap-3 px-5 py-3.5 text-white sm:px-6 sm:py-4">
                            <div class="pointer-events-none absolute -top-10 -right-10 h-28 w-28 rounded-full bg-amber-300/20 blur-2xl"></div>
                            <div class="relative z-10 flex items-center gap-3">
                                @if (!empty($siteSettings['site_logo']))
                                    <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-10 w-10 rounded-xl bg-white object-contain p-0.5 shadow-md ring-2 ring-amber-300/60 sm:h-11 sm:w-11">
                                @else
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-blue-950 shadow-md ring-2 ring-amber-300/70 sm:h-11 sm:w-11">
                                        <svg class="h-5 w-5 sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8"></path><path d="M12 16v4"></path><path d="M9.5 9.5 8 11l1.5 1.5"></path><path d="m14.5 9.5 1.5 1.5-1.5 1.5"></path></svg>
                                    </div>
                                @endif
                                <div class="leading-tight">
                                    <p class="text-[9px] font-bold tracking-[0.2em] text-amber-300 uppercase sm:text-[10px]">Kartu Tanda Anggota Resmi</p>
                                    <p class="text-xs font-extrabold tracking-tight text-white sm:text-[15px]">MGMP Informatika &amp; KKA</p>
                                    <p class="text-[10px] font-medium text-cyan-100/90 sm:text-[11px]">SMK Kabupaten Mojokerto</p>
                                </div>
                            </div>

                            <span class="relative z-10 shrink-0 rounded-full px-2.5 py-1 text-[9px] font-extrabold tracking-wider uppercase sm:text-[10px] {{ $rolePill }}">
                                {{ $roleLabel }}
                            </span>
                        </div>
                        {{-- Garis Metalik Emas --}}
                        <div class="kta-gold-line h-[3.5px] w-full"></div>
                    </div>

                    {{-- Body Identitas Putih Mutiara (Kontras Tajam & Elegan) --}}
                    <div class="relative z-10 flex flex-1 items-center gap-4 px-5 py-3 sm:gap-5 sm:px-6">
                        {{-- Foto 3x4 + Bingkai Emas/Teal --}}
                        <div class="relative shrink-0">
                            <div class="rounded-2xl bg-gradient-to-br from-amber-400 via-teal-500 to-blue-900 p-[2.5px] shadow-md">
                                @if ($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="aspect-[3/4] w-[78px] rounded-[13px] bg-white object-cover sm:w-[96px]">
                                @else
                                    <div class="flex aspect-[3/4] w-[78px] items-center justify-center rounded-[13px] bg-gradient-to-br from-blue-950 via-blue-800 to-teal-600 text-2xl font-extrabold text-white sm:w-[96px] sm:text-3xl">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Detail Identitas --}}
                        <div class="min-w-0 flex-1">
                            <p class="text-[9px] font-bold tracking-[0.16em] text-teal-700 uppercase sm:text-[10px]">Identitas Anggota</p>
                            <h2 class="mt-0.5 truncate text-base font-extrabold tracking-tight text-slate-900 sm:text-xl">
                                {{ $user->name }}
                            </h2>
                            <p class="truncate text-xs font-bold text-blue-900 sm:text-sm">
                                {{ $user->school_name ?: 'SMK Kabupaten Mojokerto' }}
                            </p>

                            <div class="mt-2.5 grid grid-cols-1 gap-1 border-t border-slate-200/90 pt-2 text-[10px] sm:text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="w-10 shrink-0 font-semibold text-slate-400">NIP</span>
                                    <span class="truncate font-mono font-bold text-slate-800">{{ $user->nip ?: '-' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-10 shrink-0 font-semibold text-slate-400">Email</span>
                                    <span class="truncate font-medium text-slate-700">{{ $user->email }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Chip Pintar Dekoratif --}}
                        <div class="hidden shrink-0 self-start pt-1 sm:block" aria-hidden="true">
                            <div class="flex h-8 w-10 items-center justify-center rounded-md border border-amber-500/70 bg-gradient-to-br from-amber-200 via-yellow-100 to-amber-400 shadow-inner">
                                <svg class="h-6 w-8 text-amber-700/70" viewBox="0 0 32 24" fill="none" stroke="currentColor" stroke-width="1.2">
                                    <rect x="2" y="2" width="28" height="20" rx="3"></rect>
                                    <line x1="2" y1="9" x2="30" y2="9"></line>
                                    <line x1="2" y1="15" x2="30" y2="15"></line>
                                    <line x1="11" y1="2" x2="11" y2="22"></line>
                                    <line x1="21" y1="2" x2="21" y2="22"></line>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Strip Deep Navy --}}
                    <div class="relative z-10 flex items-center justify-between bg-[#071636] px-5 py-2.5 text-white sm:px-6 sm:py-3">
                        <div class="flex items-center gap-4 sm:gap-6">
                            <div>
                                <p class="text-[8px] font-semibold tracking-widest text-amber-300/90 uppercase">No. Anggota</p>
                                <p class="font-mono text-[11px] font-bold tracking-wider text-white sm:text-xs">{{ $memberCode }}</p>
                            </div>
                            <div class="h-6 w-px bg-white/15"></div>
                            <div>
                                <p class="text-[8px] font-semibold tracking-widest text-cyan-300/90 uppercase">Berlaku s.d.</p>
                                <p class="text-[11px] font-bold text-white sm:text-xs">Des {{ $validUntil }}</p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[9px] font-bold tracking-wide text-emerald-300 ring-1 ring-emerald-400/40 sm:text-[10px]">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            AKTIF
                        </span>
                    </div>
                </div>

                {{-- SISI BELAKANG --}}
                <div class="kta-face kta-back absolute inset-0 flex flex-col justify-between overflow-hidden rounded-[22px] border border-slate-200 bg-white text-slate-800 shadow-2xl shadow-slate-900/20">
                    <div>
                        <div class="kta-header-bg flex items-center justify-between px-5 py-3 text-white sm:px-6">
                            <p class="text-[10px] font-bold tracking-[0.16em] text-amber-300 uppercase sm:text-[11px]">Verifikasi Keanggotaan</p>
                            <p class="font-mono text-[11px] font-semibold text-white/95">tikka-moker.org</p>
                        </div>
                        <div class="kta-gold-line h-[3px] w-full"></div>
                    </div>

                    <div class="flex flex-1 items-center gap-4 px-5 py-4 sm:gap-6 sm:px-6">
                        <div class="shrink-0 rounded-2xl border-2 border-blue-950/15 bg-white p-2 shadow-sm">
                            <img
                                src="{{ $qrUrl }}"
                                alt="QR Verifikasi {{ $memberCode }}"
                                class="h-24 w-24 object-contain sm:h-28 sm:w-28"
                            >
                        </div>
                        <div class="min-w-0 flex-1 space-y-2 text-[11px] leading-relaxed text-slate-600 sm:text-xs">
                            <p class="font-bold text-slate-900">Pindai QR Code untuk memvalidasi keaktifan anggota ini secara resmi.</p>
                            <ul class="list-inside list-disc space-y-1 text-[10px] text-slate-500 sm:text-[11px]">
                                <li>Kartu ini bukti keanggotaan sah MGMP Informatika &amp; KKA SMK Kab. Mojokerto.</li>
                                <li>Apabila menemukan kartu ini, mohon hubungi sekretariat resmi kami.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-slate-200 bg-[#071636] px-5 py-2.5 text-[10px] text-slate-200 sm:px-6">
                        <span class="truncate">{{ $siteSettings['contact_email'] ?? 'sekretariat@tikka-moker.org' }}</span>
                        <span class="shrink-0 font-mono font-bold text-amber-300">{{ $memberCode }}</span>
                    </div>
                </div>
            </div>

            <p class="mt-3 text-center text-xs text-slate-500">Klik kartu untuk membalik antara sisi depan dan sisi belakang.</p>
        </div>

        {{-- Mode 2 Sisi (Layar & Print Sheet CR80) --}}
        <div :class="showBoth ? 'grid' : 'hidden'" class="print-sheet grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Print Sisi Depan --}}
            <div class="print-card kta-pearl-bg relative flex aspect-[1.586/1] flex-col justify-between overflow-hidden rounded-[20px] border border-slate-200 shadow-xl">
                <div>
                    <div class="kta-header-bg flex items-center justify-between gap-2 px-4 py-2.5 text-white">
                        <div class="flex items-center gap-2">
                            @if (!empty($siteSettings['site_logo']))
                                <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-7 w-7 rounded-lg bg-white object-contain p-0.5 ring-1 ring-amber-300/70">
                            @else
                                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-white text-blue-950 ring-1 ring-amber-300/70">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8"></path><path d="M12 16v4"></path></svg>
                                </div>
                            @endif
                            <div class="leading-tight">
                                <p class="text-[7px] font-bold tracking-[0.16em] text-amber-300 uppercase">Kartu Tanda Anggota Resmi</p>
                                <p class="text-[11px] font-extrabold text-white">MGMP Informatika &amp; KKA</p>
                                <p class="text-[7px] text-cyan-100/90">SMK Kabupaten Mojokerto</p>
                            </div>
                        </div>
                        <span class="rounded-full px-2 py-0.5 text-[7px] font-extrabold uppercase {{ $rolePill }}">{{ $roleLabel }}</span>
                    </div>
                    <div class="kta-gold-line h-[2.5px] w-full"></div>
                </div>

                <div class="relative z-10 flex flex-1 items-center gap-3 px-4 py-2">
                    <div class="shrink-0 rounded-xl bg-gradient-to-br from-amber-400 via-teal-500 to-blue-900 p-[2px]">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="print-photo-3x4 aspect-[3/4] w-[66px] rounded-[10px] bg-white object-cover">
                        @else
                            <div class="print-photo-3x4 flex aspect-[3/4] w-[66px] items-center justify-center rounded-[10px] bg-gradient-to-br from-blue-950 via-blue-800 to-teal-600 text-lg font-extrabold text-white">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[7px] font-bold tracking-widest text-teal-700 uppercase">Identitas Anggota</p>
                        <p class="truncate text-xs font-extrabold text-slate-900">{{ $user->name }}</p>
                        <p class="truncate text-[10px] font-bold text-blue-900">{{ $user->school_name ?: 'SMK Kabupaten Mojokerto' }}</p>
                        <p class="mt-1 truncate border-t border-slate-200 pt-1 text-[8px] font-semibold text-slate-600">NIP: <span class="font-mono text-slate-900">{{ $user->nip ?: '-' }}</span></p>
                        <p class="truncate text-[8px] text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between bg-[#071636] px-4 py-2 text-white">
                    <div class="flex items-center gap-3">
                        <div>
                            <p class="text-[6px] font-semibold tracking-widest text-amber-300 uppercase">No. Anggota</p>
                            <p class="font-mono text-[9px] font-bold text-white">{{ $memberCode }}</p>
                        </div>
                        <div class="h-4 w-px bg-white/15"></div>
                        <div>
                            <p class="text-[6px] font-semibold tracking-widest text-cyan-300 uppercase">Berlaku s.d.</p>
                            <p class="text-[9px] font-bold text-white">Des {{ $validUntil }}</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-emerald-500/20 px-2 py-0.5 text-[7px] font-bold text-emerald-300 ring-1 ring-emerald-400/40">AKTIF</span>
                </div>
            </div>

            {{-- Print Sisi Belakang --}}
            <div class="print-card flex aspect-[1.586/1] flex-col justify-between overflow-hidden rounded-[20px] border border-slate-200 bg-white text-slate-800 shadow-xl">
                <div>
                    <div class="kta-header-bg flex items-center justify-between px-4 py-2 text-white">
                        <p class="text-[8px] font-bold tracking-[0.14em] text-amber-300 uppercase">Verifikasi Keanggotaan</p>
                        <p class="font-mono text-[8px] font-semibold">tikka-moker.org</p>
                    </div>
                    <div class="kta-gold-line h-[2.5px] w-full"></div>
                </div>
                <div class="flex flex-1 items-center gap-3 px-4 py-3">
                    <div class="shrink-0 rounded-xl border border-slate-200 bg-white p-1.5">
                        <img src="{{ $qrUrl }}" alt="QR {{ $memberCode }}" class="h-20 w-20 object-contain">
                    </div>
                    <div class="space-y-1 text-[8.5px] leading-snug text-slate-600">
                        <p class="font-bold text-slate-900">Pindai QR untuk validasi keaktifan anggota.</p>
                        <p>Bukti resmi keanggotaan MGMP Informatika &amp; KKA SMK Kab. Mojokerto.</p>
                    </div>
                </div>
                <div class="flex items-center justify-between bg-[#071636] px-4 py-1.5 text-[7.5px] text-slate-200">
                    <span class="truncate">{{ $siteSettings['contact_email'] ?? 'sekretariat@tikka-moker.org' }}</span>
                    <span class="font-mono font-bold text-amber-300">{{ $memberCode }}</span>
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
