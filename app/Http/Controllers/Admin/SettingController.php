<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::allCached(),
            'socialPlatforms' => SiteSetting::SOCIAL_PLATFORMS,
            'defaultAddress' => SiteSetting::DEFAULT_ADDRESS,
            'defaultPpidPortalUrl' => SiteSetting::DEFAULT_PPID_PORTAL_URL,
            'defaultSp4nLaporUrl' => SiteSetting::DEFAULT_SP4N_LAPOR_URL,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $urlRule = ['nullable', 'string', 'max:255', 'url:http,https'];

        $validated = $request->validate([
            'contact_address' => ['nullable', 'string', 'max:500'],
            'contact_phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+\-\s()]+$/'],
            'contact_whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'contact_email' => ['nullable', 'email', 'max:120'],
            'contact_hours' => ['nullable', 'string', 'max:150'],
            'contact_map_url' => $urlRule,
            'ppid_portal_url' => $urlRule,
            'sp4n_lapor_url' => $urlRule,
            'skm_url' => $urlRule,
            'social_instagram' => $urlRule,
            'social_facebook' => $urlRule,
            'social_youtube' => $urlRule,
            'social_tiktok' => $urlRule,
            'social_x' => $urlRule,
        ], [
            'contact_phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, tanda +, -, atau tanda kurung.',
            'contact_whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda +, -, atau tanda kurung.',
            'contact_email.email' => 'Format alamat email tidak valid.',
            'contact_map_url.url' => 'Tautan peta harus diawali http:// atau https://.',
            'ppid_portal_url.url' => 'Tautan PPID Utama harus diawali http:// atau https://.',
            'sp4n_lapor_url.url' => 'Awali tautan SP4N-LAPOR! dengan http:// atau https://.',
            'skm_url.url' => 'Awali tautan SKM dengan http:// atau https://.',
            'social_instagram.url' => 'Tautan Instagram harus diawali http:// atau https://.',
            'social_facebook.url' => 'Tautan Facebook harus diawali http:// atau https://.',
            'social_youtube.url' => 'Tautan YouTube harus diawali http:// atau https://.',
            'social_tiktok.url' => 'Tautan TikTok harus diawali http:// atau https://.',
            'social_x.url' => 'Tautan X harus diawali http:// atau https://.',
        ]);

        $keys = array_merge(SiteSetting::CONTACT_KEYS, array_keys(SiteSetting::SOCIAL_PLATFORMS));

        $changedCount = 0;

        foreach ($keys as $key) {
            $value = trim((string) ($validated[$key] ?? ''));
            $setting = SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value !== '' ? $value : null],
            );

            if ($setting->wasRecentlyCreated || $setting->wasChanged()) {
                $changedCount++;
            }
        }

        SiteSetting::forgetCache();

        $summary = $changedCount > 0
            ? "Mengubah {$changedCount} kolom pengaturan kontak dan media sosial."
            : 'Menyimpan pengaturan tanpa perubahan nilai.';

        AuditLog::record(
            AuditLog::MODULE_SETTINGS,
            AuditLog::ACTION_UPDATED,
            $summary,
        );

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan kontak dan media sosial berhasil disimpan.');
    }
}
