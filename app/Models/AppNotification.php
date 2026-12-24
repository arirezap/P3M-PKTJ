<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppNotification extends Model
{
    use HasFactory;

    public const TYPE_DOCUMENT_SUBMITTED = 'dokumen_terkirim';

    public const TYPE_REVIEWER_ASSIGNED = 'penugasan_penilai';

    public const TYPE_REVIEW_REMINDER = 'pengingat_review';

    public const TYPE_REVIEW_COMPLETED = 'penilaian_selesai';

    public const TYPE_DECISION_MADE = 'keputusan_ditetapkan';

    public const TYPE_REVISION_REMINDER = 'pengingat_revisi';

    public const TYPE_PERIOD_OPENED = 'periode_dibuka';

    /**
     * @var array<string, array{label: string, badge: string}>
     */
    public const TYPE_META = [
        self::TYPE_DOCUMENT_SUBMITTED => ['label' => 'Dokumen Masuk', 'badge' => 'bg-blue-50 text-[#0B2A59] border-blue-200'],
        self::TYPE_REVIEWER_ASSIGNED => ['label' => 'Penugasan Penilai', 'badge' => 'bg-indigo-50 text-indigo-800 border-indigo-200'],
        self::TYPE_REVIEW_REMINDER => ['label' => 'Pengingat Tenggat Review', 'badge' => 'bg-rose-50 text-rose-800 border-rose-200'],
        self::TYPE_REVIEW_COMPLETED => ['label' => 'Penilaian Selesai', 'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
        self::TYPE_DECISION_MADE => ['label' => 'Keputusan Admin', 'badge' => 'bg-purple-50 text-purple-800 border-purple-200'],
        self::TYPE_REVISION_REMINDER => ['label' => 'Pengingat Tenggat Revisi', 'badge' => 'bg-amber-50 text-amber-900 border-amber-200'],
        self::TYPE_PERIOD_OPENED => ['label' => 'Periode Dibuka', 'badge' => 'bg-teal-50 text-teal-800 border-teal-200'],
    ];

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'action_url',
        'dedup_key',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function markAsRead(): void
    {
        if ($this->read_at === null) {
            $this->update(['read_at' => now()]);
        }
    }

    public function typeLabel(): string
    {
        return self::TYPE_META[$this->type]['label'] ?? 'Pemberitahuan';
    }

    public function badgeClasses(): string
    {
        return self::TYPE_META[$this->type]['badge'] ?? 'bg-slate-100 text-slate-700 border-slate-200';
    }
}
