{{-- Sisi Belakang Kartu Anggota (Single Source of Truth — Identik Layar & Cetak) --}}
<div class="relative flex h-full w-full flex-col justify-between overflow-hidden rounded-[22px] border border-slate-200 bg-white text-slate-800">
    <div class="shrink-0">
        <div class="kta-header-bg flex items-center justify-between px-6 py-3.5 text-white">
            <p class="text-[11px] font-bold tracking-[0.16em] text-amber-300 uppercase">Verifikasi Keanggotaan</p>
            <p class="font-mono text-[11px] font-semibold text-white/95">tikka-moker.org</p>
        </div>
        <div class="kta-gold-line h-[3.5px] w-full"></div>
    </div>

    <div class="flex flex-1 items-center gap-6 px-6 py-4">
        <div class="shrink-0 rounded-2xl border-2 border-blue-950/15 bg-white p-2.5 shadow-sm">
            <img
                src="{{ $qrUrl }}"
                alt="QR Verifikasi {{ $memberCode }}"
                class="h-[116px] w-[116px] object-contain"
            >
        </div>
        <div class="min-w-0 flex-1 space-y-2.5 text-[12px] leading-relaxed text-slate-600">
            <p class="font-bold text-slate-900">Pindai QR Code untuk memvalidasi keaktifan anggota ini secara resmi.</p>
            <ul class="list-inside list-disc space-y-1 text-[11px] text-slate-500">
                <li>Kartu ini bukti keanggotaan sah MGMP Informatika &amp; KKA SMK Kab. Mojokerto.</li>
                <li>Apabila menemukan kartu ini, mohon hubungi sekretariat resmi kami.</li>
            </ul>
        </div>
    </div>

    <div class="flex shrink-0 items-center justify-between border-t border-slate-200 bg-[#071636] px-6 py-3 text-[11px] text-slate-200">
        <span class="truncate">{{ $siteSettings['contact_email'] ?? 'sekretariat@tikka-moker.org' }}</span>
        <span class="shrink-0 font-mono font-bold text-amber-300">{{ $memberCode }}</span>
    </div>
</div>
