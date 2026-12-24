<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Proposal extends Model
{
    use HasFactory;

    /**
     * Daftar sumber pendanaan baku yang selaras dengan filter Portal Publik.
     *
     * @var list<string>
     */
    public const FUNDING_SOURCES = [
        'DIPA PKTJ',
        'Kemdiktisaintek',
        'Mitra Industri',
        'Mandiri / Swadana',
    ];

    /**
     * Katalog skema kegiatan baku beserta sumber dana bawaan, kewajiban mitra, dan luaran wajib.
     *
     * @var array<string, array{jenis: string, default_sumber_dana: string, mitra_wajib: bool, luaran_wajib: list<array{jenis: string, keterangan: string, kategori_status: string}>}>
     */
    public const SCHEMES = [
        'Penelitian Terapan Vokasi Keselamatan Transportasi' => [
            'jenis' => 'penelitian',
            'default_sumber_dana' => 'DIPA PKTJ',
            'plafon_anggaran' => 25000000,
            'mitra_wajib' => false,
            'luaran_wajib' => [
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Artikel ilmiah pada jurnal nasional terakreditasi Sinta 2 / Sinta 3',
                    'kategori_status' => 'wajib',
                ],
                [
                    'jenis' => 'HKI',
                    'keterangan' => 'Pencatatan Hak Cipta perangkat lunak / paten sederhana / model panduan vokasi',
                    'kategori_status' => 'wajib',
                ],
            ],
        ],
        'Penelitian Dosen Pemula (PDP)' => [
            'jenis' => 'penelitian',
            'default_sumber_dana' => 'DIPA PKTJ',
            'plafon_anggaran' => 15000000,
            'mitra_wajib' => false,
            'luaran_wajib' => [
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Artikel ilmiah pada jurnal nasional terakreditasi Sinta',
                    'kategori_status' => 'wajib',
                ],
            ],
        ],
        'Penelitian Unggulan Manajemen Rekayasa Lalu Lintas' => [
            'jenis' => 'penelitian',
            'default_sumber_dana' => 'DIPA PKTJ',
            'plafon_anggaran' => 25000000,
            'mitra_wajib' => false,
            'luaran_wajib' => [
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Artikel ilmiah pada jurnal nasional terakreditasi Sinta 2 / Sinta 3',
                    'kategori_status' => 'wajib',
                ],
                [
                    'jenis' => 'HKI',
                    'keterangan' => 'Pencatatan Hak Cipta / paten sederhana hasil rekayasa lalu lintas',
                    'kategori_status' => 'wajib',
                ],
            ],
        ],
        'Penelitian Kerjasama Industri Otomotif' => [
            'jenis' => 'penelitian',
            'default_sumber_dana' => 'Mitra Industri',
            'plafon_anggaran' => 25000000,
            'mitra_wajib' => true,
            'luaran_wajib' => [
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Artikel ilmiah hasil riset kolaborasi industri otomotif',
                    'kategori_status' => 'wajib',
                ],
                [
                    'jenis' => 'Produk/Jasa',
                    'keterangan' => 'Purwarupa / rekayasa teknologi otomotif bersama mitra industri',
                    'kategori_status' => 'wajib',
                ],
            ],
        ],
        'Pengabdian Kemitraan Masyarakat (PKM)' => [
            'jenis' => 'pengabdian',
            'default_sumber_dana' => 'DIPA PKTJ',
            'plafon_anggaran' => 15000000,
            'mitra_wajib' => true,
            'luaran_wajib' => [
                [
                    'jenis' => 'Produk/Jasa',
                    'keterangan' => 'Penerapan teknologi tepat guna atau purwarupa teruji bagi mitra sasaran',
                    'kategori_status' => 'wajib',
                ],
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Publikasi artikel pengabdian kepada masyarakat pada jurnal nasional atau media massa',
                    'kategori_status' => 'wajib',
                ],
            ],
        ],
        'Pemberdayaan Desa Binaan Vokasi Transportasi' => [
            'jenis' => 'pengabdian',
            'default_sumber_dana' => 'DIPA PKTJ',
            'plafon_anggaran' => 15000000,
            'mitra_wajib' => true,
            'luaran_wajib' => [
                [
                    'jenis' => 'Produk/Jasa',
                    'keterangan' => 'Modul pemberdayaan atau penerapan teknologi keselamatan jalan desa binaan',
                    'kategori_status' => 'wajib',
                ],
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Publikasi artikel pengabdian kepada masyarakat pada jurnal nasional',
                    'kategori_status' => 'wajib',
                ],
            ],
        ],
        'Sosialisasi & Edukasi Budaya Keselamatan Jalan' => [
            'jenis' => 'pengabdian',
            'default_sumber_dana' => 'DIPA PKTJ',
            'plafon_anggaran' => 10000000,
            'mitra_wajib' => false,
            'luaran_wajib' => [
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Publikasi artikel pengabdian kepada masyarakat pada jurnal nasional atau media massa',
                    'kategori_status' => 'wajib',
                ],
            ],
        ],
    ];

    /**
     * Ambil seluruh katalog skema aktif dari database (fallback ke konstanta SCHEMES).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function allSchemes(?string $includeSchemeName = null): array
    {
        return GrantScheme::activeCatalog($includeSchemeName);
    }

    /**
     * Ambil daftar skema berdasarkan jenis kegiatan (atau seluruh skema bila kosong).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function schemesByJenis(?string $jenis = null, ?string $includeSchemeName = null): array
    {
        $catalog = self::allSchemes($includeSchemeName);

        if ($jenis === null) {
            return $catalog;
        }

        return array_filter(
            $catalog,
            static fn (array $config): bool => ($config['jenis'] ?? 'penelitian') === $jenis
        );
    }

    /**
     * Ambil konfigurasi untuk skema tertentu bila terdaftar pada katalog.
     *
     * @return array<string, mixed>|null
     */
    public static function schemeConfig(?string $skema): ?array
    {
        if (! $skema) {
            return null;
        }

        $catalog = self::allSchemes($skema);

        return $catalog[$skema] ?? self::SCHEMES[$skema] ?? null;
    }

    /**
     * Ambil batas plafon anggaran (dalam rupiah) untuk skema tertentu, atau null bila tanpa batas.
     */
    public static function budgetCeilingForScheme(?string $skema): ?float
    {
        $config = self::schemeConfig($skema);
        $plafon = $config['plafon_anggaran'] ?? null;

        if ($plafon === null || (float) $plafon <= 0) {
            return null;
        }

        return (float) $plafon;
    }

    /**
     * Tentukan sumber pendanaan final (input dosen atau bawaan skema, fallback DIPA PKTJ).
     */
    public static function resolveSumberDana(?string $sumberDana, ?string $skema = null): string
    {
        $trimmed = is_string($sumberDana) ? trim($sumberDana) : '';
        if ($trimmed !== '') {
            return $trimmed;
        }

        $config = self::schemeConfig($skema);

        return $config['default_sumber_dana'] ?? self::FUNDING_SOURCES[0];
    }

    /**
     * Tentukan apakah usulan mewajibkan mitra (berdasarkan aturan skema atau pilihan eksplisit).
     */
    public static function isMitraWajib(?string $skema, bool $requestedFlag = false): bool
    {
        $config = self::schemeConfig($skema);

        return $requestedFlag || (bool) ($config['mitra_wajib'] ?? false);
    }

    /**
     * Ambil daftar luaran wajib bawaan sesuai skema (fallback berdasarkan jenis kegiatan).
     *
     * @return list<array{jenis: string, keterangan: string, kategori_status: string}>
     */
    public static function defaultLuaranForScheme(?string $skema, string $jenis = 'penelitian'): array
    {
        $config = self::schemeConfig($skema);
        if ($config !== null) {
            return $config['luaran_wajib'];
        }

        if ($jenis === 'pengabdian') {
            return self::SCHEMES['Pengabdian Kemitraan Masyarakat (PKM)']['luaran_wajib'];
        }

        return self::SCHEMES['Penelitian Terapan Vokasi Keselamatan Transportasi']['luaran_wajib'];
    }

    protected $fillable = [
        'kode_usulan',
        'jenis',
        'judul',
        'abstrak',
        'kata_kunci',
        'bidang_fokus',
        'lama_kegiatan_tahun',
        'topik_kegiatan',
        'lokasi_kegiatan',
        'prodi_id',
        'collaboration_id',
        'user_id',
        'tahun_anggaran',
        'skema',
        'sumber_dana',
        'total_anggaran',
        'bank_nama',
        'bank_rekening',
        'bank_pemilik',
        'file_proposal',
        'file_revisi',
        'nama_mitra',
        'kontribusi_mitra',
        'dana_mitra',
        'dana_tambahan',
        'mitra_wajib',
        'file_mitra',
        'nama_berkas_proposal',
        'luaran_target',
        'jadwal_kegiatan',
        'persetujuan_konfirmasi',
        'status',
        'catatan_admin',
        'batas_waktu_revisi',
        'keputusan_proposal_at',
    ];

    protected function casts(): array
    {
        return [
            'total_anggaran' => 'decimal:2',
            'dana_mitra' => 'decimal:2',
            'dana_tambahan' => 'decimal:2',
            'luaran_target' => 'array',
            'jadwal_kegiatan' => 'array',
            'mitra_wajib' => 'boolean',
            'persetujuan_konfirmasi' => 'boolean',
            'batas_waktu_revisi' => 'date',
            'keputusan_proposal_at' => 'datetime',
        ];
    }

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    public function collaboration(): BelongsTo
    {
        return $this->belongsTo(Collaboration::class);
    }

    public function research(): HasOne
    {
        return $this->hasOne(Research::class);
    }

    public function researchOutputs(): HasMany
    {
        return $this->hasMany(Output::class);
    }

    public function communityService(): HasOne
    {
        return $this->hasOne(CommunityService::class);
    }

    public function communityServiceOutputs(): HasMany
    {
        return $this->hasMany(CommunityServiceOutput::class);
    }

    /**
     * Tentukan nominal dana publik: prioritaskan realisasi anggaran Laporan Akhir bila > 0,
     * dengan cadangan Total Anggaran (RAB) Usulan.
     */
    public function resolvedPublicFundingAmount(): float
    {
        $this->loadMissing('finalReport');

        $realisasi = (float) ($this->finalReport?->total_realisasi_anggaran ?? 0);
        if ($realisasi > 0) {
            return $realisasi;
        }

        return (float) ($this->total_anggaran ?? 0);
    }

    /**
     * Tentukan status kegiatan di Portal Publik berdasarkan progres arsip / laporan akhir.
     */
    public function resolvedPublicActivityStatus(): string
    {
        $this->loadMissing('finalReport');

        if ($this->status === 'archive' || $this->finalReport?->status_laporan === 'diterima') {
            return 'Selesai';
        }

        return 'Berjalan';
    }

    /**
     * Sinkronisasi terpadu kegiatan, luaran, dan kerjasama dari SIM ke Portal Publik.
     */
    public function syncToPublicPortal(): void
    {
        if ($this->jenis === 'penelitian') {
            $this->syncWithResearch();
            $this->syncWithResearchOutputs();
        } elseif ($this->jenis === 'pengabdian') {
            $this->syncWithCommunityService();
            $this->syncWithCommunityServiceOutputs();
        }

        $this->syncWithCollaboration();
    }

    /**
     * Sinkronisasi data usulan Penelitian dengan direktori Penelitian publik.
     */
    public function syncWithResearch(): ?Research
    {
        if ($this->jenis !== 'penelitian') {
            return null;
        }

        $this->loadMissing(['prodi', 'ketua', 'members', 'finalReport']);

        $ketuaName = $this->ketua ? $this->ketua->name : 'Dosen Pengusul';
        $anggotaList = $this->members->pluck('nama')->filter()->implode(', ');
        $tahun = (int) ($this->tahun_anggaran ?? date('Y'));
        $dana = $this->resolvedPublicFundingAmount();
        $laporanPdf = $this->finalReport
            ? ($this->finalReport->file_revisi_laporan ?? $this->finalReport->file_laporan_akhir)
            : null;

        $targetLuaran = null;
        if (is_array($this->luaran_target) && ! empty($this->luaran_target)) {
            $targetLuaran = collect($this->luaran_target)
                ->map(function ($item) {
                    $jenis = is_array($item) ? ($item['jenis'] ?? '') : (string) $item;
                    $ket = is_array($item) ? ($item['keterangan'] ?? '') : '';

                    return trim($jenis.($ket !== '' ? ": {$ket}" : ''));
                })
                ->filter()
                ->implode('; ');
        }

        $kodePenelitian = $this->kode_usulan ?: ('LIT/'.$tahun.'/'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT));
        $relevansiProdi = $this->prodi ? trim(($this->prodi->jenjang ? $this->prodi->jenjang.' ' : '').$this->prodi->kode_prodi) : null;

        $research = Research::updateOrCreate(
            ['proposal_id' => $this->id],
            [
                'kode_penelitian' => $kodePenelitian,
                'judul' => $this->judul,
                'abstrak' => $this->abstrak,
                'prodi_id' => $this->prodi_id,
                'user_id' => $this->user_id,
                'ketua_peneliti' => $ketuaName,
                'anggota' => $anggotaList !== '' ? $anggotaList : null,
                'tahun' => $tahun,
                'skema' => $this->skema ?? 'Penelitian Terapan',
                'sumber_dana' => $this->sumber_dana ?? self::FUNDING_SOURCES[0],
                'anggaran' => $dana,
                'berkas_laporan' => $laporanPdf,
                'target_luaran' => $targetLuaran !== '' ? $targetLuaran : null,
                'status' => $this->resolvedPublicActivityStatus(),
                'relevansi_prodi' => $relevansiProdi,
            ]
        );

        $this->setRelation('research', $research);

        return $research;
    }

    /**
     * Sinkronisasi luaran hasil usulan Penelitian ke repositori luaran publik.
     *
     * @return Collection<int, Output>
     */
    public function syncWithResearchOutputs(): Collection
    {
        if ($this->jenis !== 'penelitian') {
            return collect();
        }

        $this->loadMissing(['ketua', 'members', 'finalReport', 'research']);

        $ketuaName = $this->ketua ? $this->ketua->name : 'Dosen Pengusul';
        $anggotaDosen = $this->members
            ->filter(fn ($m) => ($m->kategori_anggota ?? '') !== 'taruna' && ($m->peran ?? '') !== 'mahasiswa')
            ->pluck('nama')
            ->filter()
            ->implode(', ');
        $anggotaTaruna = $this->members
            ->filter(fn ($m) => ($m->kategori_anggota ?? '') === 'taruna' || ($m->peran ?? '') === 'mahasiswa')
            ->pluck('nama')
            ->filter()
            ->implode(', ');

        $allMembers = $this->members->pluck('nama')->filter()->implode(', ');
        $authorInventor = $allMembers !== '' ? "{$ketuaName}, {$allMembers}" : $ketuaName;

        $tahun = (int) ($this->tahun_anggaran ?? date('Y'));
        $dana = $this->resolvedPublicFundingAmount();
        $sumberDana = $this->sumber_dana ?? self::FUNDING_SOURCES[0];
        $laporanPdf = $this->finalReport
            ? ($this->finalReport->file_revisi_laporan ?? $this->finalReport->file_laporan_akhir)
            : null;
        $researchId = $this->research?->id;

        $baseAttributes = [
            'research_id' => $researchId,
            'prodi_id' => $this->prodi_id,
            'user_id' => $this->user_id,
            'author_inventor' => $authorInventor,
            'penulis_korespondensi' => $ketuaName,
            'anggota_dosen' => $anggotaDosen !== '' ? $anggotaDosen : null,
            'anggota_taruna' => $anggotaTaruna !== '' ? $anggotaTaruna : null,
            'tahun' => $tahun,
            'mitra_kerjasama' => $this->nama_mitra,
            'sumber_dana' => $sumberDana,
            'realisasi_dana' => $dana,
            'berkas_luaran' => $laporanPdf,
        ];

        $createdOutputs = collect();
        $capaianLuaran = $this->finalReport?->capaian_luaran;

        if (is_array($capaianLuaran)) {
            // 1. Publikasi Jurnal
            if (! empty($capaianLuaran['jurnal']['nama_jurnal']) || ! empty($capaianLuaran['jurnal']['doi_url'])) {
                $jurnalName = $capaianLuaran['jurnal']['nama_jurnal'] ?? 'Jurnal Ilmiah Terakreditasi';
                $doi = $capaianLuaran['jurnal']['doi_url'] ?? null;
                $createdOutputs->push(Output::updateOrCreate(
                    [
                        'proposal_id' => $this->id,
                        'kategori' => 'publikasi',
                        'judul' => "Publikasi Ilmiah: {$this->judul}",
                    ],
                    array_merge($baseAttributes, [
                        'nama_jurnal_penerbit' => $jurnalName,
                        'status_publikasi' => 'terbit',
                        'deskripsi_kemanfaatan' => "Publikasi artikel ilmiah hasil penelitian pada {$jurnalName}.",
                        'link_dokumen' => $doi,
                    ])
                ));
            }

            // 2. Prosiding Seminar
            if (! empty($capaianLuaran['prosiding']['nama_konferensi']) || ! empty($capaianLuaran['prosiding']['link_prosiding'])) {
                $konf = $capaianLuaran['prosiding']['nama_konferensi'] ?? 'Seminar Nasional Transportasi';
                $linkProsiding = $capaianLuaran['prosiding']['link_prosiding'] ?? null;
                $createdOutputs->push(Output::updateOrCreate(
                    [
                        'proposal_id' => $this->id,
                        'kategori' => 'publikasi',
                        'judul' => "Prosiding Seminar ({$konf}): {$this->judul}",
                    ],
                    array_merge($baseAttributes, [
                        'nama_jurnal_penerbit' => $konf,
                        'status_publikasi' => 'terbit',
                        'deskripsi_kemanfaatan' => "Diseminasi makalah penelitian pada {$konf}.",
                        'link_dokumen' => $linkProsiding,
                    ])
                ));
            }

            // 3. Hak Kekayaan Intelektual (HKI)
            if (! empty($capaianLuaran['hki']['judul_hki']) || ! empty($capaianLuaran['hki']['nomor_hki'])) {
                $judulHki = $capaianLuaran['hki']['judul_hki'] ?? "HKI Riset: {$this->judul}";
                $nomorHki = $capaianLuaran['hki']['nomor_hki'] ?? null;
                $createdOutputs->push(Output::updateOrCreate(
                    [
                        'proposal_id' => $this->id,
                        'kategori' => 'hki',
                        'judul' => $judulHki,
                    ],
                    array_merge($baseAttributes, [
                        'nomor_registrasi_hki' => $nomorHki,
                        'jenis_ciptaan' => 'Hak Cipta / Paten Sederhana',
                        'pemegang_hki' => 'Politeknik Keselamatan Transportasi Jalan',
                        'deskripsi_kemanfaatan' => 'Perlindungan kekayaan intelektual hasil penelitian terapan PKTJ.',
                    ])
                ));
            }

            // 4. Produk / Purwarupa / Teknologi Tepat Guna
            if (! empty($capaianLuaran['produk']['spesifikasi']) || ! empty($capaianLuaran['produk']['link_dokumentasi'])) {
                $spesifikasi = $capaianLuaran['produk']['spesifikasi'] ?? 'Purwarupa / Produk Teknologi Terapan';
                $linkProduk = $capaianLuaran['produk']['link_dokumentasi'] ?? null;
                $createdOutputs->push(Output::updateOrCreate(
                    [
                        'proposal_id' => $this->id,
                        'kategori' => 'produk',
                        'judul' => "Produk & Purwarupa Riset: {$this->judul}",
                    ],
                    array_merge($baseAttributes, [
                        'tingkat_kesiapan_terapan' => 'TKT 6',
                        'deskripsi_kemanfaatan' => $spesifikasi,
                        'link_dokumen' => $linkProduk,
                    ])
                ));
            }
        }

        // 5. Cadangan bila capaian_luaran laporan akhir kosong: manfaatkan target luaran proposal
        if ($createdOutputs->isEmpty() && is_array($this->luaran_target) && ! empty($this->luaran_target)) {
            foreach ($this->luaran_target as $target) {
                $jenisTarget = is_array($target) ? trim((string) ($target['jenis'] ?? '')) : trim((string) $target);
                if ($jenisTarget === '') {
                    continue;
                }

                $lower = strtolower($jenisTarget);
                $kategori = 'publikasi';
                if (str_contains($lower, 'hki') || str_contains($lower, 'hak cipta') || str_contains($lower, 'paten') || str_contains($lower, 'merek')) {
                    $kategori = 'hki';
                } elseif (str_contains($lower, 'produk') || str_contains($lower, 'jasa') || str_contains($lower, 'purwarupa') || str_contains($lower, 'prototipe') || str_contains($lower, 'ttg') || str_contains($lower, 'teknologi') || str_contains($lower, 'model') || str_contains($lower, 'rekayasa')) {
                    $kategori = 'produk';
                }

                $keterangan = is_array($target) ? trim((string) ($target['keterangan'] ?? '')) : '';
                $createdOutputs->push(Output::updateOrCreate(
                    [
                        'proposal_id' => $this->id,
                        'kategori' => $kategori,
                        'judul' => "{$jenisTarget}: {$this->judul}",
                    ],
                    array_merge($baseAttributes, [
                        'deskripsi_kemanfaatan' => $keterangan !== '' ? $keterangan : "Target luaran {$jenisTarget} dari kegiatan penelitian terapan PKTJ.",
                    ])
                ));
            }
        }

        // 6. Cadangan terakhir bila capaian_luaran dan luaran_target keduanya kosong
        if ($createdOutputs->isEmpty()) {
            $createdOutputs->push(Output::updateOrCreate(
                [
                    'proposal_id' => $this->id,
                    'kategori' => 'publikasi',
                    'judul' => "Hasil Riset Terapan: {$this->judul}",
                ],
                array_merge($baseAttributes, [
                    'nama_jurnal_penerbit' => $this->skema ?? 'Repositori Riset P3M PKTJ',
                    'status_publikasi' => 'terbit',
                    'deskripsi_kemanfaatan' => $this->abstrak ?? 'Ringkasan luaran hasil penelitian terapan keselamatan transportasi jalan PKTJ.',
                ])
            ));
        }

        return $createdOutputs;
    }

    /**
     * Sinkronisasi data usulan PkM yang telah selesai / diarsipkan dengan direktori PkM publik.
     */
    public function syncWithCommunityService(): ?CommunityService
    {
        if ($this->jenis !== 'pengabdian') {
            return null;
        }

        $this->loadMissing(['ketua', 'members', 'finalReport']);

        $ketuaName = $this->ketua ? $this->ketua->name : 'Dosen Pengusul';
        $anggotaList = $this->members->pluck('nama')->filter()->implode(', ');
        $tahun = (int) ($this->tahun_anggaran ?? date('Y'));
        $dana = $this->resolvedPublicFundingAmount();
        $laporanPdf = $this->finalReport ? ($this->finalReport->file_revisi_laporan ?? $this->finalReport->file_laporan_akhir) : null;

        $service = CommunityService::updateOrCreate(
            ['proposal_id' => $this->id],
            [
                'kode_pkm' => $this->kode_usulan ?? ('PKM/'.$tahun.'/'.str_pad($this->id, 4, '0', STR_PAD_LEFT)),
                'judul' => $this->judul,
                'ringkasan' => $this->abstrak,
                'prodi_id' => $this->prodi_id,
                'ketua_pelaksana' => $ketuaName,
                'anggota' => ! empty($anggotaList) ? $anggotaList : null,
                'tahun' => $tahun,
                'skema' => $this->skema ?? 'PkM Kemitraan',
                'mitra' => $this->nama_mitra,
                'lokasi_kegiatan' => $this->lokasi_kegiatan,
                'sumber_dana' => $this->sumber_dana ?? 'DIPA PKTJ',
                'anggaran' => $dana,
                'berkas_laporan' => $laporanPdf,
                'status' => $this->resolvedPublicActivityStatus(),
            ]
        );

        $this->setRelation('communityService', $service);

        return $service;
    }

    /**
     * Sinkronisasi luaran hasil usulan PkM (dari capaian laporan akhir) ke repositori luaran publik.
     *
     * @return Collection<int, CommunityServiceOutput>
     */
    public function syncWithCommunityServiceOutputs(): Collection
    {
        if ($this->jenis !== 'pengabdian') {
            return collect();
        }

        $this->loadMissing(['ketua', 'members', 'finalReport', 'communityService']);

        $ketuaName = $this->ketua ? $this->ketua->name : 'Dosen Pengusul';
        $anggotaList = $this->members->pluck('nama')->filter()->implode(', ');
        $pelaksana = ! empty($anggotaList) ? "{$ketuaName}, {$anggotaList}" : $ketuaName;
        $tahun = (int) ($this->tahun_anggaran ?? date('Y'));
        $laporanPdf = $this->finalReport ? ($this->finalReport->file_revisi_laporan ?? $this->finalReport->file_laporan_akhir) : null;
        $serviceId = $this->communityService?->id;

        $createdOutputs = collect();
        $capaianLuaran = $this->finalReport?->capaian_luaran;

        if (is_array($capaianLuaran)) {
            // 1. Publikasi Jurnal
            if (! empty($capaianLuaran['jurnal']['nama_jurnal']) || ! empty($capaianLuaran['jurnal']['doi_url'])) {
                $jurnalName = $capaianLuaran['jurnal']['nama_jurnal'] ?? 'Jurnal Terakreditasi';
                $doi = $capaianLuaran['jurnal']['doi_url'] ?? null;
                $output = CommunityServiceOutput::updateOrCreate(
                    [
                        'proposal_id' => $this->id,
                        'kategori' => 'publikasi',
                        'judul' => "Publikasi Ilmiah PkM: {$this->judul}",
                    ],
                    [
                        'community_service_id' => $serviceId,
                        'prodi_id' => $this->prodi_id,
                        'user_id' => $this->user_id,
                        'pelaksana' => $pelaksana,
                        'tahun' => $tahun,
                        'mitra_sasaran' => $this->nama_mitra,
                        'lokasi' => $this->lokasi_kegiatan ?? 'Wilayah Kemitraan PKTJ Tegal',
                        'deskripsi_manfaat' => "Publikasi ilmiah pengabdian kepada masyarakat pada {$jurnalName} berbasis hasil kegiatan.",
                        'indikator_keberhasilan' => 'Artikel terbit pada jurnal ilmiah pengabdian berindeks terpercaya.',
                        'tingkat_kepuasan_mitra' => '95% (Sangat Baik)',
                        'link_dokumen' => $doi,
                        'berkas_luaran' => $laporanPdf,
                    ]
                );
                $createdOutputs->push($output);
            }

            // 2. Hak Kekayaan Intelektual (HKI)
            if (! empty($capaianLuaran['hki']['judul_hki']) || ! empty($capaianLuaran['hki']['nomor_hki'])) {
                $judulHki = $capaianLuaran['hki']['judul_hki'] ?? "Sentra HKI PkM: {$this->judul}";
                $nomorHki = $capaianLuaran['hki']['nomor_hki'] ?? null;
                $output = CommunityServiceOutput::updateOrCreate(
                    [
                        'proposal_id' => $this->id,
                        'kategori' => 'hki',
                        'judul' => $judulHki,
                    ],
                    [
                        'community_service_id' => $serviceId,
                        'prodi_id' => $this->prodi_id,
                        'user_id' => $this->user_id,
                        'pelaksana' => $pelaksana,
                        'tahun' => $tahun,
                        'mitra_sasaran' => $this->nama_mitra,
                        'lokasi' => $this->lokasi_kegiatan ?? 'Wilayah Kemitraan PKTJ Tegal',
                        'deskripsi_manfaat' => 'Pencatatan dan perlindungan hak cipta atas modul/panduan dan luaran teknologi pengabdian masyarakat.',
                        'indikator_keberhasilan' => $nomorHki ? "No. Pendaftaran/Sertifikat: {$nomorHki}" : 'Sertifikat Hak Cipta Terdaftar di DJKI',
                        'tingkat_kepuasan_mitra' => '95% (Sangat Baik)',
                        'berkas_luaran' => $laporanPdf,
                    ]
                );
                $createdOutputs->push($output);
            }

            // 3. Prosiding Seminar
            if (! empty($capaianLuaran['prosiding']['nama_konferensi']) || ! empty($capaianLuaran['prosiding']['link_prosiding'])) {
                $konf = $capaianLuaran['prosiding']['nama_konferensi'] ?? 'Seminar Nasional Pengabdian';
                $linkProsiding = $capaianLuaran['prosiding']['link_prosiding'] ?? null;
                $output = CommunityServiceOutput::updateOrCreate(
                    [
                        'proposal_id' => $this->id,
                        'kategori' => 'publikasi',
                        'judul' => "Prosiding Seminar PkM: {$konf} - {$this->judul}",
                    ],
                    [
                        'community_service_id' => $serviceId,
                        'prodi_id' => $this->prodi_id,
                        'user_id' => $this->user_id,
                        'pelaksana' => $pelaksana,
                        'tahun' => $tahun,
                        'mitra_sasaran' => $this->nama_mitra,
                        'lokasi' => $this->lokasi_kegiatan ?? 'Wilayah Kemitraan PKTJ Tegal',
                        'deskripsi_manfaat' => "Diseminasi prosiding seminar ilmiah pengabdian pada {$konf}.",
                        'indikator_keberhasilan' => 'Naskah prosiding dipresentasikan dan diterbitkan.',
                        'tingkat_kepuasan_mitra' => '95% (Sangat Baik)',
                        'link_dokumen' => $linkProsiding,
                        'berkas_luaran' => $laporanPdf,
                    ]
                );
                $createdOutputs->push($output);
            }

            // 4. Produk Rekayasa / Teknologi Tepat Guna (TTG) / Modul
            if (! empty($capaianLuaran['produk']['spesifikasi']) || ! empty($capaianLuaran['produk']['link_dokumentasi'])) {
                $spesifikasi = $capaianLuaran['produk']['spesifikasi'] ?? 'Penerapan Teknologi Tepat Guna';
                $linkProduk = $capaianLuaran['produk']['link_dokumentasi'] ?? null;
                $output = CommunityServiceOutput::updateOrCreate(
                    [
                        'proposal_id' => $this->id,
                        'kategori' => 'ttg',
                        'judul' => "Teknologi Tepat Guna: {$this->judul}",
                    ],
                    [
                        'community_service_id' => $serviceId,
                        'prodi_id' => $this->prodi_id,
                        'user_id' => $this->user_id,
                        'pelaksana' => $pelaksana,
                        'tahun' => $tahun,
                        'mitra_sasaran' => $this->nama_mitra,
                        'lokasi' => $this->lokasi_kegiatan ?? 'Wilayah Kemitraan PKTJ Tegal',
                        'deskripsi_manfaat' => 'Penerapan teknologi tepat guna dan standardisasi keselamatan transportasi di lokasi mitra.',
                        'indikator_keberhasilan' => $spesifikasi,
                        'tingkat_kepuasan_mitra' => '96% (Sangat Baik)',
                        'link_dokumen' => $linkProduk,
                        'berkas_luaran' => $laporanPdf,
                    ]
                );
                $createdOutputs->push($output);
            }
        }

        // 5. Fallback jika capaian_luaran belum ada atau kosong: sinkronkan luaran utama berbasis proposal
        if ($createdOutputs->isEmpty()) {
            $defaultOutput = CommunityServiceOutput::updateOrCreate(
                [
                    'proposal_id' => $this->id,
                    'judul' => "Penerapan Hasil Pengabdian kepada Masyarakat: {$this->judul}",
                ],
                [
                    'kategori' => 'ttg',
                    'community_service_id' => $serviceId,
                    'prodi_id' => $this->prodi_id,
                    'user_id' => $this->user_id,
                    'pelaksana' => $pelaksana,
                    'tahun' => $tahun,
                    'mitra_sasaran' => $this->nama_mitra,
                    'lokasi' => $this->lokasi_kegiatan ?? 'Wilayah Kemitraan PKTJ Tegal',
                    'deskripsi_manfaat' => $this->abstrak ?? 'Implementasi solusi teknologi dan tata kelola keselamatan transportasi pada mitra sasaran.',
                    'indikator_keberhasilan' => 'Terselesaikannya program pengabdian dengan serah terima luaran teknologi pada mitra sasaran.',
                    'tingkat_kepuasan_mitra' => '95% (Sangat Baik)',
                    'berkas_luaran' => $laporanPdf,
                ]
            );
            $createdOutputs->push($defaultOutput);
        }

        return $createdOutputs;
    }

    /**
     * Sinkronisasi data mitra usulan dengan direktori Kerjasama P3M.
     */
    public function syncWithCollaboration(): ?Collaboration
    {
        if (! $this->nama_mitra && ! $this->collaboration_id) {
            return null;
        }

        if ($this->collaboration_id) {
            $collab = Collaboration::find($this->collaboration_id);
            if ($collab) {
                $collab->update([
                    'proposal_id' => $this->id,
                    'nilai_anggaran' => ($collab->nilai_anggaran > 0) ? $collab->nilai_anggaran : ($this->dana_mitra ?? 0),
                ]);

                return $collab;
            }
        }

        if ($this->nama_mitra) {
            $collab = Collaboration::firstOrCreate(
                [
                    'nama_mitra' => $this->nama_mitra,
                    'judul_kerjasama' => $this->judul,
                ],
                [
                    'jenis_kegiatan' => $this->jenis === 'pengabdian' ? 'pengabdian' : 'penelitian',
                    'kategori_mitra' => 'industri',
                    'prodi_id' => $this->prodi_id,
                    'proposal_id' => $this->id,
                    'nomor_mou_pks' => 'PKS/SIM-P3M/'.($this->tahun_anggaran ?? date('Y')).'/'.str_pad($this->id, 4, '0', STR_PAD_LEFT),
                    'tahun' => $this->tahun_anggaran ?? (int) date('Y'),
                    'status_kerjasama' => 'aktif',
                    'nilai_anggaran' => $this->dana_mitra ?? 0,
                    'deskripsi' => ($this->jenis === 'pengabdian' ? 'Kerjasama kemitraan pengabdian kepada masyarakat terintegrasi usulan SIM P3M: ' : 'Kerjasama kemitraan riset terapan terintegrasi usulan SIM P3M: ').$this->judul,
                    'file_dokumen' => $this->file_mitra,
                ]
            );

            if ($this->collaboration_id !== $collab->id) {
                $this->updateQuietly(['collaboration_id' => $collab->id]);
            }

            return $collab;
        }

        return null;
    }

    public function ketua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProposalMember::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(ProposalBudget::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProposalReview::class);
    }

    public function activeReviews(): HasMany
    {
        return $this->hasMany(ProposalReview::class)
            ->where('status_review', '!=', ProposalReview::STATUS_DITOLAK);
    }

    public function rejectedReviews(): HasMany
    {
        return $this->hasMany(ProposalReview::class)
            ->where('status_review', ProposalReview::STATUS_DITOLAK)
            ->latest('ditolak_review_at');
    }

    /**
     * Himpun seluruh ID akun yang berkonflik kepentingan dengan usulan ini
     * (Ketua Tim maupun Anggota Tim berdasarkan user_id atau kecocokan NIDN/NIP).
     *
     * @return list<int>
     */
    public function conflictingReviewerIds(): array
    {
        $this->loadMissing('members');

        $ids = [];
        if ($this->user_id) {
            $ids[] = (int) $this->user_id;
        }

        $identityCodes = [];
        foreach ($this->members as $member) {
            if ($member->user_id) {
                $ids[] = (int) $member->user_id;
            }
            if (! empty($member->nidn_nim)) {
                $identityCodes[] = trim((string) $member->nidn_nim);
            }
            if (! empty($member->nip_nik)) {
                $identityCodes[] = trim((string) $member->nip_nik);
            }
        }

        $identityCodes = array_values(array_unique(array_filter($identityCodes)));
        if (! empty($identityCodes)) {
            $matchedIds = User::whereIn('nidn_nip', $identityCodes)->pluck('id')->all();
            foreach ($matchedIds as $matchedId) {
                $ids[] = (int) $matchedId;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Periksa apakah calon Penilai berkonflik kepentingan (ketua atau anggota tim usulan).
     */
    public function hasReviewerConflict(User|int $reviewer): bool
    {
        $reviewerId = $reviewer instanceof User ? (int) $reviewer->id : (int) $reviewer;

        if (in_array($reviewerId, $this->conflictingReviewerIds(), true)) {
            return true;
        }

        if ($reviewer instanceof User && ! empty($reviewer->nidn_nip)) {
            $this->loadMissing('members');
            $code = trim((string) $reviewer->nidn_nip);

            foreach ($this->members as $member) {
                if (
                    (! empty($member->nidn_nim) && trim((string) $member->nidn_nim) === $code)
                    || (! empty($member->nip_nik) && trim((string) $member->nip_nik) === $code)
                ) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Deteksi tahap penugasan penilaian aktif berdasarkan berkas terakhir yang masuk.
     */
    public function resolveDefaultReviewStage(): string
    {
        $this->loadMissing(['monev', 'finalReport']);

        if (
            $this->finalReport
            && $this->finalReport->status_laporan !== 'draft'
            && $this->finalReport->status_laporan !== 'diterima'
        ) {
            return ProposalReview::STAGE_FINAL_REPORT;
        }

        if (
            $this->monev
            && in_array($this->monev->status_monev, ProposalMonev::PENDING_ASSESSMENT_STATUSES, true)
        ) {
            return ProposalReview::STAGE_MONEV;
        }

        return ProposalReview::STAGE_PROPOSAL;
    }

    /**
     * Daftar tahap penugasan yang berkasnya sudah siap ditugaskan ke Penilai.
     *
     * @return list<string>
     */
    public function availableReviewStages(): array
    {
        $this->loadMissing(['monev', 'finalReport']);

        $stages = [ProposalReview::STAGE_PROPOSAL];

        if ($this->monev && $this->monev->status_monev !== 'draft') {
            $stages[] = ProposalReview::STAGE_MONEV;
        }

        if ($this->finalReport && $this->finalReport->status_laporan !== 'draft') {
            $stages[] = ProposalReview::STAGE_FINAL_REPORT;
        }

        return $stages;
    }

    /**
     * Periksa apakah seluruh penilai aktif pada tahap tertentu sudah selesai menilai
     * dan tahap tersebut sedang menunggu keputusan akhir Admin.
     */
    public function isStageAwaitingDecision(string $stage): bool
    {
        $this->loadMissing(['activeReviews', 'monev', 'finalReport']);

        $stageEligible = match ($stage) {
            ProposalReview::STAGE_PROPOSAL => in_array($this->status, ['diajukan', 'verifikasi_administrasi', 'sedang_direview'], true),
            ProposalReview::STAGE_MONEV => $this->monev !== null
                && in_array($this->monev->status_monev, ['terkirim', 'diajukan', 'proses_penilaian', 'dalam_penilaian', 'menunggu_keputusan'], true),
            ProposalReview::STAGE_FINAL_REPORT => $this->finalReport !== null
                && in_array($this->finalReport->status_laporan, ['terkirim', 'diajukan', 'proses_review', 'dalam_review', 'menunggu_keputusan'], true),
            default => false,
        };

        if (! $stageEligible) {
            return false;
        }

        $stageReviews = $this->activeReviews->where('tahap_review', $stage);

        return $stageReviews->isNotEmpty()
            && $stageReviews->every(fn (ProposalReview $r) => $r->status_review === ProposalReview::STATUS_SELESAI);
    }

    /**
     * Tentukan tahap kegiatan yang siap ditetapkan keputusan akhirnya oleh Admin.
     */
    public function resolveDecisionStage(): ?string
    {
        foreach ([ProposalReview::STAGE_FINAL_REPORT, ProposalReview::STAGE_MONEV, ProposalReview::STAGE_PROPOSAL] as $stage) {
            if ($this->isStageAwaitingDecision($stage)) {
                return $stage;
            }
        }

        return null;
    }

    /**
     * Periksa apakah usulan memiliki penugasan penilai aktif yang sudah melewati batas waktu.
     */
    public function hasOverdueActiveReview(): bool
    {
        $this->loadMissing('activeReviews');
        $today = now()->startOfDay();

        return $this->activeReviews->contains(function (ProposalReview $review) use ($today) {
            return $review->status_review !== ProposalReview::STATUS_SELESAI
                && $review->batas_waktu_review !== null
                && Carbon::parse($review->batas_waktu_review)->startOfDay()->lt($today);
        });
    }

    /**
     * Buka kembali penugasan penilai tahap terkait saat dosen mengunggah revisi
     * agar penilai dapat menilai ulang dan meneruskan ke antrean keputusan Admin.
     */
    public function reopenStageReviewsForRevision(string $stage): void
    {
        $this->activeReviews()
            ->where('tahap_review', $stage)
            ->where('status_review', ProposalReview::STATUS_SELESAI)
            ->update([
                'status_review' => ProposalReview::STATUS_PROSES,
                'konfirmasi_hasil' => 'tidak_setuju',
            ]);
    }

    public function monev(): HasOne
    {
        return $this->hasOne(ProposalMonev::class);
    }

    public function finalReport(): HasOne
    {
        return $this->hasOne(ProposalFinalReport::class);
    }

    public function scopePenelitian($query)
    {
        return $query->where('jenis', 'penelitian');
    }

    public function scopePengabdian($query)
    {
        return $query->where('jenis', 'pengabdian');
    }

    public function isArchived(): bool
    {
        return $this->status === 'archive';
    }

    public function canBeArchived(): bool
    {
        return in_array($this->status, ['diterima', 'pelaksanaan', 'laporan_akhir']);
    }

    /**
     * Periksa apakah usulan memiliki tindak lanjut mendesak bagi peneliti
     * (revisi proposal, belum mengirim Monev, atau belum mengirim/merevisi Laporan Akhir).
     */
    public function needsResearcherAction(): bool
    {
        if ($this->status === 'revisi') {
            return true;
        }

        if (in_array($this->status, ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'], true)) {
            $this->loadMissing(['monev', 'finalReport']);

            if (! $this->monev || $this->monev->status_monev === 'draft') {
                return true;
            }

            if (! $this->finalReport || in_array($this->finalReport->status_laporan, ['draft', 'revisi'], true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Hitung jumlah usulan milik peneliti yang membutuhkan tindak lanjut segera.
     */
    public static function countPendingActionForUser(int $userId): int
    {
        return self::where('user_id', $userId)
            ->where(function ($query) {
                $query->where('status', 'revisi')
                    ->orWhere(function ($sub) {
                        $sub->whereIn('status', ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'])
                            ->where(function ($phase) {
                                $phase->whereDoesntHave('monev')
                                    ->orWhereHas('monev', fn ($m) => $m->where('status_monev', 'draft'))
                                    ->orWhereDoesntHave('finalReport')
                                    ->orWhereHas('finalReport', fn ($f) => $f->whereIn('status_laporan', ['draft', 'revisi']));
                            });
                    });
            })
            ->count();
    }

    /**
     * Kembalikan informasi rekening bank pencairan dengan prioritas dari Profil Dosen Ketua
     * dan cadangan kolom historis usulan.
     *
     * @return array{nama: ?string, rekening: ?string, pemilik: string}
     */
    public function resolvedBankInfo(): array
    {
        $this->loadMissing('ketua');

        $nama = $this->ketua?->bank_nama ?: $this->bank_nama;
        $rekening = $this->ketua?->bank_rekening ?: $this->bank_rekening;
        $pemilik = $this->ketua?->bank_pemilik ?: ($this->bank_pemilik ?: ($this->ketua?->name ?? '-'));

        return [
            'nama' => $nama,
            'rekening' => $rekening,
            'pemilik' => $pemilik,
        ];
    }

    /**
     * Tentukan tombol aksi cepat kontekstual untuk kartu kegiatan di Beranda Dosen.
     *
     * @return array{label: string, url: string, style: string}
     */
    public function quickActionForResearcher(): array
    {
        $this->loadMissing(['monev', 'finalReport']);

        if ($this->status === 'draft') {
            return [
                'label' => 'Lanjutkan Draf',
                'url' => route('dosen.proposals.edit', $this),
                'style' => 'bg-[#0B2A59] text-white hover:bg-blue-900',
            ];
        }

        if ($this->status === 'revisi') {
            return [
                'label' => 'Unggah Revisi',
                'url' => route('dosen.proposals.show', ['proposal' => $this, 'tab' => 'proposal']),
                'style' => 'bg-rose-700 text-white hover:bg-rose-800',
            ];
        }

        if (in_array($this->status, ['diterima', 'pelaksanaan', 'laporan_akhir'], true)) {
            if (! $this->monev || $this->monev->status_monev === 'draft') {
                return [
                    'label' => $this->monev ? 'Lanjutkan Draf Monev' : 'Isi Monev',
                    'url' => route('dosen.proposals.monev.create', $this),
                    'style' => 'bg-amber-600 text-white hover:bg-amber-700',
                ];
            }

            if ($this->monev->status_monev === 'revisi') {
                return [
                    'label' => 'Perbaiki Monev',
                    'url' => route('dosen.proposals.monev.create', $this),
                    'style' => 'bg-rose-700 text-white hover:bg-rose-800',
                ];
            }

            if (! $this->finalReport || $this->finalReport->status_laporan === 'draft') {
                return [
                    'label' => $this->finalReport ? 'Lanjutkan Laporan Akhir' : 'Isi Laporan Akhir',
                    'url' => route('dosen.proposals.final-report.create', $this),
                    'style' => 'bg-emerald-700 text-white hover:bg-emerald-800',
                ];
            }

            if ($this->finalReport->status_laporan === 'revisi') {
                return [
                    'label' => 'Unggah Revisi Laporan',
                    'url' => route('dosen.proposals.show', ['proposal' => $this, 'tab' => 'laporan']),
                    'style' => 'bg-rose-700 text-white hover:bg-rose-800',
                ];
            }
        }

        return [
            'label' => 'Buka Ruang Kerja',
            'url' => route('dosen.proposals.show', $this),
            'style' => 'bg-slate-100 text-[#0B2A59] border border-slate-300 hover:bg-slate-200',
        ];
    }
}
