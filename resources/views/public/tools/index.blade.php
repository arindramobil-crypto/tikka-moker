@extends('layouts.app')

@section('title', 'Pojok Kuis & Mini Tools AI')
@section('og_title', 'Pojok Kuis & Mini Tools AI Guru/Siswa — tikka-moker.org')
@section('og_description', 'Gratis tanpa login! Prompt Builder Modul Ajar AI, Kuis Cepat Informatika & KKA dengan pembahasan, Konverter Bilangan, dan Kalkulator Subnet IPv4.')

@section('content')
    <section class="hero-animated-bg relative overflow-hidden text-white">
        <div class="animate-float-slow pointer-events-none absolute -top-20 right-0 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <span class="inline-flex items-center gap-2 rounded-full border border-cyan-300/30 bg-cyan-400/10 px-3.5 py-1 text-xs font-bold text-cyan-200 uppercase">
                Gratis Tanpa Login
            </span>
            <h1 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-4xl">
                Pojok <span class="text-cyan-300">Kuis &amp; Mini Tools AI</span>
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-blue-100/85 sm:text-base">
                Alat praktis harian untuk Guru &amp; Siswa SMK: buat prompt Modul Ajar AI dalam hitungan detik, uji pemahaman lewat Kuis Informatika &amp; KKA, serta kalkulator praktis laboratorium.
            </p>
        </div>
    </section>

    <section
        class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="pojokTools()"
    >
        {{-- Tab Selector --}}
        <div class="mb-8 flex flex-wrap gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-xs">
            <button
                type="button"
                @click="tab = 'prompt'"
                :class="tab === 'prompt' ? 'bg-gradient-to-r from-blue-900 to-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                class="inline-flex min-h-[44px] flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl px-4 text-xs font-bold transition sm:flex-none sm:text-sm"
            >
                <span>✨ Prompt Modul Ajar AI</span>
            </button>
            <button
                type="button"
                @click="tab = 'quiz'"
                :class="tab === 'quiz' ? 'bg-gradient-to-r from-blue-900 to-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                class="inline-flex min-h-[44px] flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl px-4 text-xs font-bold transition sm:flex-none sm:text-sm"
            >
                <span>🎯 Kuis Informatika &amp; KKA</span>
            </button>
            <button
                type="button"
                @click="tab = 'lab'"
                :class="tab === 'lab' ? 'bg-gradient-to-r from-blue-900 to-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                class="inline-flex min-h-[44px] flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl px-4 text-xs font-bold transition sm:flex-none sm:text-sm"
            >
                <span>🧮 Kalkulator Lab &amp; Koding</span>
            </button>
            <a
                href="https://lab.tikka-moker.org"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-2 rounded-xl bg-emerald-50 px-4 text-xs font-extrabold text-emerald-800 ring-1 ring-emerald-200 transition hover:bg-emerald-600 hover:text-white sm:ml-auto sm:flex-none sm:text-sm"
            >
                <span>⚡ PicoSim Lab (Pi Pico) &nearr;</span>
            </a>
        </div>

        {{-- TAB 1: PROMPT BUILDER MODUL AJAR AI --}}
        <div x-show="tab === 'prompt'" x-transition class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Generator Prompt AI untuk Guru</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Pilih parameter di bawah, lalu salin prompt siap pakai ke Gemini atau ChatGPT.</p>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">Mata Pelajaran</label>
                    <select x-model="p.subject" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 text-sm">
                        <option>Informatika</option>
                        <option>KKA (Koding dan Kecerdasan Artifisial)</option>
                        <option>Rekayasa Perangkat Lunak (RPL)</option>
                        <option>Teknik Komputer &amp; Jaringan (TKJ)</option>
                        <option>Desain Komunikasi Visual (DKV)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-700">Kelas / Fase</label>
                        <select x-model="p.grade" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 text-sm">
                            <option>Kelas X (Fase E)</option>
                            <option>Kelas XI (Fase F)</option>
                            <option>Kelas XII (Fase F)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-700">Durasi</label>
                        <select x-model="p.duration" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 text-sm">
                            <option>2 JP (90 menit)</option>
                            <option>4 JP (180 menit)</option>
                            <option>6 JP (270 menit)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">Topik / Materi Pokok</label>
                    <input type="text" x-model="p.topic" placeholder="Contoh: Berpikir Komputasional / Dasar Machine Learning" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 text-sm">
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-700">Model Pembelajaran</label>
                        <select x-model="p.model" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 text-sm">
                            <option>Project-Based Learning (PjBL)</option>
                            <option>Problem-Based Learning (PBL)</option>
                            <option>Discovery Learning</option>
                            <option>Teaching Factory (TeFa)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-700">Output yang Diminta</label>
                        <select x-model="p.output" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 text-sm">
                            <option>Modul Ajar Lengkap + LKPD + Rubrik</option>
                            <option>LKPD Praktik Laboratorium</option>
                            <option>Kisi-Kisi &amp; 10 Soal HOTS + Kunci</option>
                            <option>Ide Projek Mini AI untuk Siswa SMK</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div>
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-slate-900">Hasil Prompt Siap Pakai</h3>
                        <span x-show="promptCopied" x-cloak class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-bold text-teal-700">✓ Tersalin!</span>
                    </div>
                    <textarea
                        readonly
                        rows="12"
                        :value="generatedPrompt()"
                        class="w-full rounded-xl border border-slate-200 bg-slate-950 p-4 font-mono text-xs leading-relaxed text-cyan-100 focus:outline-none"
                    ></textarea>
                </div>

                <div class="mt-4 flex flex-wrap gap-2.5">
                    <button
                        type="button"
                        @click="copyPrompt()"
                        class="inline-flex min-h-[44px] flex-1 cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-5 text-sm font-bold text-white hover:opacity-95"
                    >
                        Salin Prompt
                    </button>
                    <a
                        href="https://gemini.google.com/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50"
                    >
                        Buka Gemini &nearr;
                    </a>
                    <a
                        href="https://chatgpt.com/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50"
                    >
                        Buka ChatGPT &nearr;
                    </a>
                </div>
            </div>
        </div>

        {{-- TAB 2: KUIS CEPAT INFORMATIKA & KKA --}}
        <div x-show="tab === 'quiz'" x-cloak x-transition class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            {{-- Layar Awal Kuis --}}
            <div x-show="quizState === 'start'" class="text-center">
                <span class="inline-flex rounded-full bg-teal-50 px-3 py-1 text-xs font-bold text-teal-700 uppercase">Uji Pemahaman Seru</span>
                <h2 class="mt-3 text-2xl font-extrabold text-slate-900">Kuis Cepat Informatika &amp; KKA</h2>
                <p class="mt-2 text-sm text-slate-500">Cocok untuk ice breaking di kelas atau latihan mandiri siswa SMK lengkap dengan pembahasan instan.</p>

                <div class="mx-auto mt-6 grid max-w-md grid-cols-1 gap-3 text-left sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-700">Kategori Soal</label>
                        <select x-model="qCategory" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3 text-sm">
                            <option value="all">Semua Kategori</option>
                            <option value="informatika">Informatika</option>
                            <option value="kka">KKA &amp; AI</option>
                            <option value="jaringan">Jaringan &amp; Lab</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-700">Jumlah Soal</label>
                        <select x-model.number="qCount" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3 text-sm">
                            <option :value="5">5 Soal Cepat</option>
                            <option :value="10">10 Soal Lengkap</option>
                        </select>
                    </div>
                </div>

                <button
                    type="button"
                    @click="startQuiz()"
                    class="mt-6 inline-flex min-h-[48px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-8 text-sm font-extrabold text-white shadow-md hover:opacity-95"
                >
                    Mulai Kuis Sekarang &rarr;
                </button>
            </div>

            {{-- Layar Soal Aktif --}}
            <div x-show="quizState === 'playing'" x-cloak>
                <div class="mb-4 flex items-center justify-between text-xs font-bold">
                    <span class="rounded-md bg-blue-50 px-2.5 py-1 text-blue-900" x-text="currentQ()?.catLabel"></span>
                    <span class="text-slate-500">Soal <span x-text="qIndex + 1"></span> / <span x-text="quizQuestions.length"></span></span>
                </div>
                <div class="mb-6 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-blue-900 to-teal-500 transition-all duration-300" :style="'width: ' + (((qIndex + 1) / quizQuestions.length) * 100) + '%'"></div>
                </div>

                <h3 class="text-lg font-extrabold leading-snug text-slate-900 sm:text-xl" x-text="currentQ()?.q"></h3>

                <div class="mt-5 space-y-2.5">
                    <template x-for="(opt, i) in currentQ()?.opts || []" :key="i">
                        <button
                            type="button"
                            :disabled="selectedOpt !== null"
                            @click="chooseOption(i)"
                            :class="optionClass(i)"
                            class="flex min-h-[48px] w-full cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 text-left text-sm font-semibold transition"
                        >
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-xs font-extrabold text-slate-700" x-text="['A','B','C','D'][i]"></span>
                            <span x-text="opt"></span>
                        </button>
                    </template>
                </div>

                <div x-show="selectedOpt !== null" x-cloak class="mt-5 rounded-xl border border-teal-200 bg-teal-50 p-4 text-sm text-teal-900">
                    <p class="font-extrabold" x-text="selectedOpt === currentQ()?.ans ? '✓ Jawaban Benar!' : '✗ Kurang Tepat'"></p>
                    <p class="mt-1 text-xs leading-relaxed sm:text-sm" x-text="currentQ()?.exp"></p>
                </div>

                <div x-show="selectedOpt !== null" class="mt-5 flex justify-end">
                    <button
                        type="button"
                        @click="nextQuestion()"
                        class="inline-flex min-h-[44px] cursor-pointer items-center rounded-xl bg-blue-900 px-6 text-sm font-bold text-white hover:bg-teal-600"
                        x-text="qIndex + 1 < quizQuestions.length ? 'Soal Berikutnya →' : 'Lihat Skor Akhir'"
                    ></button>
                </div>
            </div>

            {{-- Layar Skor Akhir --}}
            <div x-show="quizState === 'done'" x-cloak class="text-center">
                <p class="text-xs font-bold tracking-widest text-teal-700 uppercase">Hasil Akhir</p>
                <p class="mt-2 bg-gradient-to-r from-blue-900 to-teal-600 bg-clip-text text-6xl font-extrabold text-transparent" x-text="scorePercent()"></p>
                <p class="mt-2 text-lg font-extrabold text-slate-900" x-text="scorePredicate()"></p>
                <p class="mt-1 text-sm text-slate-500">Benar <strong x-text="score"></strong> dari <strong x-text="quizQuestions.length"></strong> soal.</p>

                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <button type="button" @click="quizState = 'start'" class="inline-flex min-h-[44px] cursor-pointer items-center rounded-xl bg-blue-900 px-5 text-sm font-bold text-white hover:bg-teal-600">
                        Main Lagi
                    </button>
                    <a
                        :href="'https://wa.me/?text=' + encodeURIComponent('Skor Kuis Informatika & KKA saya: ' + scorePercent() + '/100 (' + scorePredicate() + ')! Coba juga di https://tikka-moker.org/pojok-tools')"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] items-center rounded-xl bg-emerald-600 px-5 text-sm font-bold text-white hover:bg-emerald-700"
                    >
                        Bagikan Skor ke WhatsApp
                    </a>
                </div>
            </div>
        </div>

        {{-- TAB 3: KALKULATOR LAB & KODING --}}
        <div x-show="tab === 'lab'" x-cloak x-transition class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Konverter Bilangan --}}
            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Konverter Bilangan Instan</h2>
                    <p class="text-xs text-slate-500">Ketik angka desimal untuk langsung melihat Biner, Oktal, dan Heksadesimal.</p>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">Bilangan Desimal (Basis 10)</label>
                    <input type="number" min="0" x-model="decInput" placeholder="Contoh: 192" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-4 font-mono text-sm">
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl bg-blue-50 p-3.5">
                        <p class="text-[10px] font-bold text-blue-900 uppercase">Biner (2)</p>
                        <p class="mt-1 break-all font-mono text-sm font-extrabold text-slate-900" x-text="convBase(2)"></p>
                    </div>
                    <div class="rounded-xl bg-teal-50 p-3.5">
                        <p class="text-[10px] font-bold text-teal-800 uppercase">Oktal (8)</p>
                        <p class="mt-1 break-all font-mono text-sm font-extrabold text-slate-900" x-text="convBase(8)"></p>
                    </div>
                    <div class="rounded-xl bg-amber-50 p-3.5">
                        <p class="text-[10px] font-bold text-amber-800 uppercase">Hex (16)</p>
                        <p class="mt-1 break-all font-mono text-sm font-extrabold text-slate-900" x-text="convBase(16)"></p>
                    </div>
                </div>
            </div>

            {{-- Kalkulator Subnet IPv4 --}}
            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Kalkulator Subnet IPv4</h2>
                    <p class="text-xs text-slate-500">Hitung cepat Network ID, Broadcast, Subnet Mask, dan jumlah host valid.</p>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="mb-1 block text-xs font-bold text-slate-700">Alamat IP</label>
                        <input type="text" x-model="ipInput" placeholder="192.168.10.25" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 font-mono text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-700">CIDR (/)</label>
                        <input type="number" min="8" max="30" x-model.number="cidrInput" class="min-h-[44px] w-full rounded-xl border border-slate-300 bg-slate-50 px-3 font-mono text-sm">
                    </div>
                </div>
                <template x-if="subnetInfo()">
                    <dl class="space-y-2 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs sm:text-sm">
                        <div class="flex justify-between"><dt class="text-slate-500">Subnet Mask</dt><dd class="font-mono font-bold text-slate-900" x-text="subnetInfo().mask"></dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Network ID</dt><dd class="font-mono font-bold text-blue-900" x-text="subnetInfo().network"></dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Broadcast</dt><dd class="font-mono font-bold text-amber-700" x-text="subnetInfo().broadcast"></dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Range Host</dt><dd class="font-mono font-bold text-teal-700" x-text="subnetInfo().range"></dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Total Host Valid</dt><dd class="font-mono font-extrabold text-slate-900" x-text="subnetInfo().hosts"></dd></div>
                    </dl>
                </template>
            </div>
        </div>
    </section>

    <script>
        function pojokTools() {
            const bank = [
                { cat: 'informatika', catLabel: 'Informatika', q: 'Memecah masalah besar menjadi bagian-bagian kecil yang lebih mudah diselesaikan disebut?', opts: ['Abstraksi', 'Dekomposisi', 'Pengenalan Pola', 'Algoritma'], ans: 1, exp: 'Dekomposisi adalah teknik berpikir komputasional untuk membagi persoalan kompleks menjadi sub-masalah kecil.' },
                { cat: 'informatika', catLabel: 'Informatika', q: 'Bilangan desimal 13 jika dikonversi ke dalam bilangan biner adalah?', opts: ['1011', '1100', '1101', '1110'], ans: 2, exp: '13 = 8 + 4 + 1 = 1101 dalam basis 2 (biner).' },
                { cat: 'informatika', catLabel: 'Informatika', q: 'Struktur data yang menganut prinsip LIFO (Last In, First Out) adalah?', opts: ['Queue', 'Stack', 'Tree', 'Array'], ans: 1, exp: 'Stack (tumpukan) mengeluarkan data yang terakhir masuk terlebih dahulu (LIFO).' },
                { cat: 'informatika', catLabel: 'Informatika', q: 'Komponen utama komputer yang bertugas mengeksekusi instruksi program adalah?', opts: ['RAM', 'SSD', 'CPU', 'PSU'], ans: 2, exp: 'CPU (Central Processing Unit) adalah otak pemrosesan instruksi.' },
                { cat: 'kka', catLabel: 'KKA & AI', q: 'Proses memberikan instruksi yang jelas dan spesifik kepada AI generatif disebut?', opts: ['Debugging', 'Prompt Engineering', 'Compiling', 'Encryption'], ans: 1, exp: 'Prompt Engineering membantu AI menghasilkan keluaran yang lebih akurat dan relevan.' },
                { cat: 'kka', catLabel: 'KKA & AI', q: 'Jenis Machine Learning yang belajar dari data berlabel (input & target jawaban) adalah?', opts: ['Supervised Learning', 'Unsupervised Learning', 'Clustering', 'Random Search'], ans: 0, exp: 'Supervised Learning menggunakan data latih yang sudah memiliki label jawaban.' },
                { cat: 'kka', catLabel: 'KKA & AI', q: 'Tipe data Python untuk menyimpan teks seperti "SMK Mojokerto" adalah?', opts: ['int', 'float', 'bool', 'str'], ans: 3, exp: 'Tipe data string (str) digunakan untuk menyimpan karakter/teks di Python.' },
                { cat: 'kka', catLabel: 'KKA & AI', q: 'Istilah ketika model AI menghasilkan jawaban yang terdengar meyakinkan padahal faktanya salah adalah?', opts: ['Overfitting', 'Halusinasi AI', 'Latency', 'Tokenisasi'], ans: 1, exp: 'Halusinasi AI terjadi saat model mengarang fakta sehingga guru & siswa wajib memverifikasi hasil AI.' },
                { cat: 'kka', catLabel: 'KKA & AI', q: 'Kata kunci untuk membuat fungsi baru di bahasa Python adalah?', opts: ['function', 'func', 'def', 'fn'], ans: 2, exp: 'Python menggunakan kata kunci def untuk mendefinisikan sebuah fungsi.' },
                { cat: 'jaringan', catLabel: 'Jaringan & Lab', q: 'Subnet mask standar untuk prefix /24 adalah?', opts: ['255.255.0.0', '255.255.255.0', '255.255.255.128', '255.255.255.252'], ans: 1, exp: 'Prefix /24 berarti 24 bit pertama bernilai 1, yaitu 255.255.255.0.' },
                { cat: 'jaringan', catLabel: 'Jaringan & Lab', q: 'Perangkat jaringan yang bertugas meneruskan paket antar jaringan berbeda (segmen IP berbeda) adalah?', opts: ['Switch Layer 2', 'Hub', 'Router', 'Repeater'], ans: 2, exp: 'Router bekerja pada Layer 3 (Network) untuk merutekan paket antar jaringan berbeda.' },
                { cat: 'jaringan', catLabel: 'Jaringan & Lab', q: 'Protokol yang digunakan untuk memberikan alamat IP secara otomatis ke komputer klien adalah?', opts: ['DNS', 'HTTP', 'FTP', 'DHCP'], ans: 3, exp: 'DHCP (Dynamic Host Configuration Protocol) mengalokasikan IP otomatis.' },
            ];

            return {
                tab: 'prompt',
                // Prompt builder
                p: {
                    subject: 'KKA (Koding dan Kecerdasan Artifisial)',
                    grade: 'Kelas X (Fase E)',
                    duration: '4 JP (180 menit)',
                    topic: 'Pengenalan Kecerdasan Artifisial & Prompt Engineering',
                    model: 'Project-Based Learning (PjBL)',
                    output: 'Modul Ajar Lengkap + LKPD + Rubrik',
                },
                promptCopied: false,
                generatedPrompt() {
                    return `Bertindaklah sebagai ahli kurikulum SMK Indonesia dan guru profesional.\n\nBuatkan ${this.p.output} dengan detail berikut:\n- Mata Pelajaran: ${this.p.subject}\n- Kelas/Fase: ${this.p.grade}\n- Topik/Materi: ${this.p.topic || '[Isi Topik]'}\n- Model Pembelajaran: ${this.p.model}\n- Alokasi Waktu: ${this.p.duration}\n- Konteks: SMK di Kabupaten Mojokerto (ketersediaan lab komputer/internet standar).\n\nFormat penyajian:\n1. Identitas & Tujuan Pembelajaran yang terukur.\n2. Kegiatan Awal, Inti (sesuai sintaks ${this.p.model}), dan Penutup.\n3. Diferensiasi sederhana bagi siswa cepat & siswa yang butuh pendampingan.\n4. Asesmen autentik, rubrik penilaian jelas, dan refleksi.\nGunakan bahasa Indonesia yang rapi, praktis, dan siap langsung dipakai mengajar.`;
                },
                copyPrompt() {
                    navigator.clipboard?.writeText(this.generatedPrompt()).then(() => {
                        this.promptCopied = true;
                        setTimeout(() => this.promptCopied = false, 2500);
                    });
                },

                // Quiz
                qCategory: 'all',
                qCount: 5,
                quizState: 'start',
                quizQuestions: [],
                qIndex: 0,
                selectedOpt: null,
                score: 0,
                startQuiz() {
                    let pool = bank.filter(item => this.qCategory === 'all' || item.cat === this.qCategory);
                    pool = pool.sort(() => Math.random() - 0.5);
                    this.quizQuestions = pool.slice(0, Math.min(this.qCount, pool.length));
                    this.qIndex = 0;
                    this.selectedOpt = null;
                    this.score = 0;
                    this.quizState = 'playing';
                },
                currentQ() { return this.quizQuestions[this.qIndex] || null; },
                chooseOption(i) {
                    if (this.selectedOpt !== null) return;
                    this.selectedOpt = i;
                    if (i === this.currentQ()?.ans) this.score++;
                },
                optionClass(i) {
                    if (this.selectedOpt === null) return 'border-slate-200 bg-white hover:border-teal-400 hover:bg-teal-50/40';
                    const ans = this.currentQ()?.ans;
                    if (i === ans) return 'border-emerald-500 bg-emerald-50 text-emerald-900';
                    if (i === this.selectedOpt && i !== ans) return 'border-rose-400 bg-rose-50 text-rose-900';
                    return 'border-slate-200 bg-slate-50 opacity-60';
                },
                nextQuestion() {
                    if (this.qIndex + 1 < this.quizQuestions.length) {
                        this.qIndex++;
                        this.selectedOpt = null;
                    } else {
                        this.quizState = 'done';
                    }
                },
                scorePercent() {
                    return this.quizQuestions.length ? Math.round((this.score / this.quizQuestions.length) * 100) : 0;
                },
                scorePredicate() {
                    const p = this.scorePercent();
                    if (p === 100) return 'Sempurna! Master Informatika & KKA!';
                    if (p >= 80) return 'Hebat Sekali! Siap Mengajar & Praktik!';
                    if (p >= 60) return 'Bagus! Sedikit lagi sempurna!';
                    return 'Ayo coba lagi untuk meningkatkan skor!';
                },

                // Lab tools
                decInput: '192',
                convBase(base) {
                    const n = parseInt(this.decInput, 10);
                    if (isNaN(n) || n < 0) return '-';
                    return n.toString(base).toUpperCase();
                },
                ipInput: '192.168.10.25',
                cidrInput: 24,
                subnetInfo() {
                    const parts = this.ipInput.trim().split('.').map(Number);
                    const cidr = parseInt(this.cidrInput, 10);
                    if (parts.length !== 4 || parts.some(p => isNaN(p) || p < 0 || p > 255) || isNaN(cidr) || cidr < 8 || cidr > 30) {
                        return null;
                    }
                    const ipInt = ((parts[0] << 24) >>> 0) + (parts[1] << 16) + (parts[2] << 8) + parts[3];
                    const maskInt = (0xFFFFFFFF << (32 - cidr)) >>> 0;
                    const netInt = (ipInt & maskInt) >>> 0;
                    const bcastInt = (netInt | (~maskInt >>> 0)) >>> 0;
                    const toIp = (num) => [(num >>> 24) & 255, (num >>> 16) & 255, (num >>> 8) & 255, num & 255].join('.');
                    const hosts = Math.max(0, Math.pow(2, 32 - cidr) - 2);
                    return {
                        mask: toIp(maskInt),
                        network: toIp(netInt),
                        broadcast: toIp(bcastInt),
                        range: `${toIp(netInt + 1)} – ${toIp(bcastInt - 1)}`,
                        hosts: hosts.toLocaleString('id-ID'),
                    };
                },
            };
        }
    </script>
@endsection
