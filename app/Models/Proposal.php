<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Proposal extends Model
{
    use HasFactory;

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

    public function communityService(): HasOne
    {
        return $this->hasOne(CommunityService::class);
    }

    public function communityServiceOutputs(): HasMany
    {
        return $this->hasMany(CommunityServiceOutput::class);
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
        $dana = $this->dana_disetujui ?? ($this->dana_usulan ?? 0);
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
                'sumber_dana' => $this->sumber_dana ?? 'DIPA PKTJ',
                'anggaran' => $dana,
                'berkas_laporan' => $laporanPdf,
                'status' => 'Selesai',
            ]
        );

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
}
