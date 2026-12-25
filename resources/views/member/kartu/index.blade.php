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

        /* Kanvas baku 540x340px (rasio CR80 1.588:1) agar tampilan layar & cetak 100% IDENTIK */
        .kta-stage {
            width: 540px;
            height: 340px;
            transform-origin: top left;
        }
        .kta-viewport-3d {
            width: 540px;
            height: 340px;
            max-width: 100%;
        }
        @media (max-width: 600px) {
            .kta-viewport-3d {
                width: 340px;
                height: 214px;
            }
            .kta-viewport-3d .kta-stage {
                transform: scale(0.6296);
            }
        }

        .kta-print-wrap {
            width: 540px;
            height: 340px;
            overflow: hidden;
        }
        @media (max-width: 1279px) {
            .kta-two-side .kta-print-wrap {
                width: 440px;
                height: 277px;
            }
            .kta-two-side .kta-stage {
                transform: scale(0.8148);
            }
        }
        @media (max-width: 500px) {
            .kta-two-side .kta-print-wrap {
                width: 320px;
                height: 201px;
            }
            .kta-two-side .kta-stage {
                transform: scale(0.5926);
            }
        }

        @page {
            size: A4 landscape;
            margin: 12mm;
        }
        @media print {
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            aside, header, .no-print {
                display: none !important;
            }
            main {
                padding: 0 !important;
            }
            .kta-two-side {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                justify-content: center !important;
                align-items: center !important;
                gap: 10mm !important;
                padding: 18mm 0 !important;
            }
            /* Exact CR80 scale: 540px * 0.5991 = 85.6mm, 340px * 0.5991 = 53.9mm */
            .kta-two-side .kta-print-wrap {
                width: 85.6mm !important;
                height: 54mm !important;
                overflow: hidden !important;
                border-radius: 3.5mm !important;
                box-shadow: none !important;
                break-inside: avoid !important;
            }
            .kta-two-side .kta-stage {
                transform: scale(0.5991) !important;
                transform-origin: top left !important;
                box-shadow: none !important;
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>

    @php
        $roleLabel = match ($user->role) {
            'super_admin' => 'SUPER ADMIN',
            'pembina' => 'PEMBINA MGMP',
            'pengurus' => 'PENGURUS INTI',
            default => 'ANGGOTA AKTIF',
        };
        $rolePill = match ($user->role) {
            'super_admin' => 'bg-gradient-to-r from-amber-400 to-yellow-300 text-slate-950 shadow-sm',
            'pembina' => 'bg-gradient-to-r from-violet-300 to-amber-200 text-slate-950 shadow-sm',
            'pengurus' => 'bg-gradient-to-r from-teal-300 to-cyan-200 text-slate-950 shadow-sm',
            default => 'bg-white/20 text-white ring-1 ring-white/40 backdrop-blur',
        };
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&margin=6&color=071636&data=' . urlencode($verifyUrl);
        $validUntil = ($user->created_at?->copy()->addYears(2)->format('Y') ?? (date('Y') + 2));
        $cardData = compact('user', 'memberCode', 'roleLabel', 'rolePill', 'qrUrl', 'validUntil');
    @endphp

    <div x-data="{ flipped: false, showBoth: false }" class="mx-auto max-w-6xl">
        @if (!empty($isPreviewMode))
            <div class="no-print mb-4 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('panel.anggota.index') }}" class="inline-flex min-h-[42px] items-center gap-1.5 text-sm font-semibold text-blue-900 hover:text-teal-700">
                    &larr; Kembali ke Data Anggota
                </a>
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-900">
                    Mode Pemeriksaan Admin: <strong>{{ $user->name }}</strong>
                </span>
            </div>
        @endif

        {{-- Header & Kontrol --}}
        <div class="no-print mb-6 flex flex-col justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Kartu Anggota Resmi MGMP</h2>
                <p class="mt-0.5 text-sm text-slate-500">
                    Tampilan layar &amp; hasil cetak PDF menggunakan template yang sama persis (standar CR80 85,6 × 54 mm).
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
        <div x-show="!showBoth" class="no-print flex flex-col items-center">
            <div class="kta-perspective kta-viewport-3d">
                <div class="kta-stage">
                    <div
                        @click="flipped = !flipped"
                        :class="flipped ? 'is-flipped' : ''"
                        class="kta-inner h-[340px] w-[540px] cursor-pointer select-none"
                        title="Klik kartu untuk membalik"
                    >
                        <div class="kta-face absolute inset-0 shadow-2xl shadow-slate-900/20 rounded-[22px]">
                            @include('member.kartu._front', $cardData)
                        </div>
                        <div class="kta-face kta-back absolute inset-0 shadow-2xl shadow-slate-900/20 rounded-[22px]">
                            @include('member.kartu._back', $cardData)
                        </div>
                    </div>
                </div>
            </div>

            <p class="mt-4 text-center text-xs text-slate-500">Klik kartu untuk membalik antara sisi depan dan sisi belakang.</p>
        </div>

        {{-- Mode 2 Sisi & Cetak PDF (100% Identik dari Partial yang Sama) --}}
        <div
            :class="showBoth ? 'flex' : 'hidden'"
            class="kta-two-side flex-col items-center justify-center gap-6 xl:flex-row"
        >
            <div class="kta-print-wrap rounded-[22px] shadow-xl shadow-slate-900/15">
                <div class="kta-stage">
                    @include('member.kartu._front', $cardData)
                </div>
            </div>

            <div class="kta-print-wrap rounded-[22px] shadow-xl shadow-slate-900/15">
                <div class="kta-stage">
                    @include('member.kartu._back', $cardData)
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
