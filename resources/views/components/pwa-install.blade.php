{{-- Prompt Install Aplikasi PWA (Android Chrome & Petunjuk iPhone Safari) --}}
<div
    x-data="{
        deferredPrompt: null,
        showAndroid: false,
        showIos: false,
        dismissKey: 'mgmp_pwa_dismissed_at',
        init() {
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            if (isStandalone) return;

            const dismissedAt = parseInt(localStorage.getItem(this.dismissKey) || '0', 10);
            const sevenDays = 7 * 24 * 60 * 60 * 1000;
            if (dismissedAt && (Date.now() - dismissedAt) < sevenDays) return;

            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                this.deferredPrompt = e;
                this.showAndroid = true;
            });

            window.addEventListener('appinstalled', () => {
                this.showAndroid = false;
                this.deferredPrompt = null;
            });

            // iOS Safari hint (hanya di HP/iPad)
            const ua = window.navigator.userAgent;
            const isIos = /iPad|iPhone|iPod/.test(ua) && !window.MSStream;
            const isSafari = /Safari/.test(ua) && !/CriOS|FxiOS|OPiOS|EdgiOS/.test(ua);
            if (isIos && isSafari) {
                setTimeout(() => { this.showIos = true; }, 1800);
            }
        },
        async install() {
            if (!this.deferredPrompt) return;
            this.deferredPrompt.prompt();
            await this.deferredPrompt.userChoice;
            this.deferredPrompt = null;
            this.showAndroid = false;
        },
        dismiss() {
            this.showAndroid = false;
            this.showIos = false;
            localStorage.setItem(this.dismissKey, String(Date.now()));
        },
    }"
>
    {{-- Banner Install Android / Chrome --}}
    <div
        x-show="showAndroid"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-6"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-6"
        class="fixed right-3 bottom-22 left-3 z-40 mx-auto flex max-w-md items-center gap-3 rounded-2xl border border-cyan-300/30 bg-slate-950/95 p-3.5 text-white shadow-2xl backdrop-blur-lg lg:right-6 lg:bottom-6 lg:left-auto"
    >
        @if (!empty($siteSettings['site_logo']))
            <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-11 w-11 shrink-0 rounded-xl bg-white object-contain p-0.5">
        @else
            <img src="{{ asset('favicon.svg') }}" alt="Logo" class="h-11 w-11 shrink-0 rounded-xl">
        @endif

        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-extrabold text-white">Install Aplikasi MGMP</p>
            <p class="truncate text-xs text-cyan-200/85">Akses lebih cepat seperti aplikasi HP</p>
        </div>

        <button
            type="button"
            @click="install()"
            class="inline-flex min-h-[38px] shrink-0 cursor-pointer items-center rounded-xl bg-gradient-to-r from-teal-400 to-cyan-400 px-3.5 text-xs font-extrabold text-slate-950 transition hover:from-teal-300 hover:to-cyan-300"
        >
            Install
        </button>
        <button
            type="button"
            @click="dismiss()"
            aria-label="Tutup"
            class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg text-slate-400 hover:bg-white/10 hover:text-white"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>

    {{-- Petunjuk Install iPhone Safari --}}
    <div
        x-show="showIos"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-6"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="fixed right-3 bottom-22 left-3 z-40 mx-auto flex max-w-md items-center gap-3 rounded-2xl border border-cyan-300/30 bg-slate-950/95 p-3.5 text-white shadow-2xl backdrop-blur-lg lg:hidden"
    >
        @if (!empty($siteSettings['site_logo']))
            <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="Logo" class="h-10 w-10 shrink-0 rounded-xl bg-white object-contain p-0.5">
        @else
            <img src="{{ asset('favicon.svg') }}" alt="Logo" class="h-10 w-10 shrink-0 rounded-xl">
        @endif
        <div class="min-w-0 flex-1 text-xs leading-snug text-slate-200">
            <strong class="block text-sm text-white">Pasang di Layar Utama iPhone</strong>
            Ketuk tombol <strong>Bagikan (Share)</strong> lalu pilih <strong>Tambah ke Layar Utama</strong>.
        </div>
        <button type="button" @click="dismiss()" aria-label="Tutup" class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg text-slate-400 hover:bg-white/10 hover:text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>
</div>
