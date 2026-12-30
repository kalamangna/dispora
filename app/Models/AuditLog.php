<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Throwable;

#[Fillable([
    'user_id',
    'actor_name',
    'actor_username',
    'module',
    'action',
    'subject_type',
    'subject_id',
    'subject_label',
    'summary',
    'ip_address',
    'user_agent',
    'created_at',
])]
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    public const MODULE_AUTH = 'auth';

    public const MODULE_POSTS = 'posts';

    public const MODULE_PROFILES = 'profiles';

    public const MODULE_PPID_DOCUMENTS = 'ppid_documents';

    public const MODULE_PPID_REQUESTS = 'ppid_requests';

    public const MODULE_SETTINGS = 'settings';

    public const MODULE_USERS = 'users';

    public const ACTION_LOGIN = 'login';

    public const ACTION_LOGIN_FAILED = 'login_failed';

    public const ACTION_LOGOUT = 'logout';

    public const ACTION_CREATED = 'created';

    public const ACTION_UPDATED = 'updated';

    public const ACTION_DELETED = 'deleted';

    public const ACTION_DOWNLOADED = 'downloaded';

    /** @var array<string, string> */
    public const MODULES = [
        self::MODULE_AUTH => 'Autentikasi',
        self::MODULE_POSTS => 'Berita',
        self::MODULE_PROFILES => 'Profil',
        self::MODULE_PPID_DOCUMENTS => 'Dokumen PPID',
        self::MODULE_PPID_REQUESTS => 'Permohonan PPID',
        self::MODULE_SETTINGS => 'Pengaturan',
        self::MODULE_USERS => 'Akun',
    ];

    /** @var array<string, string> */
    public const ACTIONS = [
        self::ACTION_LOGIN => 'Masuk',
        self::ACTION_LOGIN_FAILED => 'Gagal Masuk',
        self::ACTION_LOGOUT => 'Keluar',
        self::ACTION_CREATED => 'Tambah',
        self::ACTION_UPDATED => 'Ubah',
        self::ACTION_DELETED => 'Hapus',
        self::ACTION_DOWNLOADED => 'Unduh',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function moduleLabel(): string
    {
        return self::MODULES[$this->module] ?? ucfirst($this->module);
    }

    public function actionLabel(): string
    {
        return self::ACTIONS[$this->action] ?? ucfirst($this->action);
    }

    public function actionBadge(): string
    {
        return match ($this->action) {
            self::ACTION_CREATED, self::ACTION_LOGIN => 'success',
            self::ACTION_UPDATED => 'warning',
            self::ACTION_DELETED, self::ACTION_LOGIN_FAILED => 'danger',
            self::ACTION_DOWNLOADED => 'accent',
            self::ACTION_LOGOUT => 'info',
            default => 'neutral',
        };
    }

    public static function record(
        string $module,
        string $action,
        string $summary,
        ?Model $subject = null,
        ?string $subjectLabel = null,
        ?User $actor = null,
        ?string $attemptedUsername = null,
    ): void {
        try {
            $request = app()->bound('request') ? request() : null;
            $user = $actor ?? ($action === self::ACTION_LOGIN_FAILED ? null : $request?->user());
            $username = self::sanitizeText($attemptedUsername ?? (string) ($user?->username ?? ''), 64);
            $ip = self::sanitizeText($request?->ip(), 45);
            $userAgent = self::sanitizeText($request?->userAgent(), 255);
            $subjectKey = $subject?->getKey();

            static::query()->create([
                'user_id' => $user?->id,
                'actor_name' => $user !== null ? (self::sanitizeText($user->name, 255) ?: null) : null,
                'actor_username' => $username !== '' ? $username : '-',
                'module' => self::sanitizeText($module, 40),
                'action' => self::sanitizeText($action, 40),
                'subject_type' => $subject !== null ? mb_substr($subject::class, 0, 80) : null,
                'subject_id' => is_numeric($subjectKey) ? (int) $subjectKey : null,
                'subject_label' => $subjectLabel !== null ? (self::sanitizeText($subjectLabel, 255) ?: null) : null,
                'summary' => self::sanitizeText($summary, 255),
                'ip_address' => $ip !== '' ? $ip : null,
                'user_agent' => $userAgent !== '' ? $userAgent : null,
                'created_at' => now(),
            ]);
        } catch (Throwable $exception) {
            // Kegagalan pencatatan audit tidak boleh memblokir operasi utama panel admin.
            report($exception);
        }
    }

    protected static function sanitizeText(?string $value, int $limit): string
    {
        $scrubbed = mb_scrub((string) $value, 'UTF-8');
        $cleaned = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $scrubbed) ?? '';

        return mb_substr(trim($cleaned), 0, $limit);
    }
}
