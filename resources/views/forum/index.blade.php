@extends('layouts.app')

@section('title', 'Forum Diskusi')
@section('og_title', 'Forum Diskusi & Tanya Jawab — MGMP Informatika & KKA SMK Kab. Mojokerto')
@section('og_description', 'Ruang tanya jawab, berbagi tips mengajar Informatika & KKA, diskusi teknis lab komputer, dan kurikulum bersama guru SMK Kabupaten Mojokerto.')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Komunitas Guru</p>
                    <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                        Forum Diskusi &amp; Tanya Jawab
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                        Tanyakan kendala mengajar Informatika, KKA/AI, perangkat lab, atau diskusikan kurikulum bersama sesama guru dan pembina MGMP.
                    </p>
                </div>

                @auth
                    <a href="{{ route('forum.create') }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-semibold text-white shadow-sm hover:from-blue-800 hover:to-teal-500">
                        + Buat Topik Baru
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white hover:bg-teal-600">
                        Masuk untuk Bertanya
                    </a>
                @endauth
            </div>

            {{-- Filter Kategori & Pencarian --}}
            <form method="GET" action="{{ route('forum.index') }}" class="mt-6 space-y-4">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('forum.index', array_filter(['q' => $search, 'status' => $statusFilter !== 'all' ? $statusFilter : null])) }}" class="inline-flex min-h-[40px] items-center rounded-xl px-3.5 text-xs font-semibold transition {{ $selectedCategory === '' ? 'bg-blue-900 text-white' : 'border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100' }}">
                        Semua
                    </a>
                    @foreach ($categories as $key => $label)
                        <a href="{{ route('forum.index', array_filter(['kategori' => $key, 'q' => $search, 'status' => $statusFilter !== 'all' ? $statusFilter : null])) }}" class="inline-flex min-h-[40px] items-center rounded-xl px-3.5 text-xs font-semibold transition {{ $selectedCategory === $key ? 'bg-teal-600 text-white' : 'border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div class="flex flex-col gap-2.5 sm:flex-row">
                    @if ($selectedCategory !== '')
                        <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                    @endif
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari topik atau pertanyaan..." class="min-h-[44px] flex-1 rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">
                    <select name="status" class="min-h-[44px] rounded-xl border border-slate-300 bg-slate-50 px-3 text-sm text-slate-700 focus:border-teal-500 focus:bg-white focus:outline-none">
                        <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="solved" {{ $statusFilter === 'solved' ? 'selected' : '' }}>Sudah Terjawab</option>
                        <option value="unsolved" {{ $statusFilter === 'unsolved' ? 'selected' : '' }}>Belum Terjawab</option>
                    </select>
                    <button type="submit" class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white hover:bg-teal-600">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($topics->isEmpty())
            <x-empty-state
                title="Belum Ada Topik Diskusi"
                description="Mulai percakapan pertama dengan mengajukan pertanyaan atau berbagi tips mengajar Informatika & KKA."
                :action-url="auth()->check() ? route('forum.create') : route('login')"
                :action-label="auth()->check() ? 'Buat Topik Pertama' : 'Masuk untuk Mulai Diskusi'"
            />
        @else
            <div class="space-y-3.5">
                @foreach ($topics as $topic)
                    @php
                        $authorRoleBadge = match ($topic->user?->role) {
                            'pembina' => 'bg-violet-100 text-violet-800',
                            'super_admin' => 'bg-amber-100 text-amber-800',
                            'pengurus' => 'bg-teal-50 text-teal-700',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp
                    <article class="rounded-2xl border {{ $topic->is_pinned ? 'border-amber-300 bg-amber-50/30' : 'border-slate-200 bg-white' }} p-5 transition hover:border-teal-300 hover:shadow-md">
                        <div class="flex flex-wrap items-center gap-2 text-[11px]">
                            @if ($topic->is_pinned)
                                <span class="rounded-md bg-amber-400 px-2 py-0.5 font-extrabold text-slate-950 uppercase">Pinned</span>
                            @endif
                            <span class="rounded-md bg-blue-50 px-2 py-0.5 font-bold text-blue-900">
                                {{ $categories[$topic->category] ?? ucfirst($topic->category) }}
                            </span>
                            @if ($topic->is_solved)
                                <span class="rounded-md bg-emerald-50 px-2 py-0.5 font-bold text-emerald-700">✓ Terjawab</span>
                            @endif
                            <span class="ml-auto text-slate-400">{{ $topic->created_at?->diffForHumans() }}</span>
                        </div>

                        <h2 class="mt-2.5 text-base font-extrabold leading-snug text-slate-900 sm:text-lg">
                            <a href="{{ route('forum.show', $topic->slug) }}" class="hover:text-blue-900">
                                {{ $topic->title }}
                            </a>
                        </h2>
                        <p class="mt-1 line-clamp-2 text-sm text-slate-600">
                            {{ \Illuminate\Support\Str::limit(strip_tags($topic->body), 160) }}
                        </p>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-slate-800">{{ $topic->user->name ?? 'Anggota' }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ $authorRoleBadge }}">
                                    {{ str_replace('_', ' ', $topic->user->role ?? 'anggota') }}
                                </span>
                            </div>
                            <div class="flex items-center gap-4 text-slate-500">
                                <span><strong class="text-slate-800">{{ $topic->replies_count }}</strong> balasan</span>
                                <span><strong class="text-slate-800">{{ $topic->views_count }}</strong> dilihat</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $topics->links() }}
            </div>
        @endif
    </section>
@endsection
