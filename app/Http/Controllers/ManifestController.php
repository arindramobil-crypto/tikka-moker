<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class ManifestController extends Controller
{
    /**
     * Serve a dynamic PWA webmanifest using the uploaded MGMP logo.
     */
    public function show(): JsonResponse
    {
        $logo = null;
        try {
            $logo = Setting::where('key', 'site_logo')->value('value');
        } catch (\Throwable) {
            $logo = null;
        }

        if ($logo) {
            $ext = strtolower(pathinfo($logo, PATHINFO_EXTENSION));
            $mime = match ($ext) {
                'jpg', 'jpeg' => 'image/jpeg',
                'webp' => 'image/webp',
                default => 'image/png',
            };
            $iconUrl = asset('storage/' . $logo);
            $icons = [
                ['src' => $iconUrl, 'sizes' => '192x192', 'type' => $mime, 'purpose' => 'any'],
                ['src' => $iconUrl, 'sizes' => '512x512', 'type' => $mime, 'purpose' => 'any'],
                ['src' => $iconUrl, 'sizes' => '512x512', 'type' => $mime, 'purpose' => 'maskable'],
            ];
        } else {
            $icons = [
                ['src' => asset('favicon.svg'), 'sizes' => 'any', 'type' => 'image/svg+xml', 'purpose' => 'any maskable'],
            ];
        }

        return response()->json([
            'name' => 'MGMP Informatika & KKA SMK Kab. Mojokerto',
            'short_name' => 'MGMP TI-KKA',
            'description' => 'Portal resmi Guru Informatika & KKA SMK Kabupaten Mojokerto.',
            'start_url' => '/',
            'scope' => '/',
            'display' => 'standalone',
            'background_color' => '#071636',
            'theme_color' => '#071636',
            'orientation' => 'portrait-primary',
            'icons' => $icons,
        ])->header('Content-Type', 'application/manifest+json; charset=UTF-8');
    }
}
