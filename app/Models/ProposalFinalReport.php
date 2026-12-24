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
        'menunggu_keputusan' => 'Menunggu Keputusan Admin',
        'revisi' => 'Perlu Perbaikan',
        'diterima' => 'Diterima & Disetujui',
    ];

    public const OUTPUT_TYPES = [
        'Jurnal Nasional',
        'Jurnal Internasional',
        'HKI',
        'Produk/Jasa',
    ];

    public const OUTPUT_STATUSES = [
        'proses' => 'Dalam Proses',
        'tercapai' => 'Tercapai',
        'belum' => 'Belum Tercapai',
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
        'nama_berkas_laporan',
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
        'batas_waktu_revisi',
        'keputusan_laporan_at',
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
            'batas_waktu_revisi' => 'date',
            'keputusan_laporan_at' => 'datetime',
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

    /**
     * Kembalikan daftar item luaran terstruktur (mewarisi target proposal jika belum ada entri laporan).
     *
     * @return array<int, array{jenis: string, keterangan: string, status_capaian: string, tautan: string, file_bukti: ?string}>
     */
    public function normalizedLuaranItems(?Proposal $proposal = null): array
    {
        $prop = $proposal ?? $this->proposal;
        $stored = is_array($this->capaian_luaran) ? $this->capaian_luaran : [];
        $items = $stored['items'] ?? null;

        if (is_array($items) && count($items) > 0) {
            return collect($items)->values()->map(fn ($item) => [
                'jenis' => (string) ($item['jenis'] ?? 'Jurnal Nasional'),
                'keterangan' => (string) ($item['keterangan'] ?? ''),
                'status_capaian' => (string) ($item['status_capaian'] ?? 'proses'),
                'tautan' => (string) ($item['tautan'] ?? ''),
                'file_bukti' => isset($item['file_bukti']) && $item['file_bukti'] !== '' ? (string) $item['file_bukti'] : null,
            ])->all();
        }

        $targets = is_array($prop?->luaran_target) ? $prop->luaran_target : [];
        if (count($targets) > 0) {
            return collect($targets)->values()->map(fn ($target) => [
                'jenis' => (string) ($target['jenis'] ?? 'Jurnal Nasional'),
                'keterangan' => (string) ($target['keterangan'] ?? ''),
                'status_capaian' => 'proses',
                'tautan' => '',
                'file_bukti' => null,
            ])->all();
        }

        return [
            [
                'jenis' => 'Jurnal Nasional',
                'keterangan' => '',
                'status_capaian' => 'proses',
                'tautan' => '',
                'file_bukti' => null,
            ],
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
