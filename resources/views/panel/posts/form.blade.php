@extends('layouts.panel')

@section('title', ($post ? 'Edit ' : 'Tambah ') . $label)
@section('heading', ($post ? 'Edit ' : 'Tambah ') . $label)

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route($routePrefix . '.index') }}" class="mb-4 inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-blue-900 hover:text-teal-700">
            &larr; Kembali ke daftar {{ strtolower($label) }}
        </a>

        <form
            method="POST"
            action="{{ $post ? route($routePrefix . '.update', $post) : route($routePrefix . '.store') }}"
            enctype="multipart/form-data"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8"
        >
            @csrf
            @if ($post)
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Judul {{ $label }} <span class="text-rose-500">*</span>
                </label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    required
                    value="{{ old('title', $post?->title) }}"
                    placeholder="Masukkan judul yang jelas dan informatif"
                    class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >
                <p class="mt-1 text-xs text-slate-400">Slug URL akan dibuat otomatis dari judul.</p>
            </div>

            <div>
                <label for="thumbnail" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Gambar Thumbnail <span class="text-xs font-normal text-slate-400">(opsional)</span>
                </label>
                @if ($post?->thumbnail)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="Thumbnail saat ini" class="h-36 w-auto rounded-xl border border-slate-200 object-cover">
                    </div>
                @endif
                <input
                    id="thumbnail"
                    name="thumbnail"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-900 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-teal-600"
                >
                <p class="mt-1 text-xs text-slate-500">
                    Maksimal 2 MB. Format JPG, PNG, atau <strong>WebP (direkomendasikan agar ringan saat dimuat)</strong>.
                </p>
            </div>

            <div
                class="min-w-0 overflow-hidden"
                x-data="{
                    showSymbols: false,
                    showHtml: false,
                    symbols: ['★', '✓', '✔', '➤', '➜', '•', '📌', '📢', '📅', '📍', '🕒', '🎯', '💡', '🏆', '📚', '💻', '🤖', '🎓', '⚠️', '🔗', '📞', '✨', '🔥', '🎉'],
                    init() {
                        const raw = this.$refs.hidden.value || '';
                        if (raw && !/<[a-z][\s\S]*>/i.test(raw)) {
                            this.$refs.editor.innerHTML = raw.replace(/\n/g, '<br>');
                        } else {
                            this.$refs.editor.innerHTML = raw;
                        }
                    },
                    sync() {
                        if (!this.showHtml) {
                            this.$refs.hidden.value = this.$refs.editor.innerHTML;
                        } else {
                            this.$refs.editor.innerHTML = this.$refs.hidden.value;
                        }
                    },
                    cmd(command, value = null) {
                        this.$refs.editor.focus();
                        document.execCommand(command, false, value);
                        this.sync();
                    },
                    insertSymbol(sym) {
                        this.$refs.editor.focus();
                        document.execCommand('insertText', false, sym);
                        this.sync();
                    },
                    handlePaste(e) {
                        // Clean pasted HTML from Word/ChatGPT/Gemini so layout & dark mode never break
                        const html = (e.clipboardData || window.clipboardData).getData('text/html');
                        if (!html) return;
                        e.preventDefault();
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        doc.querySelectorAll('script, style, meta, link').forEach(el => el.remove());
                        doc.querySelectorAll('*').forEach(el => {
                            el.removeAttribute('style');
                            el.removeAttribute('class');
                            el.removeAttribute('width');
                            el.removeAttribute('height');
                        });
                        const allowed = doc.body.innerHTML;
                        document.execCommand('insertHTML', false, allowed);
                        this.sync();
                    },
                    cleanFormat() {
                        this.$refs.editor.focus();
                        const text = this.$refs.editor.innerText || '';
                        this.$refs.editor.innerHTML = text.replace(/\n/g, '<br>');
                        this.sync();
                    },
                    toggleHtml() {
                        if (!this.showHtml) {
                            this.$refs.hidden.value = this.$refs.editor.innerHTML;
                        } else {
                            this.$refs.editor.innerHTML = this.$refs.hidden.value;
                        }
                        this.showHtml = !this.showHtml;
                    },
                }"
            >
                <label for="content" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Isi {{ $label }} <span class="text-rose-500">*</span>
                </label>

                {{-- Toolbar Format Huruf, Ukuran, Warna, & Simbol --}}
                <div class="flex flex-wrap items-center gap-1 rounded-t-xl border border-b-0 border-slate-300 bg-slate-50 p-2">
                    <button type="button" @click="cmd('formatBlock', 'h2')" class="min-h-[34px] cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-extrabold text-slate-800 hover:bg-blue-50" title="Judul Besar">H2</button>
                    <button type="button" @click="cmd('formatBlock', 'h3')" class="min-h-[34px] cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-bold text-slate-800 hover:bg-blue-50" title="Subjudul">H3</button>
                    <button type="button" @click="cmd('formatBlock', 'p')" class="min-h-[34px] cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-medium text-slate-700 hover:bg-blue-50" title="Paragraf Normal">Normal</button>

                    <span class="mx-1 h-5 w-px bg-slate-300"></span>

                    <button type="button" @click="cmd('bold')" class="min-h-[34px] w-8 cursor-pointer rounded-lg border border-slate-200 bg-white text-xs font-black text-slate-900 hover:bg-blue-50" title="Tebal">B</button>
                    <button type="button" @click="cmd('italic')" class="min-h-[34px] w-8 cursor-pointer rounded-lg border border-slate-200 bg-white text-xs italic font-semibold text-slate-900 hover:bg-blue-50" title="Miring">I</button>
                    <button type="button" @click="cmd('underline')" class="min-h-[34px] w-8 cursor-pointer rounded-lg border border-slate-200 bg-white text-xs underline font-semibold text-slate-900 hover:bg-blue-50" title="Garis Bawah">U</button>
                    <button type="button" @click="cmd('strikeThrough')" class="min-h-[34px] w-8 cursor-pointer rounded-lg border border-slate-200 bg-white text-xs line-through text-slate-700 hover:bg-blue-50" title="Coret">S</button>

                    <span class="mx-1 h-5 w-px bg-slate-300"></span>

                    <button type="button" @click="cmd('foreColor', '#1e3a8a')" class="flex h-[34px] w-[34px] cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white hover:bg-blue-50" title="Warna Royal Blue"><span class="h-4 w-4 rounded-full bg-blue-900"></span></button>
                    <button type="button" @click="cmd('foreColor', '#0d9488')" class="flex h-[34px] w-[34px] cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white hover:bg-teal-50" title="Warna Teal"><span class="h-4 w-4 rounded-full bg-teal-600"></span></button>
                    <button type="button" @click="cmd('foreColor', '#d97706')" class="flex h-[34px] w-[34px] cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white hover:bg-amber-50" title="Warna Emas/Amber"><span class="h-4 w-4 rounded-full bg-amber-600"></span></button>

                    <span class="mx-1 h-5 w-px bg-slate-300"></span>

                    <button type="button" @click="cmd('insertUnorderedList')" class="min-h-[34px] cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-700 hover:bg-blue-50" title="Daftar Poin">• List</button>
                    <button type="button" @click="cmd('insertOrderedList')" class="min-h-[34px] cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-700 hover:bg-blue-50" title="Daftar Nomor">1. List</button>
                    <button type="button" @click="cmd('formatBlock', 'blockquote')" class="min-h-[34px] cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-700 hover:bg-blue-50" title="Kutipan">&ldquo; Kutipan</button>

                    <span class="mx-1 h-5 w-px bg-slate-300"></span>

                    <button type="button" @click="showSymbols = !showSymbols" :class="showSymbols ? 'bg-teal-600 text-white border-teal-600' : 'bg-white text-teal-700 border-teal-200'" class="min-h-[34px] cursor-pointer rounded-lg border px-2.5 text-xs font-bold hover:opacity-90" title="Sisipkan Simbol / Emoji">
                        ★ Simbol
                    </button>
                    <button type="button" @click="cleanFormat()" class="min-h-[34px] cursor-pointer rounded-lg border border-rose-200 bg-white px-2.5 text-[11px] font-semibold text-rose-600 hover:bg-rose-50" title="Bersihkan format berlebih hasil copy-paste">
                        Bersihkan
                    </button>
                    <button type="button" @click="toggleHtml()" class="ml-auto min-h-[34px] cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] font-semibold text-slate-500 hover:bg-slate-100" x-text="showHtml ? 'Mode Visual' : 'HTML'">HTML</button>
                </div>

                {{-- Picker Karakter & Simbol --}}
                <div x-show="showSymbols" x-cloak class="flex flex-wrap gap-1.5 border-x border-slate-300 bg-teal-50/60 p-2.5">
                    <template x-for="sym in symbols" :key="sym">
                        <button
                            type="button"
                            @click="insertSymbol(sym)"
                            class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-base transition hover:scale-110 hover:border-teal-400"
                            x-text="sym"
                        ></button>
                    </template>
                </div>

                {{-- Area Editor Visual (auto-wrap, no horizontal overflow, tanpa garis merah spellcheck) --}}
                <div
                    x-ref="editor"
                    x-show="!showHtml"
                    contenteditable="true"
                    spellcheck="false"
                    @input="sync()"
                    @blur="sync()"
                    @paste="handlePaste($event)"
                    class="post-rich-content max-h-[420px] min-h-[260px] w-full overflow-x-hidden overflow-y-auto break-words rounded-b-xl border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                ></div>

                {{-- Textarea Sinkronisasi & Mode HTML --}}
                <textarea
                    id="content"
                    x-ref="hidden"
                    x-show="showHtml"
                    name="content"
                    rows="11"
                    required
                    @input="if (showHtml) $refs.editor.innerHTML = $el.value"
                    placeholder="Tuliskan isi lengkap {{ strtolower($label) }} di sini..."
                    class="block w-full rounded-b-xl border border-slate-300 bg-slate-950 px-4 py-3 font-mono text-xs leading-relaxed text-cyan-200 focus:border-teal-500 focus:outline-none"
                >{{ old('content', $post?->content) }}</textarea>
            </div>

            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <input
                    id="is_published"
                    name="is_published"
                    type="checkbox"
                    value="1"
                    {{ old('is_published', $post ? $post->is_published : true) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                >
                <label for="is_published" class="cursor-pointer text-sm font-medium text-slate-700">
                    Publikasikan sekarang (tampilkan di halaman publik)
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a
                    href="{{ route($routePrefix . '.index') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500"
                >
                    {{ $post ? 'Simpan Perubahan' : 'Publikasikan ' . $label }}
                </button>
            </div>
        </form>
    </div>
@endsection
