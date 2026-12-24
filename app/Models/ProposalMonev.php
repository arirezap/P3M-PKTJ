<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProposalMonev extends Model
{
    use HasFactory;

    /**
     * Daftar status Monev yang menunggu penilaian penilai PKTJ.
     *
     * @var array<int, string>
     */
    public const PENDING_ASSESSMENT_STATUSES = [
        'terkirim',
        'diajukan',
        'proses_penilaian',
        'dalam_penilaian',
        'menunggu_keputusan',
        'revisi',
    ];

    protected $table = 'proposal_monevs';

    protected $fillable = [
        'proposal_id',
        'user_id',
        'capaian_penelitian',
        'publikasi_ilmiah',
        'pemakalah_ilmiah',
        'hki',
        'teknologi_tepat_guna',
        'produk_purwarupa',
        'buku_ajar',
        'kegiatan_terlaksana',
        'kesesuaian_waktu',
        'kesesuaian_metode',
        'kesesuaian_personalia',
        'kesesuaian_anggaran',
        'kesesuaian_sarpras',
        'kesesuaian_target',
        'file_bukti_luaran',
        'status_monev',
        'total_skor_monev',
        'catatan_reviewer',
        'batas_waktu_revisi',
        'keputusan_monev_at',
        'konfirmasi_hasil',
        'tanggal_monev',
    ];

    protected function casts(): array
    {
        return [
            'total_skor_monev' => 'decimal:2',
            'batas_waktu_revisi' => 'date',
            'keputusan_monev_at' => 'datetime',
            'tanggal_monev' => 'datetime',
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

    /**
     * Skema baku 7 pertanyaan pilihan ganda capaian kinerja Monev (seragam Penelitian & Pengabdian).
     *
     * @return list<array{field: string, number: int, title: string, hint: string, options: array<string, string>}>
     */
    public static function multipleChoiceSchema(string $jenis = 'penelitian'): array
    {
        $isPkm = $jenis === 'pengabdian';
        $kegiatanLabel = $isPkm ? 'Pengabdian kepada Masyarakat' : 'Penelitian';

        return [
            [
                'field' => 'capaian_penelitian',
                'number' => 1,
                'title' => 'Capaian '.$kegiatanLabel,
                'hint' => $isPkm
                    ? 'Tingkat ketercapaian pelaksanaan program pemberdayaan mitra dan kegiatan lapangan.'
                    : 'Tingkat ketercapaian pelaksanaan metodologi dan tahapan kegiatan utama riset di lapangan.',
                'options' => [
                    '25%' => '25% (Tahap awal persiapan & koordinasi)',
                    '50%' => '50% (Pelaksanaan kegiatan / uji lapangan)',
                    '75%' => '75% (Analisis data dan kompilasi hasil)',
                    '100%' => '100% (Seluruh rangkaian kegiatan selesai)',
                ],
            ],
            [
                'field' => 'publikasi_ilmiah',
                'number' => 2,
                'title' => 'Publikasi Ilmiah',
                'hint' => 'Status luaran publikasi naskah artikel ilmiah pada jurnal nasional terakreditasi atau jurnal internasional.',
                'options' => [
                    'Belum Ada' => 'Belum Ada (Dalam penulisan draf)',
                    'Draf Artikel' => 'Draf Artikel Lengkap',
                    'Submitted' => 'Submitted / Under Review',
                    'Accepted/Published' => 'Accepted / Published',
                ],
            ],
            [
                'field' => 'pemakalah_ilmiah',
                'number' => 3,
                'title' => 'Sebagai Pemakalah dalam Pertemuan Ilmiah',
                'hint' => 'Keikutsertaan diseminasi hasil kegiatan sebagai pemakalah pada forum seminar ilmiah.',
                'options' => [
                    'Belum Ada' => 'Belum Ada (Belum mendaftar)',
                    'Draf Makalah' => 'Draf Makalah Siap',
                    'Terdaftar' => 'Terdaftar Peserta / LoA',
                    'Sudah Presentasi' => 'Sudah Dipresentasikan',
                ],
            ],
            [
                'field' => 'hki',
                'number' => 4,
                'title' => 'Hak Kekayaan Intelektual (HKI)',
                'hint' => 'Status perlindungan kekayaan intelektual (Paten, Hak Cipta, Desain Industri) atas temuan kegiatan.',
                'options' => [
                    'Tidak Ditargetkan' => 'Tidak Ditargetkan',
                    'Draf Dokumen' => 'Draf Deskripsi Siap',
                    'Terdaftar' => 'Telah Didaftarkan ke DJKI',
                    'Granted/Sertifikat' => 'Granted / Terbit Sertifikat',
                ],
            ],
            [
                'field' => 'teknologi_tepat_guna',
                'number' => 5,
                'title' => 'Teknologi Tepat Guna',
                'hint' => 'Penerapan teknologi tepat guna (TTG) aplikatif yang bermanfaat pada sektor transportasi atau masyarakat.',
                'options' => [
                    'Tidak Ada' => 'Tidak Ada / Tidak Ditargetkan',
                    'Desain Konseptual' => 'Tahap Desain Konseptual',
                    'Uji Coba Lapangan' => 'Dalam Uji Coba Terbatas',
                    'Diterapkan Penuh' => 'Telah Diadopsi Pengguna',
                ],
            ],
            [
                'field' => 'produk_purwarupa',
                'number' => 6,
                'title' => 'Produk / Model / Purwarupa / Desain / Karya Seni / Rekayasa Sosial',
                'hint' => 'Wujud fisik atau model rekayasa berupa alat, prototipe fungsional, atau rekayasa keselamatan jalan.',
                'options' => [
                    'Belum Ada' => 'Belum Ada / Non-Fisik',
                    'Desain Prototipe' => 'Desain / Model Skala Kecil',
                    'Purwarupa Uji' => 'Purwarupa Siap Diuji',
                    'Produk Jadi' => 'Produk Jadi Terverifikasi',
                ],
            ],
            [
                'field' => 'buku_ajar',
                'number' => 7,
                'title' => 'Buku Ajar',
                'hint' => 'Pemanfaatan temuan kegiatan ke dalam buku ajar, modul praktikum taruna, atau buku monograf ber-ISBN.',
                'options' => [
                    'Belum Ada' => 'Belum Ada / Tidak Ditargetkan',
                    'Draf Bahan Ajar' => 'Draf Bab Buku / Modul',
                    'Proses Editing' => 'Proses Tata Letak & ISBN',
                    'Terbit ISBN' => 'Sudah Diterbitkan Ber-ISBN',
                ],
            ],
        ];
    }

    /**
     * Skema baku 7 pertanyaan esai evaluasi pelaksanaan Monev (seragam Penelitian & Pengabdian).
     *
     * @return list<array{field: string, number: int, title: string, hint: string, placeholder: string}>
     */
    public static function essaySchema(string $jenis = 'penelitian'): array
    {
        $isPkm = $jenis === 'pengabdian';
        $kegiatanLower = $isPkm ? 'pengabdian masyarakat' : 'penelitian';

        return [
            [
                'field' => 'kegiatan_terlaksana',
                'number' => 8,
                'title' => 'Uraikan kegiatan '.$kegiatanLower.' yang sudah dilaksanakan sampai dengan saat ini',
                'hint' => 'Tuliskan tahapan-tahapan yang sudah berhasil dirampungkan oleh tim pelaksana.',
                'placeholder' => 'Uraikan tahapan yang telah berjalan, seperti persiapan, koordinasi mitra, pengumpulan data, atau uji coba...',
            ],
            [
                'field' => 'kesesuaian_waktu',
                'number' => 9,
                'title' => 'Kesesuaian Waktu Pelaksanaan (berikan alasan bila tidak sesuai)',
                'hint' => 'Jelaskan ketepatan jadwal pelaksanaan terhadap matriks jadwal awal kegiatan.',
                'placeholder' => 'Jelaskan apakah tahapan berjalan sesuai jadwal atau terdapat pergeseran waktu dan alasannya...',
            ],
            [
                'field' => 'kesesuaian_metode',
                'number' => 10,
                'title' => 'Kesesuaian Metode atau Rancangan Kegiatan (berikan alasan bila tidak sesuai)',
                'hint' => 'Uraikan penerapan metodologi dan alasan jika terdapat penyesuaian di lapangan.',
                'placeholder' => 'Uraikan penerapan metode dan penyesuaian instrumen di lapangan bila ada...',
            ],
            [
                'field' => 'kesesuaian_personalia',
                'number' => 11,
                'title' => 'Kesesuaian Personalia (berikan alasan bila tidak sesuai)',
                'hint' => 'Jelaskan keterlibatan aktif ketua tim, anggota dosen, serta peran taruna PKTJ yang dilibatkan.',
                'placeholder' => 'Jelaskan kontribusi aktif personalia pelaksana dan pembagian tugas lapangan...',
            ],
            [
                'field' => 'kesesuaian_anggaran',
                'number' => 12,
                'title' => 'Kesesuaian Anggaran / Biaya Kegiatan (berikan alasan bila tidak sesuai)',
                'hint' => 'Uraikan serapan realisasi belanja (honorarium, bahan habis pakai, perjalanan, sewa) terhadap RAB.',
                'placeholder' => 'Uraikan realisasi penggunaan anggaran termin awal serta kendala serapan biaya bila ada...',
            ],
            [
                'field' => 'kesesuaian_sarpras',
                'number' => 13,
                'title' => 'Kesesuaian Sarana dan Prasarana (berikan alasan bila tidak sesuai)',
                'hint' => 'Jelaskan dukungan fasilitas laboratorium PKTJ, sarpras mitra, atau kendala fasilitas.',
                'placeholder' => 'Jelaskan ketersediaan fasilitas laboratorium, bengkel, atau sarana lokasi mitra...',
            ],
            [
                'field' => 'kesesuaian_target',
                'number' => 14,
                'title' => 'Kesesuaian Pelaksanaan dengan Usulan Kegiatan (berikan alasan bila tidak sesuai)',
                'hint' => 'Berikan analisis perbandingan antara target pada usulan awal dengan realitas lapangan.',
                'placeholder' => 'Uraikan capaian target serta langkah percepatan penyelesaian luaran hingga akhir kegiatan...',
            ],
        ];
    }

    /**
     * Mengubah status Monev dari Terkirim ke Proses Penilaian saat penilai ditugaskan.
     */
    public function startAssessmentIfSubmitted(): bool
    {
        if (! in_array($this->status_monev, ['terkirim', 'diajukan'], true)) {
            return false;
        }

        return $this->update(['status_monev' => 'proses_penilaian']);
    }
}
