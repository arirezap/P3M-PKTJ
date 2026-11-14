<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProposalFinalReport extends Model
{
    use HasFactory;

    /**
     * Pemetaan label formal status laporan kegiatan.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        'draft' => 'Draf Identitas',
        'terkirim' => 'Terkirim',
        'diajukan' => 'Diajukan',
        'proses_review' => 'Sedang Direview',
        'dalam_review' => 'Sedang Direview',
        'revisi' => 'Perlu Perbaikan',
        'diterima' => 'Diterima & Disetujui',
    ];

    protected $table = 'proposal_final_reports';

    protected $fillable = [
        'proposal_id',
        'user_id',
        'identitas_jenis',
        'identitas_judul',
        'identitas_abstrak',
        'identitas_kata_kunci',
        'identitas_bidang_fokus',
        'identitas_topik_kegiatan',
        'identitas_tahun',
        'identitas_lokasi_penelitian',
        'file_laporan_akhir',
        'file_revisi_laporan',
        'ringkasan_hasil',
        'perubahan_anggota',
        'total_realisasi_anggaran',
        'rincian_realisasi',
        'file_bukti_spj',
        'capaian_luaran',
        'status_laporan',
        'total_skor_laporan',
        'catatan_reviewer',
        'file_catatan_revisi',
        'konfirmasi_hasil',
        'tanggal_penyerahan',
    ];

    protected function casts(): array
    {
        return [
            'identitas_tahun' => 'integer',
            'total_realisasi_anggaran' => 'decimal:2',
            'rincian_realisasi' => 'array',
            'capaian_luaran' => 'array',
            'total_skor_laporan' => 'decimal:2',
            'tanggal_penyerahan' => 'datetime',
        ];
    }

    /**
     * Kembalikan label status laporan yang mudah dipahami pengguna.
     */
    public static function statusLabel(?string $status): string
    {
        if (! $status) {
            return 'Belum Ada';
        }

        return self::STATUS_LABELS[$status] ?? ucwords(str_replace('_', ' ', $status));
    }

    /**
     * Kembalikan 8 rincian identitas laporan kegiatan dengan cadangan data usulan induk.
     *
     * @return array<string, mixed>
     */
    public function resolvedIdentitas(?Proposal $proposal = null): array
    {
        $prop = $proposal ?? $this->proposal;
        $jenis = $this->identitas_jenis ?: ($prop?->jenis ?? 'penelitian');

        return [
            'jenis' => $jenis,
            'jenis_label' => $jenis === 'pengabdian' ? 'Pengabdian kepada Masyarakat' : 'Penelitian',
            'judul' => $this->identitas_judul ?: ($prop?->judul ?? '-'),
            'abstrak' => $this->identitas_abstrak ?: ($prop?->abstrak ?? '-'),
            'kata_kunci' => $this->identitas_kata_kunci ?: ($prop?->kata_kunci ?? '-'),
            'bidang_fokus' => $this->identitas_bidang_fokus ?: ($prop?->bidang_fokus ?? '-'),
            'topik_kegiatan' => $this->identitas_topik_kegiatan ?: ($prop?->topik_kegiatan ?? '-'),
            'tahun' => $this->identitas_tahun ?: ($prop?->tahun_anggaran ?? '-'),
            'lokasi_penelitian' => $this->identitas_lokasi_penelitian ?: ($prop?->lokasi_kegiatan ?? '-'),
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
