<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenLaporanKegiatanIdentitasTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;

    private User $dosenLain;

    private User $admin;

    private User $reviewer;

    private Prodi $prodi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4 TRO',
            'nama_prodi' => 'Teknologi Rekayasa Otomotif',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Aris Peneliti',
            'email' => 'aris.laporan@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->dosenLain = User::create([
            'name' => 'Dosen Peneliti Lain',
            'email' => 'lain.laporan@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Admin P3M',
            'email' => 'admin.laporan@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'roles' => ['admin'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Reviewer PKTJ',
            'email' => 'reviewer.laporan@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'roles' => ['reviewer'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createProposal(array $attributes = []): Proposal
    {
        static $counter = 500;
        $counter++;

        return Proposal::create(array_merge([
            'kode_usulan' => 'USL-2026-LAP-'.str_pad((string) $counter, 3, '0', STR_PAD_LEFT),
            'jenis' => 'penelitian',
            'judul' => 'Pengembangan Sistem Deteksi Rem Otomatis '.$counter,
            'abstrak' => 'Abstrak awal penelitian sistem deteksi rem cerdas berbasis sensor jarak.',
            'kata_kunci' => 'Rem Otomatis, Sensor Jarak, Keselamatan',
            'bidang_fokus' => 'Teknologi Rekayasa Otomotif',
            'topik_kegiatan' => 'Sistem Keselamatan Aktif Kendaraan',
            'tahun_anggaran' => 2026,
            'lokasi_kegiatan' => 'Laboratorium Otomotif Kampus 2 PKTJ',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'skema' => 'Penelitian Terapan Vokasi',
            'total_anggaran' => 25000000,
            'status' => 'pelaksanaan',
        ], $attributes));
    }

    public function test_guest_cannot_access_laporan_kegiatan_pages(): void
    {
        $proposal = $this->createProposal();

        $this->get(route('dosen.final-reports.index'))->assertRedirect(route('login'));
        $this->get(route('dosen.final-reports.create', $proposal))->assertRedirect(route('login'));
        $this->post(route('dosen.final-reports.update-identitas', $proposal))->assertRedirect(route('login'));
    }

    public function test_dosen_can_view_laporan_kegiatan_index_with_eligible_proposals_and_sidebar_badge(): void
    {
        $this->createProposal([
            'judul' => 'Riset Rem Cerdas Terkendali',
            'status' => 'pelaksanaan',
        ]);
        $this->createProposal([
            'judul' => 'Usulan Draf Belum Disetujui',
            'status' => 'draft',
        ]);

        $redirectRes = $this->actingAs($this->dosen)->get(route('dosen.final-reports.index'));
        $redirectRes->assertRedirect(route('dosen.activities.index', ['fase' => 'laporan']));

        $response = $this->actingAs($this->dosen)
            ->followingRedirects()
            ->get(route('dosen.final-reports.index'));

        $response->assertOk();
        $response->assertSee('Usulan &amp; Kegiatan Saya', false);
        $response->assertSee('Riset Rem Cerdas Terkendali');
        $response->assertDontSee('Usulan Draf Belum Disetujui');
        $response->assertSee('Susun Laporan');
    }

    public function test_dosen_can_view_sub_menu_1_identitas_laporan_with_prefilled_data(): void
    {
        $proposal = $this->createProposal([
            'jenis' => 'penelitian',
            'judul' => 'Analisis Kebisingan Knalpot Angkutan Umum',
            'abstrak' => 'Abstrak pengukuran intensitas desibel kendaraan angkutan kota.',
            'kata_kunci' => 'Kebisingan, Knalpot, Emisi Suara',
            'bidang_fokus' => 'Teknologi Rekayasa Otomotif',
            'topik_kegiatan' => 'Pengujian Ambang Batas Laik Jalan',
            'tahun_anggaran' => 2026,
            'lokasi_kegiatan' => 'Balai Pengujian PKTJ Tegal',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.final-reports.create', $proposal));

        $response->assertOk();
        $response->assertSee('1. Verifikasi Identitas, Abstrak & Anggota Tim');
        $response->assertSee('2. Berkas Laporan Akhir & Bukti Luaran Terealisasi');
        $response->assertSee('3. Realisasi Anggaran 100% (Perbandingan RAB Awal)');
        $response->assertSee('4. Ringkasan & Kirim Laporan Kegiatan');
        $response->assertSee('Penelitian');
        $response->assertSee('Analisis Kebisingan Knalpot Angkutan Umum');
        $response->assertSee('Abstrak pengukuran intensitas desibel kendaraan angkutan kota.');
        $response->assertSee('Kebisingan, Knalpot, Emisi Suara');
        $response->assertSee('Teknologi Rekayasa Otomotif');
        $response->assertSee('Pengujian Ambang Batas Laik Jalan');
        $response->assertSee('2026');
        $response->assertSee('Balai Pengujian PKTJ Tegal');
    }

    public function test_dosen_cannot_access_or_update_other_dosen_identitas_laporan(): void
    {
        $proposal = $this->createProposal();

        $this->actingAs($this->dosenLain)
            ->get(route('dosen.final-reports.create', $proposal))
            ->assertForbidden();

        $this->actingAs($this->dosenLain)
            ->post(route('dosen.final-reports.update-identitas', $proposal), [
                'jenis' => 'penelitian',
                'judul' => 'Ubah Judul Tidak Sah',
                'abstrak' => 'Ubah abstrak',
                'kata_kunci' => 'uji',
                'bidang_fokus' => 'Otomotif',
                'topik_kegiatan' => 'Topik',
                'tahun_anggaran' => 2026,
                'lokasi_kegiatan' => 'Tegal',
            ])
            ->assertForbidden();
    }

    public function test_dosen_can_save_sub_menu_1_identitas_laporan_draft_and_sync_to_proposal(): void
    {
        $proposal = $this->createProposal(['status' => 'diterima']);

        $payload = [
            'jenis' => 'pengabdian',
            'judul' => 'Pelatihan Inspeksi Keselamatan Bus Pariwisata Terpadu',
            'abstrak' => 'Kegiatan pengabdian kepada masyarakat berupa pelatihan pemeriksaan teknis sistem pengereman bagi awak bus.',
            'kata_kunci' => 'Pelatihan, Inspeksi Rem, Bus Pariwisata',
            'bidang_fokus' => 'Keselamatan Transportasi Darat',
            'topik_kegiatan' => 'Peningkatan Kompetensi Laik Jalan',
            'tahun_anggaran' => 2026,
            'lokasi_kegiatan' => 'Terminal Tipe A Tegal',
        ];

        $response = $this->actingAs($this->dosen)
            ->post(route('dosen.final-reports.update-identitas', $proposal), $payload);

        $response->assertRedirect(route('dosen.final-reports.create', ['proposal' => $proposal, 'sub' => 2]));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('proposal_final_reports', [
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'identitas_jenis' => 'pengabdian',
            'identitas_judul' => $payload['judul'],
            'identitas_abstrak' => $payload['abstrak'],
            'identitas_kata_kunci' => $payload['kata_kunci'],
            'identitas_bidang_fokus' => $payload['bidang_fokus'],
            'identitas_topik_kegiatan' => $payload['topik_kegiatan'],
            'identitas_tahun' => 2026,
            'identitas_lokasi_penelitian' => $payload['lokasi_kegiatan'],
            'status_laporan' => 'draft',
            'file_laporan_akhir' => null,
        ]);

        $proposal->refresh();
        $this->assertSame('pengabdian', $proposal->jenis);
        $this->assertSame($payload['judul'], $proposal->judul);
        $this->assertSame($payload['abstrak'], $proposal->abstrak);
        $this->assertSame($payload['lokasi_kegiatan'], $proposal->lokasi_kegiatan);

        $showResponse = $this->actingAs($this->dosen)->get(route('dosen.final-reports.show', $proposal));
        $showResponse->assertOk();
        $showResponse->assertSee('Draf Identitas Laporan Tersimpan');
        $showResponse->assertSee($payload['abstrak']);
        $showResponse->assertSee($payload['lokasi_kegiatan']);
    }

    public function test_update_identitas_validates_all_eight_required_fields(): void
    {
        $proposal = $this->createProposal();

        $response = $this->actingAs($this->dosen)
            ->from(route('dosen.final-reports.create', $proposal))
            ->post(route('dosen.final-reports.update-identitas', $proposal), [
                'jenis' => '',
                'judul' => '',
                'abstrak' => '',
                'kata_kunci' => '',
                'bidang_fokus' => '',
                'topik_kegiatan' => '',
                'tahun_anggaran' => '26',
                'lokasi_kegiatan' => '',
            ]);

        $response->assertRedirect(route('dosen.final-reports.create', $proposal));
        $response->assertSessionHasErrors([
            'jenis',
            'judul',
            'abstrak',
            'kata_kunci',
            'bidang_fokus',
            'topik_kegiatan',
            'tahun_anggaran',
            'lokasi_kegiatan',
        ]);
    }

    public function test_admin_cms_and_reviewer_display_identitas_laporan_and_filter_excludes_draft(): void
    {
        $proposalDraft = $this->createProposal([
            'jenis' => 'penelitian',
            'judul' => 'Riset Masih Draf Identitas',
            'status' => 'pelaksanaan',
        ]);

        ProposalFinalReport::create([
            'proposal_id' => $proposalDraft->id,
            'user_id' => $this->dosen->id,
            'identitas_jenis' => 'penelitian',
            'identitas_judul' => 'Riset Masih Draf Identitas',
            'identitas_abstrak' => 'Abstrak draf.',
            'identitas_kata_kunci' => 'Draf',
            'identitas_bidang_fokus' => 'Transportasi',
            'identitas_topik_kegiatan' => 'Simulasi',
            'identitas_tahun' => 2026,
            'identitas_lokasi_penelitian' => 'Kampus 1',
            'status_laporan' => 'draft',
        ]);

        // Filter Admin "Sudah Laporan Kegiatan" tidak boleh menghitung draf
        $filterRes = $this->actingAs($this->admin)
            ->get(route('admin.penelitian.index', ['berkas' => 'laporan']));
        $filterRes->assertOk();
        $filterRes->assertDontSee('Riset Masih Draf Identitas');

        // Proposal Penelitian dengan Laporan Terkirim & Ter-review
        $proposalSubmitted = $this->createProposal([
            'jenis' => 'penelitian',
            'judul' => 'Evaluasi Kinerja Marka Jalan Kota',
            'status' => 'laporan_akhir',
        ]);

        ProposalFinalReport::create([
            'proposal_id' => $proposalSubmitted->id,
            'user_id' => $this->dosen->id,
            'identitas_jenis' => 'penelitian',
            'identitas_judul' => 'Evaluasi Kinerja Marka Jalan Kota',
            'identitas_abstrak' => 'Abstrak lengkap uji reflektansi marka termoplastik.',
            'identitas_kata_kunci' => 'Marka Jalan, Reflektansi, Malam Hari',
            'identitas_bidang_fokus' => 'Infrastruktur Jalan',
            'identitas_topik_kegiatan' => 'Standar Perlengkapan Jalan',
            'identitas_tahun' => 2026,
            'identitas_lokasi_penelitian' => 'Koridor Pantura Kota Tegal',
            'file_laporan_akhir' => 'final_reports/marka.pdf',
            'total_realisasi_anggaran' => 25000000,
            'status_laporan' => 'terkirim',
            'tanggal_penyerahan' => now(),
        ]);

        $review = ProposalReview::create([
            'proposal_id' => $proposalSubmitted->id,
            'reviewer_id' => $this->reviewer->id,
            'status_persetujuan' => 'disetujui',
            'batas_waktu_review' => now()->addDays(7),
        ]);

        $dosenDraftShow = $this->actingAs($this->dosen)
            ->get(route('dosen.proposals.show', $proposalDraft));
        $dosenDraftShow->assertOk();
        $dosenDraftShow->assertSee('Draf Identitas Tersimpan');
        $dosenDraftShow->assertSee('Lanjutkan Laporan Akhir');

        $adminRes = $this->actingAs($this->admin)
            ->get(route('admin.penelitian.index', ['berkas' => 'laporan']));
        $adminRes->assertOk();
        $adminRes->assertSee('Evaluasi Kinerja Marka Jalan Kota');
        $adminRes->assertSee('Koridor Pantura Kota Tegal');
        $adminRes->assertSee('Abstrak lengkap uji reflektansi marka termoplastik.');

        $printRes = $this->actingAs($this->admin)
            ->get(route('admin.penelitian.print', $proposalSubmitted));
        $printRes->assertOk();
        $printRes->assertSee('Koridor Pantura Kota Tegal');
        $printRes->assertSee('Standar Perlengkapan Jalan');

        $reviewerRes = $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.final-report.show', $review));
        $reviewerRes->assertOk();
        $reviewerRes->assertSee('1. Identitas Laporan Kegiatan');
        $reviewerRes->assertSee('Abstrak lengkap uji reflektansi marka termoplastik.');
        $reviewerRes->assertSee('Koridor Pantura Kota Tegal');
        $reviewerRes->assertSee('Standar Perlengkapan Jalan');

        // Proposal Pengabdian dengan Laporan Kegiatan Terkirim pada CMS Admin
        $proposalPkmSubmitted = $this->createProposal([
            'jenis' => 'pengabdian',
            'judul' => 'Edukasi Keselamatan Lalu Lintas Sekolah',
            'status' => 'laporan_akhir',
        ]);

        ProposalFinalReport::create([
            'proposal_id' => $proposalPkmSubmitted->id,
            'user_id' => $this->dosen->id,
            'identitas_jenis' => 'pengabdian',
            'identitas_judul' => 'Edukasi Keselamatan Lalu Lintas Sekolah',
            'identitas_abstrak' => 'Abstrak pendampingan keselamatan jalan untuk siswa SMP di Kabupaten Tegal.',
            'identitas_kata_kunci' => 'Keselamatan Jalan, Sekolah, Pengabdian',
            'identitas_bidang_fokus' => 'Edukasi Keselamatan Transportasi',
            'identitas_topik_kegiatan' => 'Zona Selamat Sekolah',
            'identitas_tahun' => 2026,
            'identitas_lokasi_penelitian' => 'Kecamatan Slawi, Kab. Tegal',
            'file_laporan_akhir' => 'final_reports/pkm_zoss.pdf',
            'total_realisasi_anggaran' => 15000000,
            'status_laporan' => 'terkirim',
            'tanggal_penyerahan' => now(),
        ]);

        $adminPkmRes = $this->actingAs($this->admin)
            ->get(route('admin.pengabdian.index', ['berkas' => 'laporan']));
        $adminPkmRes->assertOk();
        $adminPkmRes->assertSee('Edukasi Keselamatan Lalu Lintas Sekolah');
        $adminPkmRes->assertSee('Kecamatan Slawi, Kab. Tegal');
        $adminPkmRes->assertSee('Abstrak pendampingan keselamatan jalan untuk siswa SMP di Kabupaten Tegal.');
        $adminPkmRes->assertSee('Zona Selamat Sekolah');
    }
}
