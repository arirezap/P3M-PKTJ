<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class ReviewRubricCriterion extends Model
{
    use HasFactory;

    public const TYPES = [
        'penelitian' => 'Penelitian',
        'pengabdian' => 'Pengabdian kepada Masyarakat',
    ];

    protected $fillable = [
        'tahap',
        'jenis',
        'kode_kriteria',
        'nama_kriteria',
        'deskripsi',
        'bobot',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'bobot' => 'integer',
            'urutan' => 'integer',
        ];
    }

    /**
     * Daftar kriteria dan bobot standar baku P3M PKTJ per tahap dan jenis kegiatan.
     *
     * @return array<int, array{key: string, nama: string, bobot: int, desc: string}>
     */
    public static function defaultRubric(string $stage, string $jenis = 'penelitian'): array
    {
        $normalizedJenis = $jenis === 'pengabdian' ? 'pengabdian' : 'penelitian';

        if ($stage === ProposalReview::STAGE_MONEV) {
            $isPkm = ($normalizedJenis === 'pengabdian');

            return [
                1 => [
                    'key' => 'monev_1',
                    'nama' => $isPkm ? 'Capaian Kegiatan Pengabdian kepada Masyarakat' : 'Capaian Penelitian',
                    'bobot' => 25,
                    'desc' => $isPkm
                        ? 'Tingkat kemajuan pelaksanaan program pendampingan/pemberdayaan mitra dibandingkan rencana kerja.'
                        : 'Tingkat kemajuan pelaksanaan riset dibandingkan rencana metodologi.',
                ],
                2 => [
                    'key' => 'monev_2',
                    'nama' => 'Publikasi Ilmiah',
                    'bobot' => 20,
                    'desc' => 'Kemajuan penulisan, pengajuan, atau terbitnya artikel ilmiah pada jurnal nasional atau internasional.',
                ],
                3 => [
                    'key' => 'monev_3',
                    'nama' => 'Pemakalah dalam Pertemuan Ilmiah',
                    'bobot' => 10,
                    'desc' => 'Ketercapaian diseminasi hasil sementara pada seminar nasional atau internasional.',
                ],
                4 => [
                    'key' => 'monev_4',
                    'nama' => 'Hak Kekayaan Intelektual (HKI)',
                    'bobot' => 5,
                    'desc' => 'Kemajuan penyiapan dokumen atau pendaftaran paten, hak cipta, dan desain industri.',
                ],
                5 => [
                    'key' => 'monev_5',
                    'nama' => 'Teknologi Tepat Guna (TTG)',
                    'bobot' => 10,
                    'desc' => $isPkm
                        ? 'Kesiapan penerapan teknologi atau alat bantu operasional pada mitra sasaran.'
                        : 'Pengembangan teknologi atau perangkat terapan pendukung keselamatan transportasi.',
                ],
                6 => [
                    'key' => 'monev_6',
                    'nama' => 'Produk / Purwarupa / Rekayasa Sosial',
                    'bobot' => 20,
                    'desc' => $isPkm
                        ? 'Kualitas produk/model pemberdayaan yang telah diujicobakan bersama mitra.'
                        : 'Kualitas purwarupa, model, atau rekayasa yang dihasilkan di laboratorium maupun lapangan.',
                ],
                7 => [
                    'key' => 'monev_7',
                    'nama' => 'Buku Ajar / Monograf / Modul',
                    'bobot' => 10,
                    'desc' => $isPkm
                        ? 'Ketersediaan modul pelatihan, buku panduan mitra, atau monograf terapan.'
                        : 'Kemajuan penyusunan draf buku ajar, monograf, atau bahan ajar berbasis riset.',
                ],
            ];
        }

        if ($stage === ProposalReview::STAGE_FINAL_REPORT) {
            $isPkm = ($normalizedJenis === 'pengabdian');

            return [
                1 => [
                    'key' => 'kriteria_1',
                    'nama' => $isPkm
                        ? 'Kesesuaian Hasil Pelaksanaan dengan Tujuan Pengabdian'
                        : 'Kesesuaian Hasil dengan Tujuan Penelitian',
                    'bobot' => 30,
                    'desc' => $isPkm
                        ? 'Ketuntasan pemecahan masalah mitra dan kesesuaian pelaksanaan kegiatan lapangan dengan usulan.'
                        : 'Ketajaman analisis temuan akhir, validitas data, serta kesesuaiannya dengan rumusan masalah dan tujuan riset.',
                ],
                2 => [
                    'key' => 'kriteria_2',
                    'nama' => 'Realisasi Capaian Luaran Definitif',
                    'bobot' => 30,
                    'desc' => $isPkm
                        ? 'Ketercapaian luaran pengabdian yang dijanjikan (produk/modul/publikasi/penerapan TTG di mitra).'
                        : 'Ketercapaian target luaran yang dijanjikan (publikasi jurnal, HKI/paten, produk TTG, dan buku ajar).',
                ],
                3 => [
                    'key' => 'kriteria_3',
                    'nama' => $isPkm
                        ? 'Dampak & Kemanfaatan bagi Mitra Sasaran'
                        : 'Tingkat Kemanfaatan Hasil',
                    'bobot' => 25,
                    'desc' => $isPkm
                        ? 'Dampak nyata kegiatan terhadap peningkatan kompetensi, keselamatan, dan produktivitas mitra.'
                        : 'Kontribusi nyata hasil riset bagi keselamatan transportasi, kebijakan PKTJ, dan pengguna manfaat.',
                ],
                4 => [
                    'key' => 'kriteria_4',
                    'nama' => 'Kualitas Penyajian Laporan & Pertanggungjawaban Anggaran',
                    'bobot' => 15,
                    'desc' => 'Sistematika penulisan laporan akhir, kelengkapan bukti pendukung, dan kewajaran realisasi serapan anggaran.',
                ],
            ];
        }

        if ($normalizedJenis === 'pengabdian') {
            return [
                1 => [
                    'key' => 'kriteria_1',
                    'nama' => 'Analisis Situasi',
                    'bobot' => 20,
                    'desc' => 'Kondisi riil mitra sasaran saat ini dan urgensi persoalan umum yang dihadapi mitra (sekolah, bengkel, karoseri, pengemudi, atau masyarakat).',
                ],
                2 => [
                    'key' => 'kriteria_2',
                    'nama' => 'Permasalahan Prioritas & Solusi',
                    'bobot' => 15,
                    'desc' => 'Ketajaman penetapan masalah prioritas mitra serta kesesuaian solusi teknologi/pelatihan dengan kompetensi keahlian tim dosen PKTJ.',
                ],
                3 => [
                    'key' => 'kriteria_3',
                    'nama' => 'Target Luaran',
                    'bobot' => 15,
                    'desc' => 'Jenis luaran dan ketepatan spesifikasi luaran yang dijanjikan sesuai kebutuhan nyata kegiatan pengabdian.',
                ],
                4 => [
                    'key' => 'kriteria_4',
                    'nama' => 'Ketepatan Metode Pendekatan',
                    'bobot' => 20,
                    'desc' => 'Efektivitas metode pendekatan pemecahan masalah, susunan rencana kegiatan, dan keaktifan partisipasi pihak mitra.',
                ],
                5 => [
                    'key' => 'kriteria_5',
                    'nama' => 'Kelayakan Institusi Perguruan Tinggi',
                    'bobot' => 10,
                    'desc' => 'Kualifikasi tim pelaksana, relevansi keahlian, sinergi peran, rekam jejak pengabdian, kewajaran jadwal, dan kelengkapan lampiran.',
                ],
                6 => [
                    'key' => 'kriteria_6',
                    'nama' => 'Kelayakan Usulan Anggaran Biaya',
                    'bobot' => 20,
                    'desc' => 'Kewajaran alokasi anggaran: bahan habis pakai, peralatan kerja, transportasi lapangan, dan operasional lain.',
                ],
            ];
        }

        return [
            1 => [
                'key' => 'kriteria_1',
                'nama' => 'Perumusan Masalah, Tujuan, dan Peta Jalan',
                'bobot' => 15,
                'desc' => 'Ketajaman perumusan masalah penelitian keselamatan transportasi, kejelasan tujuan, dan kesesuaian dengan Roadmap Penelitian PKTJ.',
            ],
            2 => [
                'key' => 'kriteria_2',
                'nama' => 'Luaran (Proses dan Produk)',
                'bobot' => 35,
                'desc' => 'Kebermaknaan target hasil: produk/kebijakan/model/TTG, HKI Paten/Hak Cipta, serta publikasi ilmiah berkala nasional/internasional.',
            ],
            3 => [
                'key' => 'kriteria_3',
                'nama' => 'Tinjauan Pustaka',
                'bobot' => 15,
                'desc' => 'Kedalaman studi pustaka, kemutakhiran referensi jurnal 5 tahun terakhir, rekam jejak tim, dan studi pendahuluan.',
            ],
            4 => [
                'key' => 'kriteria_4',
                'nama' => 'Metode Penelitian',
                'bobot' => 20,
                'desc' => 'Desain ketepatan metode penelitian, keandalan instrumen uji laboratorium/lapangan, dan teknik analisis data.',
            ],
            5 => [
                'key' => 'kriteria_5',
                'nama' => 'Kelayakan Pelaksanaan',
                'bobot' => 15,
                'desc' => 'Kesesuaian jadwal kegiatan, kualifikasi dan pembagian personalia tim, kewajaran rincian RAB, serta sarana penunjang.',
            ],
        ];
    }

    /**
     * Isi data awal rubrik standar baku P3M PKTJ apabila tabel masih kosong.
     */
    public static function seedDefaultsIfEmpty(?string $stage = null, ?string $jenis = null): void
    {
        if (! Schema::hasTable('review_rubric_criteria')) {
            return;
        }

        $stages = $stage ? [$stage] : array_keys(ProposalReview::STAGES);
        $types = $jenis ? [$jenis] : array_keys(self::TYPES);

        foreach ($stages as $s) {
            foreach ($types as $t) {
                $exists = self::query()
                    ->where('tahap', $s)
                    ->where('jenis', $t)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $now = now();
                $rows = [];
                $order = 1;
                foreach (self::defaultRubric($s, $t) as $item) {
                    $rows[] = [
                        'tahap' => $s,
                        'jenis' => $t,
                        'kode_kriteria' => $item['key'],
                        'nama_kriteria' => $item['nama'],
                        'deskripsi' => $item['desc'],
                        'bobot' => (int) $item['bobot'],
                        'urutan' => $order++,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if ($rows !== []) {
                    self::query()->insert($rows);
                }
            }
        }
    }

    /**
     * Ambil daftar kriteria rubrik aktif dari basis data, dengan cadangan aman ke standar baku.
     *
     * @return array<int, array{key: string, nama: string, bobot: int, desc: string}>
     */
    public static function activeRubric(string $stage, string $jenis = 'penelitian'): array
    {
        $normalizedJenis = $jenis === 'pengabdian' ? 'pengabdian' : 'penelitian';

        if (! Schema::hasTable('review_rubric_criteria')) {
            return self::defaultRubric($stage, $normalizedJenis);
        }

        $records = self::query()
            ->where('tahap', $stage)
            ->where('jenis', $normalizedJenis)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        if ($records->isEmpty()) {
            return self::defaultRubric($stage, $normalizedJenis);
        }

        $rubric = [];
        $index = 1;
        foreach ($records as $record) {
            $rubric[$index++] = [
                'key' => $record->kode_kriteria,
                'nama' => $record->nama_kriteria,
                'bobot' => (int) $record->bobot,
                'desc' => (string) ($record->deskripsi ?? ''),
            ];
        }

        return $rubric;
    }

    /**
     * Simpan satu paket rubrik utuh secara atomik (total bobot wajib tepat 100%).
     *
     * @param  array<int, array{nama: string, bobot: int|string, desc?: string|null}>  $items
     */
    public static function replacePackage(string $stage, string $jenis, array $items): void
    {
        $normalizedJenis = $jenis === 'pengabdian' ? 'pengabdian' : 'penelitian';
        $prefix = $stage === ProposalReview::STAGE_MONEV ? 'monev_' : 'kriteria_';

        $totalWeight = 0;
        $prepared = [];
        $order = 1;

        foreach ($items as $item) {
            $weight = (int) ($item['bobot'] ?? 0);
            $totalWeight += $weight;
            $prepared[] = [
                'tahap' => $stage,
                'jenis' => $normalizedJenis,
                'kode_kriteria' => $prefix.$order,
                'nama_kriteria' => trim((string) ($item['nama'] ?? '')),
                'deskripsi' => trim((string) ($item['desc'] ?? '')) ?: null,
                'bobot' => $weight,
                'urutan' => $order,
            ];
            $order++;
        }

        if ($prepared === [] || $totalWeight !== 100) {
            throw ValidationException::withMessages([
                'criteria' => "Total bobot seluruh kriteria wajib berjumlah tepat 100% (saat ini {$totalWeight}%).",
            ]);
        }

        DB::transaction(function () use ($stage, $normalizedJenis, $prepared): void {
            self::query()
                ->where('tahap', $stage)
                ->where('jenis', $normalizedJenis)
                ->delete();

            $now = now();
            foreach ($prepared as $row) {
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                self::query()->insert($row);
            }
        });
    }

    /**
     * Pulihkan paket rubrik ke daftar kriteria dan bobot standar baku P3M PKTJ.
     */
    public static function resetToDefaults(string $stage, string $jenis): void
    {
        $defaults = self::defaultRubric($stage, $jenis);

        self::replacePackage($stage, $jenis, array_values($defaults));
    }

    /**
     * Ringkasan jumlah kriteria dan total bobot untuk seluruh 6 kombinasi tahap dan jenis.
     *
     * @return array<int, array{tahap: string, tahap_label: string, jenis: string, jenis_label: string, count: int, total_bobot: int}>
     */
    public static function packageSummaries(): array
    {
        $summaries = [];

        foreach (ProposalReview::STAGES as $stageKey => $stageLabel) {
            foreach (self::TYPES as $typeKey => $typeLabel) {
                $rubric = self::activeRubric($stageKey, $typeKey);
                $summaries[] = [
                    'tahap' => $stageKey,
                    'tahap_label' => $stageLabel,
                    'jenis' => $typeKey,
                    'jenis_label' => $typeLabel,
                    'count' => count($rubric),
                    'total_bobot' => (int) collect($rubric)->sum('bobot'),
                ];
            }
        }

        return $summaries;
    }
}
