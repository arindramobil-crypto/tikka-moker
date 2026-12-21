@extends('layouts.panel')

@section('title', 'Pengaturan')
@section('heading', 'Pengaturan Website')

@section('content')
    <div class="mx-auto max-w-3xl">
        <p class="mb-5 text-sm text-slate-600">
            Perbarui identitas organisasi, alamat sekretariat, tautan grup WhatsApp resmi, dan deskripsi singkat website.
        </p>

        <form method="POST" action="{{ route('panel.admin.pengaturan.update') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            @csrf
            @method('PUT')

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
                <label for="site_name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Nama Organisasi <span class="text-rose-500">*</span>
                </label>
                <input
                    id="site_name"
                    name="site_name"
                    type="text"
                    required
                    value="{{ old('site_name', $settings['site_name'] ?? 'MGMP Informatika & KKA SMK Kabupaten Mojokerto') }}"
                    class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >
            </div>

            <div>
                <label for="site_tagline" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Deskripsi Singkat Website
                </label>
                <textarea
                    id="site_tagline"
                    name="site_tagline"
                    rows="3"
                    placeholder="Wadah kolaborasi guru Informatika & KKA SMK Kabupaten Mojokerto..."
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >{{ old('site_tagline', $settings['site_tagline'] ?? '') }}</textarea>
            </div>

            <div>
                <label for="secretariat_address" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Alamat Sekretariat
                </label>
                <textarea
                    id="secretariat_address"
                    name="secretariat_address"
                    rows="2"
                    placeholder="Nama sekolah, jalan, kecamatan, Kabupaten Mojokerto"
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                >{{ old('secretariat_address', $settings['secretariat_address'] ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="contact_email" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Email Sekretariat
                    </label>
                    <input
                        id="contact_email"
                        name="contact_email"
                        type="email"
                        value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                        placeholder="sekretariat@tikka-moker.org"
                        class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="whatsapp_group_url" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Link Grup WhatsApp Resmi
                    </label>
                    <input
                        id="whatsapp_group_url"
                        name="whatsapp_group_url"
                        type="url"
                        value="{{ old('whatsapp_group_url', $settings['whatsapp_group_url'] ?? '') }}"
                        placeholder="https://chat.whatsapp.com/..."
                        class="min-h-[44px] block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 focus:outline-none"
                    >
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button
                    type="submit"
                    class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-xl bg-gradient-to-r from-blue-900 to-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:from-blue-800 hover:to-teal-500"
                >
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
@endsection
