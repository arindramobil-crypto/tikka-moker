@props([
    'title' => 'Belum Ada Data',
    'description' => 'Data yang Anda cari belum tersedia saat ini.',
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="9" y1="15" x2="15" y2="15"></line>
        </svg>
    </div>
    <h3 class="mt-4 text-base font-bold text-slate-800">{{ $title }}</h3>
    <p class="mt-1.5 max-w-md text-sm leading-relaxed text-slate-500">{{ $description }}</p>

    @if ($actionUrl && $actionLabel)
        <a
            href="{{ $actionUrl }}"
            class="mt-5 inline-flex min-h-[44px] items-center rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white transition hover:bg-teal-600"
        >
            {{ $actionLabel }}
        </a>
    @endif
</div>
