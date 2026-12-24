<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProposalReview extends Model
{
    use HasFactory;

    public const STAGE_PROPOSAL = 'proposal';

    public const STAGE_MONEV = 'monev';

    public const STAGE_FINAL_REPORT = 'laporan_akhir';

    /**
     * Daftar tahap penugasan penilaian baku.
     *
     * @var array<string, string>
     */
    public const STAGES = [
        self::STAGE_PROPOSAL => 'Proposal',
        self::STAGE_MONEV => 'Monev',
        self::STAGE_FINAL_REPORT => 'Laporan Akhir',
    ];

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_PROSES = 'proses_review';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DITOLAK = 'ditolak';

    /**
     * Skala penilaian mutu baku 6 tingkat (skor 4 ditiadakan).
     *
     * @var array<int, array{label: string, desc: string}>
     */
    public const SCORE_SCALE = [
        1 => ['label' => '1 - Buruk', 'desc' => 'Tidak memenuhi standar'],
        2 => ['label' => '2 - Sangat Kurang', 'desc' => 'Sangat lemah'],
        3 => ['label' => '3 - Kurang', 'desc' => 'Banyak kekurangan'],
        5 => ['label' => '5 - Cukup', 'desc' => 'Memenuhi minimum'],
        6 => ['label' => '6 - Baik', 'desc' => 'Metode jelas & rapi'],
        7 => ['label' => '7 - Sangat Baik', 'desc' => 'Sangat inovatif'],
    ];

    protected $fillable = [
        'proposal_id',
        'reviewer_id',
        'tahap_review',
        'skor_urgensi',
        'skor_metodologi',
        'skor_kelayakan_rab',
        'skor_luaran',
        'detail_nilai',
        'total_skor',
        'catatan_reviewer',
        'alasan_penolakan',
        'file_catatan_revisi',
        'rekomendasi',
        'status_review',
        'disetujui_review_at',
        'ditolak_review_at',
        'batas_waktu_review',
        'persetujuan_komitmen',
        'konfirmasi_hasil',
        'tanggal_review',
    ];

    protected function casts(): array
    {
        return [
            'skor_urgensi' => 'decimal:2',
            'skor_metodologi' => 'decimal:2',
            'skor_kelayakan_rab' => 'decimal:2',
            'skor_luaran' => 'decimal:2',
            'total_skor' => 'decimal:2',
            'detail_nilai' => 'array',
            'persetujuan_komitmen' => 'boolean',
            'disetujui_review_at' => 'datetime',
            'ditolak_review_at' => 'datetime',
            'batas_waktu_review' => 'date',
            'tanggal_review' => 'datetime',
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status_review', '!=', self::STATUS_DITOLAK);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status_review', self::STATUS_DITOLAK);
    }

    public function scopeForStage(Builder $query, string $stage): Builder
    {
        return $query->where('tahap_review', $stage);
    }

    public function isRejected(): bool
    {
        return $this->status_review === self::STATUS_DITOLAK || $this->ditolak_review_at !== null;
    }

    /**
     * Penugasan dinilai sudah disetujui untuk dinilai apabila penilai sudah mengonfirmasi
     * kesediaan (atau riwayat penilaian telah selesai).
     */
    public function isAccepted(): bool
    {
        return ! $this->isRejected()
            && ($this->disetujui_review_at !== null || $this->status_review === self::STATUS_SELESAI);
    }

    /**
     * Penilai hanya dapat menolak penugasan saat status masih Menunggu Konfirmasi
     * (belum menyetujui kesediaan menilai dan belum selesai dinilai).
     */
    public function canBeRejected(): bool
    {
        return ! $this->isRejected()
            && $this->status_review === self::STATUS_MENUNGGU
            && $this->disetujui_review_at === null;
    }

    public function stageLabel(): string
    {
        return self::STAGES[$this->tahap_review ?: self::STAGE_PROPOSAL] ?? 'Proposal';
    }

    /**
     * Rubrik penilaian proposal sesuai bidang kegiatan (Penelitian 5 kriteria / Pengabdian 6 kriteria).
     *
     * @return array<int, array{key: string, nama: string, bobot: int, desc: string}>
     */
    public static function proposalRubric(string $jenis = 'penelitian'): array
    {
        return ReviewRubricCriterion::activeRubric(self::STAGE_PROPOSAL, $jenis);
    }

    /**
     * Rubrik penilaian komponen Monev dinamis sesuai jenis kegiatan.
     *
     * @return array<int, array{key: string, nama: string, bobot: int, desc: string}>
     */
    public static function monevRubric(string $jenis = 'penelitian'): array
    {
        return ReviewRubricCriterion::activeRubric(self::STAGE_MONEV, $jenis);
    }

    /**
     * Rubrik penilaian kriteria Laporan Akhir dinamis sesuai jenis kegiatan.
     *
     * @return array<int, array{key: string, nama: string, bobot: int, desc: string}>
     */
    public static function finalReportRubric(string $jenis = 'penelitian'): array
    {
        return ReviewRubricCriterion::activeRubric(self::STAGE_FINAL_REPORT, $jenis);
    }

    /**
     * Tentukan rubrik yang dipakai pada lembar penilaian:
     * riwayat selesai mengunci rekaman rubrik saat dinilai; draf dan penugasan baru memakai rubrik aktif terbaru.
     *
     * @return array<int, array{key: string, nama: string, bobot: int, desc: string}>
     */
    public function resolveRubricForStage(string $stage): array
    {
        $snapshot = $this->rubricSnapshotForStage($stage);
        if ($this->status_review === self::STATUS_SELESAI && $snapshot !== null) {
            return $snapshot;
        }

        $jenis = $this->proposal?->jenis ?? 'penelitian';

        return ReviewRubricCriterion::activeRubric($stage, $jenis);
    }

    public function hasLockedRubricSnapshot(string $stage): bool
    {
        return $this->status_review === self::STATUS_SELESAI
            && $this->rubricSnapshotForStage($stage) !== null;
    }

    /**
     * @return array<int, array{key: string, nama: string, bobot: int, desc: string}>|null
     */
    public function rubricSnapshotForStage(string $stage): ?array
    {
        $detail = is_array($this->detail_nilai) ? $this->detail_nilai : [];
        $snapshots = is_array($detail['_rubric_snapshots'] ?? null) ? $detail['_rubric_snapshots'] : [];
        $stageSnapshot = $snapshots[$stage] ?? null;

        if (! is_array($stageSnapshot) || $stageSnapshot === []) {
            return null;
        }

        return $stageSnapshot;
    }

    /**
     * Sisipkan rekaman rubrik ke detail nilai saat penilaian diselesaikan agar riwayat skor tetap utuh.
     *
     * @param  array<string, mixed>  $detailNilai
     * @param  array<int, array{key: string, nama: string, bobot: int, desc: string}>  $rubric
     * @return array<string, mixed>
     */
    public static function attachRubricSnapshot(array $detailNilai, string $stage, array $rubric): array
    {
        $snapshots = is_array($detailNilai['_rubric_snapshots'] ?? null) ? $detailNilai['_rubric_snapshots'] : [];
        $snapshots[$stage] = $rubric;
        $detailNilai['_rubric_snapshots'] = $snapshots;

        return $detailNilai;
    }

    /**
     * Hapus rekaman rubrik tahap tertentu saat disimpan sebagai draf agar tetap mengikuti rubrik aktif terbaru.
     *
     * @param  array<string, mixed>  $detailNilai
     * @return array<string, mixed>
     */
    public static function clearRubricSnapshot(array $detailNilai, string $stage): array
    {
        if (! is_array($detailNilai['_rubric_snapshots'] ?? null)) {
            return $detailNilai;
        }

        unset($detailNilai['_rubric_snapshots'][$stage]);
        if ($detailNilai['_rubric_snapshots'] === []) {
            unset($detailNilai['_rubric_snapshots']);
        }

        return $detailNilai;
    }

    /**
     * Hitung total skor terbobot (skala 1.00 - 7.00) dari daftar kriteria dan nilai masukan.
     *
     * @param  array<int, array{key: string, nama: string, bobot: int, desc: string}>  $rubric
     * @param  array<string, mixed>  $values
     */
    public static function calculateWeightedScore(array $rubric, array $values): ?float
    {
        $total = 0.0;
        $hasValue = false;

        foreach ($rubric as $item) {
            $key = $item['key'];
            if (isset($values[$key]) && $values[$key] !== '' && $values[$key] !== null) {
                $total += ((float) $values[$key]) * ($item['bobot'] / 100);
                $hasValue = true;
            }
        }

        return $hasValue ? round($total, 2) : null;
    }

    /**
     * Ambil rincian skor tersimpan untuk tahap tertentu agar formulir dan draf selalu sinkron.
     *
     * @return array<string, int>
     */
    public function stageDetailScores(string $stage): array
    {
        $detail = is_array($this->detail_nilai) ? $this->detail_nilai : [];

        if ($stage === self::STAGE_MONEV) {
            return is_array($detail['monev'] ?? null) ? $detail['monev'] : [];
        }

        if ($stage === self::STAGE_FINAL_REPORT) {
            return is_array($detail['laporan_akhir'] ?? null) ? $detail['laporan_akhir'] : [];
        }

        return collect($detail)
            ->filter(fn ($val, $key) => is_string($key) && str_starts_with($key, 'kriteria_') && is_numeric($val))
            ->map(fn ($val) => (int) $val)
            ->all();
    }
}
