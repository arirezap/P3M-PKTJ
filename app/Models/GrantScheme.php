<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class GrantScheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_skema',
        'jenis',
        'default_sumber_dana',
        'plafon_anggaran',
        'mitra_wajib',
        'luaran_wajib',
        'deskripsi',
        'status_aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'plafon_anggaran' => 'decimal:2',
            'mitra_wajib' => 'boolean',
            'luaran_wajib' => 'array',
            'status_aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    /**
     * Inisialisasi 7 skema bawaan P3M PKTJ bila tabel masih kosong.
     */
    public static function seedDefaultsIfEmpty(): void
    {
        if (! Schema::hasTable('grant_schemes') || self::query()->exists()) {
            return;
        }

        $order = 1;
        foreach (Proposal::SCHEMES as $namaSkema => $cfg) {
            self::create([
                'nama_skema' => $namaSkema,
                'jenis' => $cfg['jenis'] ?? 'penelitian',
                'default_sumber_dana' => $cfg['default_sumber_dana'] ?? 'DIPA PKTJ',
                'plafon_anggaran' => $cfg['plafon_anggaran'] ?? null,
                'mitra_wajib' => (bool) ($cfg['mitra_wajib'] ?? false),
                'luaran_wajib' => $cfg['luaran_wajib'] ?? [],
                'status_aktif' => true,
                'urutan' => $order++,
            ]);
        }
    }

    /**
     * Kembalikan katalog skema aktif dalam format array kompatibel dengan Proposal::SCHEMES.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function activeCatalog(?string $includeSchemeName = null): array
    {
        if (! Schema::hasTable('grant_schemes')) {
            return Proposal::SCHEMES;
        }

        $records = self::query()
            ->where(function ($q) use ($includeSchemeName) {
                $q->where('status_aktif', true);
                if ($includeSchemeName) {
                    $q->orWhere('nama_skema', $includeSchemeName);
                }
            })
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        if ($records->isEmpty()) {
            return Proposal::SCHEMES;
        }

        $catalog = [];
        foreach ($records as $scheme) {
            $catalog[$scheme->nama_skema] = [
                'jenis' => $scheme->jenis,
                'default_sumber_dana' => $scheme->default_sumber_dana,
                'plafon_anggaran' => $scheme->plafon_anggaran !== null ? (float) $scheme->plafon_anggaran : null,
                'mitra_wajib' => (bool) $scheme->mitra_wajib,
                'luaran_wajib' => is_array($scheme->luaran_wajib) ? $scheme->luaran_wajib : [],
            ];
        }

        return $catalog;
    }

    public function formattedPlafon(): string
    {
        if ($this->plafon_anggaran === null || (float) $this->plafon_anggaran <= 0) {
            return 'Tanpa Batas';
        }

        return 'Rp '.number_format((float) $this->plafon_anggaran, 0, ',', '.');
    }
}
