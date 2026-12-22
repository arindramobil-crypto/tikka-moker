{{-- Fixed Bottom Navigation Bar (Native App Style) — Tampil di HP/Tablet (< lg) --}}
<nav
    aria-label="Navigasi Aplikasi Mobile"
    class="bottom-nav-bar fixed inset-x-0 bottom-0 z-40 border-t border-slate-200/80 bg-white/95 shadow-[0_-6px_24px_rgba(15,23,42,0.08)] backdrop-blur-lg lg:hidden"
>
    <div class="mx-auto grid h-16 max-w-lg grid-cols-5 items-center px-1">
        {{-- Beranda --}}
        <a
            href="{{ route('home') }}"
            class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold transition active:scale-95 {{ request()->routeIs('home') ? 'text-blue-900' : 'text-slate-500' }}"
        >
            <span class="flex h-7 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('home') ? 'bg-blue-100 text-blue-900' : '' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="{{ request()->routeIs('home') ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </span>
            <span>Beranda</span>
        </a>

        {{-- Berita --}}
        <a
            href="{{ route('berita.index') }}"
            class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold transition active:scale-95 {{ request()->routeIs('berita.*') || request()->routeIs('pengumuman.*') ? 'text-blue-900' : 'text-slate-500' }}"
        >
            <span class="flex h-7 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('berita.*') || request()->routeIs('pengumuman.*') ? 'bg-blue-100 text-blue-900' : '' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"></path><path d="M18 14h-8"></path><path d="M15 18h-5"></path></svg>
            </span>
            <span>Berita</span>
        </a>

        {{-- Bank Modul (Center Highlight Floating Pill) --}}
        <a
            href="{{ route('bank-modul.index') }}"
            class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-bold transition active:scale-95 {{ request()->routeIs('bank-modul.*') ? 'text-teal-700' : 'text-slate-600' }}"
        >
            <span class="-mt-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-900 to-teal-500 text-white shadow-lg shadow-teal-600/30 ring-4 ring-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path></svg>
            </span>
            <span>Modul</span>
        </a>

        {{-- Agenda --}}
        <a
            href="{{ route('agenda.index') }}"
            class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold transition active:scale-95 {{ request()->routeIs('agenda.*') ? 'text-blue-900' : 'text-slate-500' }}"
        >
            <span class="flex h-7 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('agenda.*') ? 'bg-blue-100 text-blue-900' : '' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </span>
            <span>Agenda</span>
        </a>

        {{-- Akun --}}
        @auth
            @php
                $accUrl = in_array(auth()->user()->role, ['super_admin', 'pengurus'], true)
                    ? route('panel.index')
                    : route('dashboard');
            @endphp
            <a
                href="{{ $accUrl }}"
                class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold text-teal-700 transition active:scale-95"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full bg-teal-50">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </span>
                <span>Akun</span>
            </a>
        @else
            <a
                href="{{ route('login') }}"
                class="flex flex-col items-center justify-center gap-0.5 py-1 text-[10px] font-semibold text-slate-500 transition active:scale-95"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                </span>
                <span>Masuk</span>
            </a>
        @endauth
    </div>
</nav>
