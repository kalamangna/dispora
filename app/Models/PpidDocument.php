<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'category',
    'year',
    'document_number',
    'responsible_unit',
    'description',
    'file_path',
    'file_size',
    'external_url',
    'is_published',
    'published_at',
])]
class PpidDocument extends Model
{
    public const CATEGORY_EXEMPT = 'dikecualikan';

    /** @var array<string, string> */
    public const CATEGORIES = [
        'berkala' => 'Berkala',
        'serta_merta' => 'Serta Merta',
        'setiap_saat' => 'Setiap Saat',
        'dikecualikan' => 'Dikecualikan',
    ];

    /** @var array<string, string> */
    public const CATEGORY_DESCRIPTIONS = [
        'berkala' => 'Rutin tiap 6 bulan.',
        'serta_merta' => 'Diumumkan segera bila mendesak.',
        'setiap_saat' => 'Tersedia setiap saat.',
        'dikecualikan' => 'Tertutup sesuai hukum.',
    ];

    /** @var array<string, string> */
    public const CATEGORY_BADGES = [
        'berkala' => 'navy',
        'serta_merta' => 'warning',
        'setiap_saat' => 'success',
        'dikecualikan' => 'danger',
    ];

    /** @var array<string, string> */
    public const CATEGORY_RULES = [
        'berkala' => 'navy',
        'serta_merta' => 'gold',
        'setiap_saat' => 'green',
        'dikecualikan' => 'accent',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'file_size' => 'integer',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function isExempt(): bool
    {
        return $this->category === self::CATEGORY_EXEMPT;
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function categoryBadge(): string
    {
        return self::CATEGORY_BADGES[$this->category] ?? 'neutral';
    }

    public function publicFileUrl(): ?string
    {
        if ($this->isExempt()) {
            return null;
        }

        $path = trim((string) $this->file_path);
        if ($path === '' || ! str_starts_with($path, '/documents/') || str_contains($path, '..')) {
            return null;
        }

        return $path;
    }

    public function safeExternalUrl(): ?string
    {
        if ($this->isExempt()) {
            return null;
        }

        return SiteSetting::safeUrl($this->external_url);
    }

    public function formattedFileSize(): ?string
    {
        if ($this->file_size === null || $this->file_size <= 0) {
            return null;
        }

        if ($this->file_size >= 1024 * 1024) {
            return number_format($this->file_size / (1024 * 1024), 1, ',', '.').' MB';
        }

        return max(1, (int) round($this->file_size / 1024)).' KB';
    }
}
