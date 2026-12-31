<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable([
    'ticket_number',
    'applicant_name',
    'applicant_email',
    'applicant_phone',
    'applicant_address',
    'information_detail',
    'usage_purpose',
    'delivery_method',
    'status',
    'due_at',
    'response_note',
    'response_file_path',
    'response_file_size',
    'responded_at',
    'responded_by',
    'objection_ticket',
    'objection_reason',
    'objection_detail',
    'objection_status',
    'objection_submitted_at',
    'objection_due_at',
    'objection_response_note',
    'objection_responded_at',
    'objection_responded_by',
])]
class InformationRequest extends Model
{
    public const STATUS_SUBMITTED = 'diajukan';

    public const STATUS_PROCESSING = 'diproses';

    public const STATUS_COMPLETED = 'selesai';

    public const STATUS_REJECTED = 'ditolak';

    /** @var array<string, string> */
    public const STATUSES = [
        self::STATUS_SUBMITTED => 'Diajukan',
        self::STATUS_PROCESSING => 'Diproses',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    /** @var array<string, string> */
    public const STATUS_BADGES = [
        self::STATUS_SUBMITTED => 'warning',
        self::STATUS_PROCESSING => 'info',
        self::STATUS_COMPLETED => 'success',
        self::STATUS_REJECTED => 'danger',
    ];

    /** @var array<string, string> */
    public const DELIVERY_METHODS = [
        'online' => 'Unduh daring / email / WhatsApp',
        'ambil_langsung' => 'Ambil langsung di kantor Dispora',
        'pos' => 'Kirim via pos',
    ];

    public const OBJECTION_STATUS_SUBMITTED = 'diajukan';

    public const OBJECTION_STATUS_PROCESSING = 'diproses';

    public const OBJECTION_STATUS_ACCEPTED = 'diterima';

    public const OBJECTION_STATUS_REJECTED = 'ditolak';

    /** @var array<string, string> */
    public const OBJECTION_STATUSES = [
        self::OBJECTION_STATUS_SUBMITTED => 'Diajukan',
        self::OBJECTION_STATUS_PROCESSING => 'Diproses',
        self::OBJECTION_STATUS_ACCEPTED => 'Diterima',
        self::OBJECTION_STATUS_REJECTED => 'Ditolak',
    ];

    /** @var array<string, string> */
    public const OBJECTION_STATUS_BADGES = [
        self::OBJECTION_STATUS_SUBMITTED => 'warning',
        self::OBJECTION_STATUS_PROCESSING => 'info',
        self::OBJECTION_STATUS_ACCEPTED => 'success',
        self::OBJECTION_STATUS_REJECTED => 'danger',
    ];

    /** @var array<string, string> Alasan keberatan sesuai UU KIP Pasal 35 ayat (1). */
    public const OBJECTION_REASONS = [
        'penolakan' => 'Penolakan atas permohonan berdasarkan alasan pengecualian',
        'tidak_disediakan' => 'Tidak disediakannya informasi berkala',
        'tidak_ditanggapi' => 'Tidak ditanggapinya permohonan informasi',
        'tidak_sesuai' => 'Permintaan ditanggapi tidak sebagaimana yang diminta',
        'tidak_dipenuhi' => 'Tidak dipenuhinya permintaan informasi',
        'biaya_tidak_wajar' => 'Pengenaan biaya yang tidak wajar',
        'melebihi_waktu' => 'Penyampaian informasi melebihi jangka waktu',
    ];

    private const TICKET_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    protected function casts(): array
    {
        return [
            'due_at' => 'date',
            'response_file_size' => 'integer',
            'responded_at' => 'datetime',
            'objection_submitted_at' => 'datetime',
            'objection_due_at' => 'date',
            'objection_responded_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function objectionResponder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'objection_responded_by');
    }

    public static function generateObjectionTicket(): string
    {
        $year = now()->year;
        $alphabetLength = strlen(self::TICKET_ALPHABET);

        do {
            $suffix = '';
            for ($i = 0; $i < 6; $i++) {
                $suffix .= self::TICKET_ALPHABET[random_int(0, $alphabetLength - 1)];
            }
            $candidate = "KEB-{$year}-{$suffix}";
        } while (static::query()->where('objection_ticket', $candidate)->exists());

        return $candidate;
    }

    public static function generateTicketNumber(): string
    {
        $year = now()->year;
        $alphabetLength = strlen(self::TICKET_ALPHABET);

        do {
            $suffix = '';
            for ($i = 0; $i < 6; $i++) {
                $suffix .= self::TICKET_ALPHABET[random_int(0, $alphabetLength - 1)];
            }
            $candidate = "PPID-{$year}-{$suffix}";
        } while (static::query()->where('ticket_number', $candidate)->exists());

        return $candidate;
    }

    /**
     * Hitung tenggat 10 hari kerja UU KIP dengan melewati Sabtu dan Minggu.
     */
    public static function addBusinessDays(Carbon $start, int $days = 10): Carbon
    {
        $date = $start->copy()->startOfDay();
        $added = 0;

        while ($added < $days) {
            $date->addDay();
            if (! $date->isWeekend()) {
                $added++;
            }
        }

        return $date;
    }

    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (! str_starts_with($digits, '62')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public function matchesContact(string $contact): bool
    {
        $trimmed = trim($contact);
        if ($trimmed === '') {
            return false;
        }

        if (str_contains($trimmed, '@')) {
            $storedEmail = strtolower(trim((string) $this->applicant_email));
            if ($storedEmail === '') {
                return false;
            }

            return hash_equals($storedEmail, strtolower($trimmed));
        }

        $inputPhone = self::normalizePhone($trimmed);
        $storedPhone = self::normalizePhone($this->applicant_phone);
        if ($inputPhone === '' || $storedPhone === '' || strlen($inputPhone) < 8) {
            return false;
        }

        return hash_equals($storedPhone, $inputPhone);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function statusBadge(): string
    {
        return self::STATUS_BADGES[$this->status] ?? 'neutral';
    }

    public function deliveryMethodLabel(): string
    {
        return self::DELIVERY_METHODS[$this->delivery_method] ?? $this->delivery_method;
    }

    public function isOpen(): bool
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_PROCESSING], true);
    }

    public function isOverdue(): bool
    {
        return $this->isOpen() && $this->due_at !== null && $this->due_at->lt(now()->startOfDay());
    }

    public function isDueSoon(): bool
    {
        if (! $this->isOpen() || $this->due_at === null) {
            return false;
        }

        $today = now()->startOfDay();

        return $this->due_at->gte($today) && $this->due_at->lte($today->copy()->addDays(2));
    }

    public function hasObjection(): bool
    {
        return $this->objection_ticket !== null && $this->objection_ticket !== '';
    }

    public function canSubmitObjection(): bool
    {
        if ($this->hasObjection()) {
            return false;
        }

        return in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_REJECTED], true)
            || $this->isOverdue();
    }

    public function isObjectionOpen(): bool
    {
        return $this->hasObjection()
            && in_array($this->objection_status, [self::OBJECTION_STATUS_SUBMITTED, self::OBJECTION_STATUS_PROCESSING], true);
    }

    public function isObjectionOverdue(): bool
    {
        return $this->isObjectionOpen()
            && $this->objection_due_at !== null
            && $this->objection_due_at->lt(now()->startOfDay());
    }

    public function objectionReasonLabel(): string
    {
        return self::OBJECTION_REASONS[$this->objection_reason ?? ''] ?? (string) ($this->objection_reason ?? '-');
    }

    public function objectionStatusLabel(): string
    {
        return self::OBJECTION_STATUSES[$this->objection_status ?? ''] ?? (string) ($this->objection_status ?? '-');
    }

    public function objectionStatusBadge(): string
    {
        return self::OBJECTION_STATUS_BADGES[$this->objection_status ?? ''] ?? 'neutral';
    }

    public function formattedResponseFileSize(): ?string
    {
        if ($this->response_file_size === null || $this->response_file_size <= 0) {
            return null;
        }

        if ($this->response_file_size >= 1024 * 1024) {
            return number_format($this->response_file_size / (1024 * 1024), 1, ',', '.').' MB';
        }

        return max(1, (int) round($this->response_file_size / 1024)).' KB';
    }
}
