{{-- Sisi Depan Kartu Anggota (Single Source of Truth — Identik Layar & Cetak) --}}
<div class="kta-pearl-bg relative flex h-full w-full flex-col justify-between overflow-hidden rounded-[22px] border border-slate-200/90 text-slate-900">
    {{-- Watermark Geometris Halus --}}
    <svg class="pointer-events-none absolute right-2 bottom-10 h-40 w-40 text-blue-950/[0.045]" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true">
        <polygon points="50,2 95,27 95,73 50,98 5,73 5,27"></polygon>
    </svg>

    {{-- Header Royal Blue -> Teal + Garis Emas --}}
    <div class="relative shrink-0">
        <div class="kta-header-bg relative flex items-center justify-between gap-3 px-6 py-3.5 text-white">
            <div class="pointer-events-none absolute -top-10 -right-10 h-28 w-28 rounded-full bg-amber-300/20 blur-2xl"></div>
            <div class="relative z-10 flex items-center gap-3">
                @if (!empty($siteSettings['site_logo']))
                    <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-11 w-11 shrink-0 rounded-xl bg-white object-contain p-0.5 shadow-md ring-2 ring-amber-300/60">
                @else
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-blue-950 shadow-md ring-2 ring-amber-300/70">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8"></path><path d="M12 16v4"></path><path d="M9.5 9.5 8 11l1.5 1.5"></path><path d="m14.5 9.5 1.5 1.5-1.5 1.5"></path></svg>
                    </div>
                @endif
                <div class="leading-tight">
                    <p class="text-[10px] font-bold tracking-[0.2em] text-amber-300 uppercase">Kartu Tanda Anggota Resmi</p>
                    <p class="text-[15px] font-extrabold tracking-tight text-white">MGMP Informatika &amp; KKA</p>
                    <p class="text-[11px] font-medium text-cyan-100/90">SMK Kabupaten Mojokerto</p>
                </div>
            </div>

            <span class="relative z-10 shrink-0 rounded-full px-3 py-1 text-[10px] font-extrabold tracking-wider uppercase {{ $rolePill }}">
                {{ $roleLabel }}
            </span>
        </div>
        <div class="kta-gold-line h-[3.5px] w-full"></div>
    </div>

    {{-- Body Identitas Pearl White --}}
    <div class="relative z-10 flex flex-1 items-center gap-5 px-6 py-3">
        {{-- Foto 3x4 + Bingkai Emas/Teal/Blue --}}
        <div class="relative shrink-0">
            <div class="rounded-2xl bg-gradient-to-br from-amber-400 via-teal-500 to-blue-900 p-[2.5px] shadow-md">
                @if ($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="h-[152px] w-[114px] rounded-[13px] bg-white object-cover">
                @else
                    <div class="flex h-[152px] w-[114px] items-center justify-center rounded-[13px] bg-gradient-to-br from-blue-950 via-blue-800 to-teal-600 text-3xl font-extrabold text-white">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Detail Identitas --}}
        <div class="min-w-0 flex-1">
            <p class="text-[10px] font-bold tracking-[0.16em] text-teal-700 uppercase">Identitas Anggota</p>
            <h2 class="mt-0.5 truncate text-[21px] font-extrabold leading-tight tracking-tight text-slate-900">
                {{ $user->name }}
            </h2>
            <p class="mt-0.5 truncate text-[14px] font-bold text-blue-900">
                {{ $user->school_name ?: 'SMK Kabupaten Mojokerto' }}
            </p>

            <div class="mt-3 space-y-1.5 border-t border-slate-200/90 pt-2.5 text-[12px]">
                <div class="flex items-center gap-2">
                    <span class="w-11 shrink-0 font-semibold text-slate-400">NIP</span>
                    <span class="truncate font-mono font-bold text-slate-800">{{ $user->nip ?: '-' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-11 shrink-0 font-semibold text-slate-400">Email</span>
                    <span class="truncate font-medium text-slate-700">{{ $user->email }}</span>
                </div>
            </div>
        </div>

        {{-- Chip Pintar Emas Dekoratif --}}
        <div class="shrink-0 self-start pt-1" aria-hidden="true">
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
    <div class="relative z-10 flex shrink-0 items-center justify-between bg-[#071636] px-6 py-3 text-white">
        <div class="flex items-center gap-6">
            <div>
                <p class="text-[8px] font-semibold tracking-widest text-amber-300/90 uppercase">No. Anggota</p>
                <p class="font-mono text-[13px] font-bold tracking-wider text-white">{{ $memberCode }}</p>
            </div>
            <div class="h-6 w-px bg-white/15"></div>
            <div>
                <p class="text-[8px] font-semibold tracking-widest text-cyan-300/90 uppercase">Berlaku s.d.</p>
                <p class="text-[13px] font-bold text-white">Des {{ $validUntil }}</p>
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-0.5 text-[10px] font-bold tracking-wide text-emerald-300 ring-1 ring-emerald-400/40">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
            AKTIF
        </span>
    </div>
</div>
