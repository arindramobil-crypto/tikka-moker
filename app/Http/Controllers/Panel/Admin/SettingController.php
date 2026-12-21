<?php

namespace App\Http\Controllers\Panel\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        ];

        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->all();

        return view('panel.admin.pengaturan', [
            'settings' => $settings,
        ]);
    }

    /**
     * Update the website settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'secretariat_address' => ['nullable', 'string', 'max:500'],
            'whatsapp_group_url' => ['nullable', 'url', 'max:500'],
            'site_tagline' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ], [
            'site_name.required' => 'Nama organisasi wajib diisi.',
            'whatsapp_group_url.url' => 'Format tautan grup WhatsApp tidak valid (gunakan https://...).',
            'contact_email.email' => 'Format email kontak tidak valid.',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Memperbarui pengaturan website MGMP.',
            'created_at' => now(),
        ]);

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
