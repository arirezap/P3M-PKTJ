<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalMonev;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenMonevLaporanTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;

    private User $dosenLain;

    private Prodi $prodi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4-TRO',
            'nama_prodi' => 'Teknologi Rekayasa Otomotif',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Hendro Peneliti',
            'email' => 'hendro.monev2@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->dosenLain = User::create([
            'name' => 'Dosen Peneliti Lain',
            'email' => 'dosenlain.monev2@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createProposal(array $attributes = []): Proposal
    {
        static $counter = 200;
        $counter++;

        return Proposal::create(array_merge([
            'kode_usulan' => 'USL-2026-MNV-'.str_pad($counter, 3, '0', STR_PAD_LEFT),
            'jenis' => 'penelitian',
            'judul' => 'Riset Evaluasi Lampu PJU Tenaga Surya '.$counter,
            'abstrak' => 'Ringkasan riset lampu PJU ramah lingkungan untuk jalur rawan kecelakaan.',
            'kata_kunci' => 'PJU, Solar Cell, Efisiensi Energi',
            'bidang_fokus' => 'Teknologi Rekayasa Transportasi',
            'topik_kegiatan' => 'Penerangan Jalan Berkelanjutan',
            'tahun_anggaran' => 2026,
            'lokasi_kegiatan' => 'Kampus PKTJ Tegal',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'skema' => 'Penelitian Terapan Vokasi',
            'total_anggaran' => 30000000,
            'status' => 'diterima',
        ], $attributes));
    }

    public function test_guest_cannot_access_monev_update_laporan(): void
    {
        $proposal = $this->createProposal();

        $this->post(route('dosen.monev.update-laporan', $proposal))->assertRedirect(route('login'));
    }

    public function test_dosen_can_view_monev_sub_menu_2_with_7_pg_and_7_essai_questions(): void
    {
        $proposal = $this->createProposal();

        $response = $this->actingAs($this->dosen)->get(route('dosen.monev.create', [
            'proposal' => $proposal,
            'sub' => 2,
        ]));

        $response->assertOk();
        $response->assertSee('Sub Menu 2: Laporan Monev');
        $response->assertSee('Pertanyaan Pilihan Ganda Capaian Penelitian');
        $response->assertSee('Pertanyaan Esai Evaluasi Pelaksanaan Kegiatan');

        // 7 Pertanyaan PG (format nomor 1.) s.d 7.))
        $response->assertSee('1.) Capaian Penelitian');
        $response->assertSee('2.) Publikasi Ilmiah');
        $response->assertSee('3.) Sebagai pemakalah dalam pertemuan ilmiah');
        $response->assertSee('4.) Hak Kekayaan Intelektual');
        $response->assertSee('5.) Teknologi Tepat Guna');
        $response->assertSee('6.) Produk/model/purwarupa/desain/Karya seni/rekayasa sosial');
        $response->assertSee('7.) Buku ajar');

        // 7 Pertanyaan Essai (format nomor 8.) s.d 14.))
        $response->assertSee('8.) Uraikan kegiatan penelitian yang sudah dilaksanakan sampai dengan saat ini');
        $response->assertSee('9.) Kesesuaian Waktu Penelitian (berikan alasan bila tidak sesuai)');
        $response->assertSee('10.) Kesesuaian Metode atau Rancangan Penelitian (berikan alasan bila tidak sesuai)');
        $response->assertSee('11.) Kesesuaian Personalia (berikan alasan bila tidak sesuai)');
        $response->assertSee('12.) Kesesuaiaan Anggaran/ Biaya Penelitian (berikan alasan bila tidak sesuai)');
        $response->assertSee('13.) Kesesuaian Sarana dan Prasarana (berikan alasan bila tidak sesuai)');
        $response->assertSee('14.) Kesesuaian Pelaksanaan dengan Usulan Penelitian (berikan alasan bila tidak sesuai)');

        // Upload bukti luaran & Tombol Navigasi Lanjut
        $response->assertSee('Upload bukti luaran (bila sudah ada)');
        $response->assertSee('Simpan Laporan & Lanjut ke Konfirmasi', false);
    }

    public function test_dosen_can_save_sub_menu_2_and_redirects_to_sub_menu_3(): void
    {
        $proposal = $this->createProposal();

        $payload = [
            'capaian_penelitian' => '75_persen',
            'publikasi_ilmiah' => 'diterima',
            'pemakalah_ilmiah' => 'terlaksana',
            'hki' => 'terdaftar',
            'teknologi_tepat_guna' => 'draf',
            'produk_purwarupa' => 'draf',
            'buku_ajar' => 'belum_ada',
            'kegiatan_terlaksana' => 'Pengujian prototipe sensor PJU di ruas jalan pantura sudah 75% rampung.',
            'kesesuaian_waktu' => 'Sesuai dengan target jadwal triwulan ketiga.',
            'kesesuaian_metode' => 'Metode pengukuran lux dan konsumsi daya sesuai rancangan proposal.',
            'kesesuaian_personalia' => 'Seluruh anggota tim dosen dan teknisi berkontribusi aktif.',
            'kesesuaian_anggaran' => 'Pengeluaran bahan uji dan komponen baterai lithium sesuai pagu.',
            'kesesuaian_sarpras' => 'Laboratorium elektronika otomotif PKTJ mendukung penuh.',
            'kesesuaian_target' => 'Target luaran prototipe dan publikasi berjalan sesuai komitmen awal.',
        ];

        $response = $this->actingAs($this->dosen)->post(
            route('dosen.monev.update-laporan', $proposal),
            $payload
        );

        $response->assertRedirect(route('dosen.monev.create', [
            'proposal' => $proposal,
            'sub' => 3,
        ]));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('proposal_monevs', [
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '75_persen',
            'publikasi_ilmiah' => 'diterima',
            'pemakalah_ilmiah' => 'terlaksana',
            'hki' => 'terdaftar',
            'status_monev' => 'draft',
        ]);
    }

    public function test_dosen_can_upload_bukti_luaran_in_sub_menu_2(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal();

        $file = UploadedFile::fake()->create('bukti_luaran_monev.pdf', 2048, 'application/pdf');

        $payload = [
            'capaian_penelitian' => '50_persen',
            'publikasi_ilmiah' => 'proses',
            'pemakalah_ilmiah' => 'belum_ada',
            'hki' => 'belum_ada',
            'teknologi_tepat_guna' => 'draf',
            'produk_purwarupa' => 'belum_ada',
            'buku_ajar' => 'belum_ada',
            'kegiatan_terlaksana' => 'Riset telah merampungkan pengumpulan data lapangan.',
            'kesesuaian_waktu' => 'Sesuai jadwal penelitian.',
            'kesesuaian_metode' => 'Metode survey lalu lintas dan pencahayaan terlaksana.',
            'kesesuaian_personalia' => 'Personalia lengkap dan sesuai SK.',
            'kesesuaian_anggaran' => 'Biaya riil sesuai rencana kebutuhan belanja operasional.',
            'kesesuaian_sarpras' => 'Fasilitas kampus memadai.',
            'kesesuaian_target' => 'Target capaian berjalan 50%.',
            'file_bukti_luaran' => $file,
        ];

        $response = $this->actingAs($this->dosen)->post(
            route('dosen.monev.update-laporan', $proposal),
            $payload
        );

        $response->assertRedirect(route('dosen.monev.create', [
            'proposal' => $proposal,
            'sub' => 3,
        ]));

        $monev = ProposalMonev::where('proposal_id', $proposal->id)->first();
        $this->assertNotNull($monev);
        $this->assertNotNull($monev->file_bukti_luaran);
        Storage::disk('public')->assertExists($monev->file_bukti_luaran);
    }

    public function test_sub_menu_2_validates_required_pg_and_essai_fields(): void
    {
        $proposal = $this->createProposal();

        $response = $this->actingAs($this->dosen)->post(
            route('dosen.monev.update-laporan', $proposal),
            []
        );

        $response->assertSessionHasErrors([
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
        ]);
    }

    public function test_sub_menu_2_validates_file_extension_and_max_size(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal();

        // File ekstensi terlarang (misal .txt)
        $invalidFile = UploadedFile::fake()->create('dokumen.txt', 500, 'text/plain');

        $payload = [
            'capaian_penelitian' => '50_persen',
            'publikasi_ilmiah' => 'proses',
            'pemakalah_ilmiah' => 'belum_ada',
            'hki' => 'belum_ada',
            'teknologi_tepat_guna' => 'draf',
            'produk_purwarupa' => 'belum_ada',
            'buku_ajar' => 'belum_ada',
            'kegiatan_terlaksana' => 'Pengujian lapangan sudah selesai.',
            'kesesuaian_waktu' => 'Sesuai jadwal.',
            'kesesuaian_metode' => 'Metode sesuai usulan.',
            'kesesuaian_personalia' => 'Sesuai tim usulan.',
            'kesesuaian_anggaran' => 'Sesuai anggaran.',
            'kesesuaian_sarpras' => 'Sesuai sarpras.',
            'kesesuaian_target' => 'Sesuai target.',
            'file_bukti_luaran' => $invalidFile,
        ];

        $response = $this->actingAs($this->dosen)->post(
            route('dosen.monev.update-laporan', $proposal),
            $payload
        );

        $response->assertSessionHasErrors(['file_bukti_luaran']);

        // File melebihi 20MB (21000 KB)
        $largeFile = UploadedFile::fake()->create('dokumen_besar.pdf', 21500, 'application/pdf');
        $payload['file_bukti_luaran'] = $largeFile;

        $response2 = $this->actingAs($this->dosen)->post(
            route('dosen.monev.update-laporan', $proposal),
            $payload
        );

        $response2->assertSessionHasErrors(['file_bukti_luaran']);
    }

    public function test_dosen_cannot_update_monev_laporan_of_another_lecturer(): void
    {
        $proposal = $this->createProposal();

        $payload = [
            'capaian_penelitian' => '50_persen',
            'publikasi_ilmiah' => 'proses',
            'pemakalah_ilmiah' => 'belum_ada',
            'hki' => 'belum_ada',
            'teknologi_tepat_guna' => 'draf',
            'produk_purwarupa' => 'belum_ada',
            'buku_ajar' => 'belum_ada',
            'kegiatan_terlaksana' => 'Riset selesai.',
            'kesesuaian_waktu' => 'Sesuai.',
            'kesesuaian_metode' => 'Sesuai.',
            'kesesuaian_personalia' => 'Sesuai.',
            'kesesuaian_anggaran' => 'Sesuai.',
            'kesesuaian_sarpras' => 'Sesuai.',
            'kesesuaian_target' => 'Sesuai.',
        ];

        $response = $this->actingAs($this->dosenLain)->post(
            route('dosen.monev.update-laporan', $proposal),
            $payload
        );

        $response->assertStatus(403);
    }

    public function test_cannot_update_monev_laporan_if_proposal_status_not_allowed(): void
    {
        $proposal = $this->createProposal(['status' => 'draft']);

        $payload = [
            'capaian_penelitian' => '50_persen',
            'publikasi_ilmiah' => 'proses',
            'pemakalah_ilmiah' => 'belum_ada',
            'hki' => 'belum_ada',
            'teknologi_tepat_guna' => 'draf',
            'produk_purwarupa' => 'belum_ada',
            'buku_ajar' => 'belum_ada',
            'kegiatan_terlaksana' => 'Riset selesai.',
            'kesesuaian_waktu' => 'Sesuai.',
            'kesesuaian_metode' => 'Sesuai.',
            'kesesuaian_personalia' => 'Sesuai.',
            'kesesuaian_anggaran' => 'Sesuai.',
            'kesesuaian_sarpras' => 'Sesuai.',
            'kesesuaian_target' => 'Sesuai.',
        ];

        $response = $this->actingAs($this->dosen)->post(
            route('dosen.monev.update-laporan', $proposal),
            $payload
        );

        $response->assertRedirect(route('dosen.proposals.show', $proposal));
        $response->assertSessionHas('error');
    }

    public function test_sub_menu_2_preserves_and_displays_previously_saved_answers(): void
    {
        $proposal = $this->createProposal();

        ProposalMonev::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '75_persen',
            'publikasi_ilmiah' => 'diterima',
            'pemakalah_ilmiah' => 'terlaksana',
            'hki' => 'terdaftar',
            'teknologi_tepat_guna' => 'draf',
            'produk_purwarupa' => 'draf',
            'buku_ajar' => 'belum_ada',
            'kegiatan_terlaksana' => 'Teks uraian kegiatan yang telah tersimpan sebelumnya.',
            'kesesuaian_waktu' => 'Teks kesesuaian waktu tersimpan.',
            'kesesuaian_metode' => 'Teks kesesuaian metode tersimpan.',
            'kesesuaian_personalia' => 'Teks kesesuaian personalia tersimpan.',
            'kesesuaian_anggaran' => 'Teks kesesuaian anggaran tersimpan.',
            'kesesuaian_sarpras' => 'Teks kesesuaian sarpras tersimpan.',
            'kesesuaian_target' => 'Teks kesesuaian target tersimpan.',
            'status_monev' => 'draft',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.monev.create', [
            'proposal' => $proposal,
            'sub' => 2,
        ]));

        $response->assertOk();
        $response->assertSee('Teks uraian kegiatan yang telah tersimpan sebelumnya.');
        $response->assertSee('Teks kesesuaian waktu tersimpan.');
        $response->assertSee('Teks kesesuaian metode tersimpan.');
    }
}
