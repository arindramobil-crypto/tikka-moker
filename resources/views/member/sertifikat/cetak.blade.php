<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-favicon />
    <title>E-Sertifikat — {{ $attendance->user->name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        @media print {
            body { background: #fff !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .certificate-sheet {
                box-shadow: none !important;
                margin: 0 !important;
                width: 297mm !important;
                height: 210mm !important;
                border-radius: 0 !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-200 p-4 font-sans text-slate-900 antialiased sm:p-8">
    <div class="no-print mx-auto mb-5 flex max-w-[297mm] items-center justify-between gap-3">
        <a href="{{ url()->previous() }}" class="inline-flex min-h-[44px] items-center rounded-xl bg-white px-4 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            &larr; Kembali
        </a>
        <button
            type="button"
            onclick="window.print()"
            class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white shadow-sm hover:bg-teal-600"
        >
            Cetak / Simpan sebagai PDF
        </button>
    </div>

    <div class="certificate-sheet relative mx-auto flex aspect-[297/210] w-full max-w-[297mm] flex-col justify-between overflow-hidden rounded-2xl bg-white p-10 shadow-2xl sm:p-14">
        {{-- Bingkai Elegan Navy & Teal --}}
        <div class="pointer-events-none absolute inset-4 rounded-xl border-4 border-blue-950/90"></div>
        <div class="pointer-events-none absolute inset-6 rounded-lg border border-teal-500/70"></div>
        <div class="pointer-events-none absolute -top-20 -right-20 h-64 w-64 rounded-full bg-teal-400/15"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-blue-900/10"></div>

        {{-- Header --}}
        <div class="relative z-10 text-center">
            <div class="mx-auto flex items-center justify-center gap-3">
                @if (!empty($siteSettings['site_logo']))
                    <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-12 w-12 object-contain">
                @else
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-blue-950 to-teal-600 text-cyan-200">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8"></path><path d="M12 16v4"></path></svg>
                    </div>
                @endif
                <div class="text-left">
                    <p class="text-sm font-extrabold tracking-wide text-blue-950 uppercase">
                        {{ $siteSettings['site_name'] ?? 'MGMP Informatika & KKA SMK Kabupaten Mojokerto' }}
                    </p>
                    <p class="text-xs font-medium text-teal-700">tikka-moker.org</p>
                </div>
            </div>

            <h1 class="mt-6 text-4xl font-extrabold tracking-[0.2em] text-blue-950 uppercase sm:text-5xl">
                Sertifikat
            </h1>
            <p class="mt-2 font-mono text-xs font-semibold tracking-wider text-slate-500">
                Nomor: {{ $attendance->certificate_number }}
            </p>
        </div>

        {{-- Isi Utama --}}
        <div class="relative z-10 my-auto py-4 text-center">
            <p class="text-sm font-medium text-slate-600">Diberikan kepada:</p>
            <h2 class="mt-2 text-2xl font-extrabold text-slate-900 underline decoration-teal-500 decoration-2 underline-offset-8 sm:text-4xl">
                {{ $attendance->user->name }}
            </h2>
            <p class="mt-4 text-sm font-semibold text-blue-900">
                {{ $attendance->user->school_name ?: 'SMK Kabupaten Mojokerto' }}
                @if ($attendance->user->nip)
                    &nbsp;|&nbsp; NIP. {{ $attendance->user->nip }}
                @endif
            </p>

            <p class="mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                Atas partisipasi aktif sebagai <strong>Peserta</strong> dalam kegiatan
                <strong class="text-slate-900">{{ $attendance->event->title }}</strong>
                yang diselenggarakan pada tanggal
                <strong>{{ $attendance->event->event_date->translatedFormat('d F Y') }}</strong>
                @if ($attendance->event->location)
                    di <strong>{{ $attendance->event->location }}</strong>
                @endif
                .
            </p>
        </div>

        {{-- Footer Tanda Tangan --}}
        <div class="relative z-10 flex items-end justify-between px-4 sm:px-10">
            <div class="text-left text-xs text-slate-500">
                <p>Tercatat hadir pada:</p>
                <p class="font-semibold text-slate-700">{{ $attendance->attended_at?->translatedFormat('d F Y, H:i') }} WIB</p>
                <p class="mt-1 text-[11px] text-teal-700">Terverifikasi oleh sistem tikka-moker.org</p>
            </div>

            <div class="text-center text-sm">
                <p class="text-xs text-slate-600">Mojokerto, {{ $attendance->event->event_date->translatedFormat('d F Y') }}</p>
                <p class="mt-0.5 text-xs font-semibold text-slate-800">Pengurus MGMP Informatika &amp; KKA</p>
                <div class="mx-auto mt-10 h-px w-48 bg-slate-400"></div>
                <p class="mt-1 text-xs font-bold text-blue-950">Ketua / Sekretaris MGMP</p>
            </div>
        </div>
    </div>
</body>
</html>
