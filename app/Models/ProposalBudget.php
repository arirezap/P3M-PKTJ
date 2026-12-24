<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProposalBudget extends Model
{
    use HasFactory;

    /**
     * 6 kategori belanja RAB seragam antara formulir dan penyimpanan.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'honorarium' => 'Honorarium',
        'bahan_habis_pakai' => 'Bahan Habis Pakai',
        'perjalanan_lapangan' => 'Biaya Perjalanan',
        'sewa_alat' => 'Biaya Sewa / Peralatan',
        'publikasi_diseminasi' => 'Publikasi / HKI',
        'lainnya' => 'Operasional & Lainnya',
    ];

    protected $fillable = [
        'proposal_id',
        'kategori_belanja',
        'tahun_ke',
        'uraian',
        'detail_item',
        'penggunaan',
        'volume',
        'satuan',
        'harga_satuan',
        'total_harga',
    ];

    protected function casts(): array
    {
        return [
            'volume' => 'decimal:2',
            'harga_satuan' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function getKategoriLabelAttribute(): string
    {
        $kode = $this->kategori_belanja ?? '';

        return self::CATEGORIES[$kode] ?? ucwords(str_replace('_', ' ', $kode ?: 'Lainnya'));
    }
}
