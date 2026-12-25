@extends('layouts.app')

@section('title', 'Profil MGMP')
@section('og_title', 'Profil MGMP Informatika & KKA SMK Kabupaten Mojokerto')
@section('og_description', 'Mengenal lebih dekat tentang organisasi, visi, misi, program kerja, pengurus inti, dan sekretariat resmi MGMP Informatika & KKA SMK Kabupaten Mojokerto.')

@php
    $defaultAbout = "Musyawarah Guru Mata Pelajaran (MGMP) Informatika & Koding dan Kecerdasan Artifisial (KKA) SMK Kabupaten Mojokerto merupakan wadah profesional bagi seluruh guru pengampu Informatika dan KKA di SMK negeri maupun swasta se-Kabupaten Mojokerto.\n\nKami hadir untuk memperkuat kolaborasi antarguru, menyelaraskan perangkat ajar sesuai perkembangan kurikulum dan teknologi industri, serta mendorong lahirnya pembelajaran vokasi yang inovatif, adaptif, dan berpusat pada peserta didik.";

    $defaultVision = "Terwujudnya komunitas Guru Informatika & KKA SMK Kabupaten Mojokerto yang profesional, kolaboratif, inovatif, dan adaptif terhadap perkembangan teknologi digital serta kecerdasan artifisial.";

    $defaultMission = "Meningkatkan kompetensi pedagogik dan profesional guru melalui workshop, pelatihan, dan berbagi praktik baik.\nMenyusun, mengkurasi, dan membagikan perangkat ajar Informatika, modul KKA, kisi-kisi asesmen, serta media laboratorium secara terbuka di Bank Modul.\nMemfasilitasi sinergi dan komunikasi aktif antarguru SMK negeri dan swasta se-Kabupaten Mojokerto.\nMendorong pemanfaatan teknologi informasi dan kecerdasan artifisial secara etis, kreatif, dan produktif dalam pembelajaran SMK.";

    $aboutText = trim($siteSettings['profile_about'] ?? '') !== '' ? $siteSettings['profile_about'] : $defaultAbout;
    $visionText = trim($siteSettings['profile_vision'] ?? '') !== '' ? $siteSettings['profile_vision'] : $defaultVision;
    $missionRaw = trim($siteSettings['profile_mission'] ?? '') !== '' ? $siteSettings['profile_mission'] : $defaultMission;
    $missions = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $missionRaw))));
@endphp

@section('content')
    {{-- Hero Header Profil --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-teal-900 text-white">
        <div class="pointer-events-none absolute -top-24 right-0 h-72 w-72 rounded-full bg-cyan-400/15 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 -left-16 h-64 w-64 rounded-full bg-teal-400/15 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">
            <div class="flex flex-col items-start gap-6 md:flex-row md:items-center">
                @if (!empty($siteSettings['site_logo']))
                    <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo MGMP" class="h-20 w-20 shrink-0 rounded-2xl bg-white object-contain p-1.5 shadow-xl ring-2 ring-amber-300/60 sm:h-24 sm:w-24">
                @else
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-400 to-cyan-500 shadow-xl ring-2 ring-white/25 sm:h-24 sm:w-24">
                        <svg class="h-10 w-10 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8"></path><path d="M12 16v4"></path><path d="M9.5 9.5 8 11l1.5 1.5"></path><path d="m14.5 9.5 1.5 1.5-1.5 1.5"></path></svg>
                    </div>
                @endif

                <div>
                    <span class="inline-flex rounded-full border border-amber-300/40 bg-amber-300/10 px-3 py-1 text-xs font-bold tracking-wider text-amber-300 uppercase">
                        Profil Organisasi
                    </span>
                    <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-white sm:text-4xl">
                        {{ $siteSettings['site_name'] ?? 'MGMP Informatika & KKA SMK Kabupaten Mojokerto' }}
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm text-blue-100/85 sm:text-base">
                        {{ $siteSettings['site_tagline'] ?? 'Wadah kolaborasi, inovasi, dan berbagi perangkat ajar Guru Informatika & KKA SMK se-Kabupaten Mojokerto.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl space-y-14 px-4 py-12 sm:px-6 lg:px-8">
        {{-- 1. Tentang MGMP + Statistik Ringkas --}}
        <section class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 lg:col-span-2">
                <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Mengenal Kami</p>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900">1. Tentang MGMP</h2>
                <div class="mt-4 space-y-4 text-base leading-relaxed text-slate-700">
                    {!! nl2br(e($aboutText)) !!}
                </div>
            </div>

            <div class="flex flex-col justify-between gap-4 rounded-3xl border border-slate-200 bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 p-6 text-white shadow-sm sm:p-8">
                <div>
                    <p class="text-xs font-bold tracking-widest text-cyan-300 uppercase">Ringkasan Komunitas</p>
                    <h3 class="mt-1 text-lg font-bold text-white">Angka Terkini</h3>
                </div>
                <div class="space-y-4">
                    <div class="rounded-2xl bg-white/10 p-4 backdrop-blur">
                        <p class="text-3xl font-extrabold text-cyan-300">{{ number_format($stats['active_teachers']) }}</p>
                        <p class="text-xs text-blue-100/80">Guru Anggota Aktif</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 backdrop-blur">
                        <p class="text-3xl font-extrabold text-teal-300">{{ number_format($stats['total_resources']) }}</p>
                        <p class="text-xs text-blue-100/80">Modul Ajar Terkurasi</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 backdrop-blur">
                        <p class="text-3xl font-extrabold text-amber-300">{{ number_format($stats['total_posts']) }}</p>
                        <p class="text-xs text-blue-100/80">Berita &amp; Pengumuman</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Visi & 3. Misi --}}
        <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Visi --}}
            <div class="relative overflow-hidden rounded-3xl border border-teal-200 bg-gradient-to-br from-teal-50 via-white to-cyan-50 p-6 shadow-xs sm:p-8">
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-blue-900 via-teal-500 to-amber-400"></div>
                <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Arah Tujuan</p>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900">2. Visi</h2>
                <blockquote class="mt-5 rounded-2xl border-l-4 border-teal-600 bg-white p-5 text-base font-semibold leading-relaxed text-slate-800 shadow-xs sm:text-lg">
                    &ldquo;{{ $visionText }}&rdquo;
                </blockquote>
            </div>

            {{-- Misi --}}
            <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-amber-400 via-teal-500 to-blue-900"></div>
                <p class="text-xs font-bold tracking-widest text-blue-900 uppercase">Langkah Strategis</p>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900">3. Misi</h2>
                <ol class="mt-5 space-y-3">
                    @foreach ($missions as $idx => $mission)
                        <li class="flex items-start gap-3.5 rounded-2xl bg-slate-50 p-3.5">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-900 to-teal-600 text-xs font-extrabold text-white">
                                {{ $idx + 1 }}
                            </span>
                            <span class="text-sm leading-relaxed text-slate-700 sm:text-[15px]">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- 4. Program Kerja & Fokus Utama --}}
        <section>
            <div class="mb-6">
                <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Ruang Lingkup</p>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900">4. Fokus &amp; Program Kerja Utama</h2>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-900">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path></svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Bank Modul Kolaboratif</h3>
                    <p class="mt-1.5 text-sm text-slate-600">Kurasi perangkat ajar Informatika, modul KKA, kisi-kisi, dan SOP lab komputer yang siap pakai.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Pengembangan KKA &amp; AI</h3>
                    <p class="mt-1.5 text-sm text-slate-600">Penyelarasan pembelajaran Koding &amp; Kecerdasan Artifisial sesuai kebutuhan industri vokasi.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"></circle><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path></svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Workshop &amp; E-Sertifikat</h3>
                    <p class="mt-1.5 text-sm text-slate-600">Pelatihan rutin berkala lengkap dengan daftar hadir daring dan penerbitan E-Sertifikat resmi.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path></svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Jejaring Guru SMK</h3>
                    <p class="mt-1.5 text-sm text-slate-600">Sinergi aktif antar pendidik SMK negeri dan swasta dengan Kartu Tanda Anggota terverifikasi QR.</p>
                </div>
            </div>
        </section>

        {{-- 5. Pembina, Pengurus & Semua Anggota (Slider Responsif) --}}
        @if ($members->isNotEmpty())
            @php
                $memberCount = $members->count();
                $pembinaCount = $members->where('role', 'pembina')->count();
                $pengurusCount = $members->whereIn('role', ['super_admin', 'pengurus'])->count();
                $anggotaCount = $members->where('role', 'anggota')->count();
            @endphp
            <section
                x-data="{
                    filter: 'all',
                    paused: false,
                    timer: null,
                    init() {
                        if ({{ $memberCount }} > 3) {
                            this.timer = setInterval(() => {
                                if (!this.paused) this.slideNext(true);
                            }, 4000);
                        }
                    },
                    setFilter(role) {
                        this.filter = role;
                        this.$nextTick(() => {
                            if (this.$refs.track) this.$refs.track.scrollTo({ left: 0, behavior: 'smooth' });
                        });
                    },
                    slidePrev() {
                        const track = this.$refs.track;
                        if (!track) return;
                        track.scrollBy({ left: -Math.max(track.clientWidth * 0.8, 300), behavior: 'smooth' });
                    },
                    slideNext(loop = false) {
                        const track = this.$refs.track;
                        if (!track) return;
                        const maxScroll = track.scrollWidth - track.clientWidth;
                        if (loop && track.scrollLeft >= maxScroll - 8) {
                            track.scrollTo({ left: 0, behavior: 'smooth' });
                        } else {
                            track.scrollBy({ left: Math.max(track.clientWidth * 0.8, 300), behavior: 'smooth' });
                        }
                    },
                    matches(role) {
                        if (this.filter === 'all') return true;
                        if (this.filter === 'pengurus') return role === 'super_admin' || role === 'pengurus';
                        return role === this.filter;
                    },
                }"
                @mouseenter="paused = true"
                @mouseleave="paused = false"
                @touchstart.passive="paused = true"
            >
                <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Struktur &amp; Komunitas</p>
                        <h2 class="mt-1 text-2xl font-extrabold text-slate-900">5. Pembina, Pengurus &amp; Anggota</h2>
                        <p class="mt-1 text-xs text-slate-500">Geser ke samping atau gunakan tombol panah untuk melihat seluruh {{ $memberCount }} anggota aktif.</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="slidePrev()"
                            aria-label="Geser kiri"
                            class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-xs transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 active:scale-95"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m15 18-6-6 6-6"></path></svg>
                        </button>
                        <button
                            type="button"
                            @click="slideNext(false)"
                            aria-label="Geser kanan"
                            class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-xs transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 active:scale-95"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m9 18 6-6-6-6"></path></svg>
                        </button>
                    </div>
                </div>

                {{-- Filter Peran Ringkas --}}
                <div class="mb-4 flex flex-wrap gap-2">
                    <button type="button" @click="setFilter('all')" :class="filter === 'all' ? 'bg-blue-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl px-3.5 text-xs font-bold transition">
                        Semua ({{ $memberCount }})
                    </button>
                    @if ($pembinaCount > 0)
                        <button type="button" @click="setFilter('pembina')" :class="filter === 'pembina' ? 'bg-violet-700 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl px-3.5 text-xs font-bold transition">
                            Pembina ({{ $pembinaCount }})
                        </button>
                    @endif
                    <button type="button" @click="setFilter('pengurus')" :class="filter === 'pengurus' ? 'bg-teal-600 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl px-3.5 text-xs font-bold transition">
                        Pengurus ({{ $pengurusCount }})
                    </button>
                    <button type="button" @click="setFilter('anggota')" :class="filter === 'anggota' ? 'bg-blue-700 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl px-3.5 text-xs font-bold transition">
                        Anggota ({{ $anggotaCount }})
                    </button>
                </div>

                {{-- Slider Track Horizontal (Tidak Memanjangkan / Melebarkan Halaman) --}}
                <div class="relative overflow-hidden">
                    <div
                        x-ref="track"
                        class="flex snap-x snap-mandatory gap-4 overflow-x-auto pb-3 scroll-smooth"
                        style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent;"
                    >
                        @foreach ($members as $member)
                            <div
                                x-show="matches('{{ $member->role }}')"
                                x-transition
                                class="flex w-[275px] shrink-0 snap-start items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-teal-300 hover:shadow-md sm:w-[300px]"
                            >
                                @if ($member->avatar)
                                    <img src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}" loading="lazy" class="h-14 w-14 shrink-0 rounded-2xl border border-slate-200 object-cover">
                                @else
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-900 to-teal-600 text-xl font-extrabold text-white">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="inline-block rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ match ($member->role) {
                                        'pembina' => 'bg-violet-100 text-violet-800',
                                        'super_admin' => 'bg-amber-100 text-amber-800',
                                        'pengurus' => 'bg-teal-50 text-teal-700',
                                        default => 'bg-blue-50 text-blue-800',
                                    } }}">
                                        {{ match ($member->role) {
                                            'pembina' => 'Pembina MGMP',
                                            'super_admin' => 'Admin / Koordinator',
                                            'pengurus' => 'Pengurus Inti',
                                            default => 'Anggota Aktif',
                                        } }}
                                    </span>
                                    <h3 class="mt-1 truncate text-sm font-bold text-slate-900">{{ $member->name }}</h3>
                                    <p class="truncate text-xs text-slate-500">{{ $member->school_name ?: 'SMK Kabupaten Mojokerto' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- 6. Sekretariat & Kontak Resmi --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                <div>
                    <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Hubungi Kami</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900">6. Sekretariat &amp; Kontak Resmi</h2>
                    @if (!empty($siteSettings['secretariat_address']))
                        <p class="mt-3 text-sm text-slate-700">{{ $siteSettings['secretariat_address'] }}</p>
                    @endif
                    @if (!empty($siteSettings['contact_email']))
                        <p class="mt-1 text-sm font-semibold text-teal-700">
                            <a href="mailto:{{ $siteSettings['contact_email'] }}" class="hover:underline">{{ $siteSettings['contact_email'] }}</a>
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap gap-3">
                    @if (!empty($siteSettings['whatsapp_group_url']))
                        <a href="{{ $siteSettings['whatsapp_group_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[46px] items-center justify-center rounded-xl bg-emerald-600 px-5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            Grup WhatsApp Resmi &nearr;
                        </a>
                    @endif
                    <a href="{{ route('register') }}" class="inline-flex min-h-[46px] items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-semibold text-white transition hover:from-blue-800 hover:to-teal-500">
                        Gabung Menjadi Anggota
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection
