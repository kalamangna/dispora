<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value'])]
class SiteSetting extends Model
{
    public const CACHE_KEY = 'site_settings_all';

    public const DEFAULT_ADDRESS = 'Jl. Bulu Kunyi, Kelurahan Balangnipa, Kecamatan Sinjai Utara, Kabupaten Sinjai, Sulawesi Selatan.';

    public const DEFAULT_PPID_PORTAL_URL = 'https://ppid.sinjaikab.go.id';

    public const DEFAULT_SP4N_LAPOR_URL = 'https://www.lapor.go.id';

    /** @var array<int, string> */
    public const CONTACT_KEYS = [
        'contact_address',
        'contact_phone',
        'contact_whatsapp',
        'contact_email',
        'contact_hours',
        'contact_map_url',
        'ppid_portal_url',
        'sp4n_lapor_url',
        'skm_url',
    ];

    /** @var array<string, string> */
    public const SOCIAL_PLATFORMS = [
        'social_instagram' => 'Instagram',
        'social_facebook' => 'Facebook',
        'social_youtube' => 'YouTube',
        'social_tiktok' => 'TikTok',
        'social_x' => 'X (Twitter)',
    ];

    /**
     * @return array<string, string>
     */
    public static function allCached(): array
    {
        try {
            /** @var array<string, string> $settings */
            $settings = Cache::rememberForever(self::CACHE_KEY, function (): array {
                return static::query()
                    ->pluck('value', 'key')
                    ->map(fn ($value) => trim((string) ($value ?? '')))
                    ->all();
            });

            return $settings;
        } catch (QueryException) {
            // Aman bila kode terpasang sebelum migrasi dijalankan di server.
            return [];
        }
    }

    public static function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function safeUrl(?string $url): ?string
    {
        $trimmed = trim((string) $url);
        if ($trimmed === '') {
            return null;
        }

        if (! filter_var($trimmed, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        return $trimmed;
    }

    public static function whatsappUrl(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number) ?? '';
        if ($digits === '' || strlen($digits) < 8) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        return 'https://wa.me/'.$digits;
    }

    public static function telHref(?string $phone): ?string
    {
        $cleaned = preg_replace('/[^0-9+]/', '', (string) $phone) ?? '';
        if ($cleaned === '' || strlen(preg_replace('/\D+/', '', $cleaned) ?? '') < 6) {
            return null;
        }

        return 'tel:'.$cleaned;
    }
}
