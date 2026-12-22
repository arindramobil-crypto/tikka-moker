@extends($layout)

@section('title', 'Profil Saya')
@section('heading', 'Profil Saya & Keamanan')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        {{-- Kartu Profil --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">Informasi Akun</h2>
                <p class="mt-1 text-sm text-slate-500">Perbarui nama lengkap, asal SMK, NIP, serta foto profil Anda.</p>
            </div>

            @if ($errors->hasAny(['name', 'school_name', 'nip', 'avatar']))
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach (['name', 'school_name', 'nip', 'avatar'] as $field)
                            @foreach ($errors->get($field) as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                    @if ($user->avatar)
                        <img
                            src="{{ asset('storage/' . $user->avatar) }}"
                            alt="Foto profil {{ $user->name }}"
                            class="h-20 w-20 rounded-2xl border border-slate-200 object-cover"
                        >
                    @else
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-900 to-teal-600 text-2xl font-extrabold text-white">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="flex-1 space-y-2">
                        <label for="avatar" class="block text-sm font-semibold text-slate-700">Foto Profil</label>
                        <input
                            id="avatar"
                            name="avatar"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-900 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-teal-600"
                        >
                        <p class="text-xs text-slate-500">Format JPG, PNG, atau WebP (maks. 2 MB).</p>
                        @if ($user->avatar)
                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-rose-600">
                                <input type="checkbox" name="remove_avatar" value="1" class="h-3.5 w-3.5 rounded border-slate-300 text-rose-600">
                                Hapus foto profil saat ini
                            </label>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            value="{{ old('name', $user->name) }}"
                            class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            disabled
                            value="{{ $user->email }}"
                            class="min-h-[44px] block w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 text-sm text-slate-500"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="school_name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Asal SMK <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="school_name"
                            name="school_name"
                            type="text"
                            required
                            value="{{ old('school_name', $user->school_name) }}"
                            class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="nip" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            NIP <span class="text-xs font-normal text-slate-400">(opsional)</span>
                        </label>
                        <input
                            id="nip"
                            name="nip"
                            type="text"
                            value="{{ old('nip', $user->nip) }}"
                            placeholder="Kosongkan jika belum ada"
                            class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500"
                    >
                        Simpan Profil
                    </button>
                </div>
            </form>
        </section>

        {{-- Kartu Ganti Kata Sandi --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">Ganti Kata Sandi</h2>
                <p class="mt-1 text-sm text-slate-500">Gunakan kata sandi kuat minimal 8 karakter untuk menjaga keamanan akun Anda.</p>
            </div>

            @if ($errors->hasAny(['current_password', 'password']))
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach (['current_password', 'password'] as $field)
                            @foreach ($errors->get($field) as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profil.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="min-h-[44px] block w-full max-w-md rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                    >
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Min. 8 karakter"
                            class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi baru"
                            class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-blue-900 px-6 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-600"
                    >
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
