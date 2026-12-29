<?php

namespace App\Http\Controllers\Panel\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display the website settings form.
     */
    public function index(): View
    {
        $keys = [
            'site_name',
            'secretariat_address',
            'whatsapp_group_url',
            'site_tagline',
            'contact_email',
            'site_logo',
            'hero_banner',
            'profile_about',
            'profile_vision',
            'profile_mission',
        ];

        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->all();

        return view('panel.admin.pengaturan', [
            'settings' => $settings,
        ]);
    }

    /**
     * Update the website settings, logo, and hero banner.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'secretariat_address' => ['nullable', 'string', 'max:500'],
            'whatsapp_group_url' => ['nullable', 'url', 'max:500', 'regex:/^https?:\/\//i'],
            'site_tagline' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'profile_about' => ['nullable', 'string', 'max:3000'],
            'profile_vision' => ['nullable', 'string', 'max:1000'],
            'profile_mission' => ['nullable', 'string', 'max:3000'],
            'site_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'hero_banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_hero_banner' => ['nullable', 'boolean'],
        ], [
            'site_name.required' => 'Nama organisasi wajib diisi.',
            'whatsapp_group_url.url' => 'Format tautan grup WhatsApp tidak valid (gunakan https://...).',
            'contact_email.email' => 'Format email kontak tidak valid.',
            'site_logo.image' => 'File logo harus berupa gambar.',
            'site_logo.max' => 'Ukuran logo maksimal 1 MB.',
            'hero_banner.image' => 'File banner hero harus berupa gambar.',
            'hero_banner.max' => 'Ukuran banner hero maksimal 2 MB.',
        ]);

        foreach (['site_name', 'secretariat_address', 'whatsapp_group_url', 'site_tagline', 'contact_email', 'profile_about', 'profile_vision', 'profile_mission'] as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $validated[$key] ?? '']
            );
        }

        $this->handleImageSetting($request, 'site_logo', 'remove_logo', 'branding');
        $this->handleImageSetting($request, 'hero_banner', 'remove_hero_banner', 'branding');

        Cache::forget('site.settings');

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Memperbarui pengaturan website, logo, dan banner MGMP.',
            'created_at' => now(),
        ]);

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }

    /**
     * Handle uploading or removing an image setting cleanly.
     */
    protected function handleImageSetting(Request $request, string $settingKey, string $removeFlag, string $directory): void
    {
        $existing = Setting::where('key', $settingKey)->value('value');

        if ($request->boolean($removeFlag) && $existing) {
            Storage::disk('public')->delete($existing);
            Setting::updateOrCreate(['key' => $settingKey], ['value' => '']);
            $existing = null;
        }

        if ($request->hasFile($settingKey)) {
            if ($existing) {
                Storage::disk('public')->delete($existing);
            }
            $path = $request->file($settingKey)->store($directory, 'public');
            Setting::updateOrCreate(['key' => $settingKey], ['value' => $path]);
        }
    }
}
