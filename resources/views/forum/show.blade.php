@extends('layouts.app')

@section('title', $topic->title)
@section('og_title', $topic->title . ' — Forum MGMP')
@section('og_description', \Illuminate\Support\Str::limit(strip_tags($topic->body), 155))

@section('content')
    @php
        $user = auth()->user();
        $isMod = $user && in_array($user->role, ['super_admin', 'pengurus', 'pembina'], true);
        $canManageTopic = $user && ($user->id === $topic->user_id || $isMod);
    @endphp

    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('forum.index') }}" class="mb-5 inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 hover:text-teal-700">
            &larr; Kembali ke Forum Diskusi
        </a>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Topik Utama --}}
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                @if ($topic->is_pinned)
                    <span class="rounded-md bg-amber-400 px-2.5 py-0.5 font-extrabold text-slate-950 uppercase">Pinned</span>
                @endif
                <span class="rounded-md bg-blue-50 px-2.5 py-0.5 font-bold text-blue-900">
                    {{ $categories[$topic->category] ?? ucfirst($topic->category) }}
                </span>
                @if ($topic->is_solved)
                    <span class="rounded-md bg-emerald-50 px-2.5 py-0.5 font-bold text-emerald-700">✓ Terjawab</span>
                @endif
                <span class="ml-auto text-slate-400">{{ $topic->views_count }} kali dilihat</span>
            </div>

            <h1 class="mt-4 text-2xl font-extrabold leading-tight text-slate-900 sm:text-3xl">
                {{ $topic->title }}
            </h1>

            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <span class="font-bold text-slate-800">{{ $topic->user->name ?? 'Anggota' }}</span>
                <span>&bull;</span>
                <span>{{ $topic->user->school_name ?: 'SMK Kabupaten Mojokerto' }}</span>
                <span>&bull;</span>
                <span>{{ $topic->created_at?->translatedFormat('d F Y, H:i') }}</span>
            </div>

            <div class="mt-6 border-t border-slate-100 pt-6 text-base leading-relaxed text-slate-700">
                {!! nl2br(e($topic->body)) !!}
            </div>

            @if ($canManageTopic)
                <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                    <form method="POST" action="{{ route('forum.solved', $topic) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100">
                            {{ $topic->is_solved ? 'Buka Kembali Topik' : 'Tandai Terjawab' }}
                        </button>
                    </form>
                    @if ($isMod)
                        <form method="POST" action="{{ route('forum.pin', $topic) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl border border-amber-200 bg-amber-50 px-3.5 text-xs font-semibold text-amber-800 hover:bg-amber-100">
                                {{ $topic->is_pinned ? 'Lepas Sematkan' : 'Sematkan (Pin)' }}
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('forum.destroy', $topic) }}" onsubmit="return confirm('Hapus topik diskusi ini beserta semua balasannya?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex min-h-[38px] cursor-pointer items-center rounded-xl border border-rose-200 bg-rose-50 px-3.5 text-xs font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                            Hapus Topik
                        </button>
                    </form>
                </div>
            @endif
        </article>

        {{-- Daftar Balasan --}}
        <section class="mt-8">
            <h2 class="mb-4 text-lg font-extrabold text-slate-900">{{ $topic->replies->count() }} Balasan</h2>

            <div class="space-y-4">
                @forelse ($topic->replies as $reply)
                    @php
                        $replyRoleBadge = match ($reply->user?->role) {
                            'pembina' => 'bg-violet-100 text-violet-800',
                            'super_admin' => 'bg-amber-100 text-amber-800',
                            'pengurus' => 'bg-teal-50 text-teal-700',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp
                    <div class="rounded-2xl border {{ $reply->is_best_answer ? 'border-emerald-300 bg-emerald-50/40' : 'border-slate-200 bg-white' }} p-5 shadow-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900">{{ $reply->user->name ?? 'Anggota' }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ $replyRoleBadge }}">
                                    {{ str_replace('_', ' ', $reply->user->role ?? 'anggota') }}
                                </span>
                                @if ($reply->is_best_answer)
                                    <span class="rounded-full bg-emerald-600 px-2.5 py-0.5 text-[10px] font-bold text-white uppercase">★ Jawaban Terbaik</span>
                                @endif
                            </div>
                            <span class="text-slate-400">{{ $reply->created_at?->diffForHumans() }}</span>
                        </div>

                        <div class="mt-3 text-sm leading-relaxed text-slate-700 sm:text-[15px]">
                            {!! nl2br(e($reply->body)) !!}
                        </div>

                        @if ($canManageTopic || ($user && $user->id === $reply->user_id))
                            <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                                @if ($canManageTopic && ! $reply->is_best_answer)
                                    <form method="POST" action="{{ route('forum.best-answer', [$topic, $reply]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="cursor-pointer rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 hover:bg-emerald-100">
                                            Tandai Jawaban Terbaik
                                        </button>
                                    </form>
                                @endif
                                @if ($user && ($user->id === $reply->user_id || $isMod))
                                    <form method="POST" action="{{ route('forum.reply.destroy', [$topic, $reply]) }}" onsubmit="return confirm('Hapus balasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cursor-pointer rounded-lg bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700 hover:bg-rose-100">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-500">
                        Belum ada balasan. Jadilah yang pertama membantu atau menanggapi topik ini!
                    </p>
                @endforelse
            </div>
        </section>

        {{-- Form Balas --}}
        <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            @auth
                <h3 class="text-base font-bold text-slate-900">Tulis Balasan</h3>
                <form method="POST" action="{{ route('forum.reply', $topic) }}" class="mt-4 space-y-4">
                    @csrf
                    @error('body')
                        <p class="text-sm font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                    <textarea name="body" rows="4" required placeholder="Tuliskan jawaban, solusi, atau tanggapan Anda..." class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-teal-500 focus:bg-white focus:outline-none">{{ old('body') }}</textarea>
                    <button type="submit" class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-semibold text-white hover:from-blue-800 hover:to-teal-500">
                        Kirim Balasan
                    </button>
                </form>
            @else
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <p class="text-sm text-slate-600">Masuk dengan akun guru MGMP aktif untuk ikut berdiskusi atau menjawab topik ini.</p>
                    <a href="{{ route('login') }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-xl bg-blue-900 px-5 text-sm font-semibold text-white hover:bg-teal-600">
                        Masuk ke Akun
                    </a>
                </div>
            @endauth
        </section>
    </div>
@endsection
