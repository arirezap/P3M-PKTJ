<?php

namespace Tests\Feature;

use App\Models\CommunityServiceOutput;
use App\Models\Output;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleSupportPagesAndBankProfileTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodiRstj;

    protected Prodi $prodiTro;

    protected User $admin;

    protected User $dosen;

    protected User $otherDosen;

    protected User $reviewer;

    protected User $otherReviewer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodiRstj = Prodi::create([
            'kode_prodi' => 'RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
            'status_aktif' => true,
        ]);

        $this->prodiTro = Prodi::create([
            'kode_prodi' => 'TRO',
            'nama_prodi' => 'Teknologi Rekayasa Otomotif',
            'jenjang' => 'D4',
            'status_aktif' => true,
        ]);

        $this->admin = User::factory()->create(['role' => 'admin', 'roles' => ['admin'], 'status_aktif' => true]);
        $this->dosen = User::factory()->create(['role' => 'dosen', 'roles' => ['dosen'], 'prodi_id' => $this->prodiRstj->id, 'status_aktif' => true]);
        $this->otherDosen = User::factory()->create(['role' => 'dosen', 'roles' => ['dosen'], 'prodi_id' => $this->prodiTro->id, 'status_aktif' => true]);
        $this->reviewer = User::factory()->create(['role' => 'reviewer', 'roles' => ['reviewer'], 'prodi_id' => $this->prodiRstj->id, 'status_aktif' => true]);
        $this->otherReviewer = User::factory()->create(['role' => 'reviewer', 'roles' => ['reviewer'], 'prodi_id' => $this->prodiTro->id, 'status_aktif' => true]);
    }

    public function test_dosen_can_save_bank_account_in_profile_and_new_proposal_inherits_it(): void
    {
        $this->actingAs($this->dosen)->put(route('dosen.profile.update'), [
            'bank_nama' => 'Bank BRI',
            'bank_rekening' => '1234-5678-9012',
            'bank_pemilik' => 'Dr. Dosen PKTJ',
            'keahlian' => 'Keselamatan Transportasi',
        ])->assertRedirect(route('dosen.profile.edit'));

        $this->dosen->refresh();
        $this->assertEquals('Bank BRI', $this->dosen->bank_nama);
        $this->assertEquals('1234-5678-9012', $this->dosen->bank_rekening);

        // Formulir pengajuan menampilkan ringkasan rekening dari Profil
        $createRes = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));
        $createRes->assertOk()
            ->assertSee('Bank BRI')
            ->assertSee('1234-5678-9012')
            ->assertSee('Kelola Rekening di Profil');

        // Simpan draf proposal baru otomatis mewarisi rekening profil
        $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'action_type' => 'draft',
            'jenis' => 'penelitian',
            'judul' => 'Riset Pewarisan Rekening Profil',
            'prodi_id' => $this->prodiRstj->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
        ])->assertRedirect();

        $this->assertDatabaseHas('proposals', [
            'judul' => 'Riset Pewarisan Rekening Profil',
            'bank_nama' => 'Bank BRI',
            'bank_rekening' => '1234-5678-9012',
            'bank_pemilik' => 'Dr. Dosen PKTJ',
        ]);
    }

    public function test_dosen_dashboard_displays_contextual_quick_action_buttons(): void
    {
        Proposal::create([
            'kode_usulan' => 'PRP-QA-1',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Draf Cepat',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'total_anggaran' => 5000000,
            'status' => 'draft',
        ]);

        Proposal::create([
            'kode_usulan' => 'PRP-QA-2',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Revisi Cepat',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'total_anggaran' => 5000000,
            'status' => 'revisi',
        ]);

        $diterima = Proposal::create([
            'kode_usulan' => 'PRP-QA-3',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Isi Monev Cepat',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'total_anggaran' => 5000000,
            'status' => 'diterima',
        ]);

        $laporanReady = Proposal::create([
            'kode_usulan' => 'PRP-QA-4',
            'jenis' => 'pengabdian',
            'judul' => 'Usulan Isi Laporan Cepat',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan Masyarakat (PKM)',
            'total_anggaran' => 5000000,
            'status' => 'pelaksanaan',
        ]);
        ProposalMonev::create([
            'proposal_id' => $laporanReady->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '100%',
            'publikasi_ilmiah' => 'published',
            'pemakalah_ilmiah' => 'sudah_seminar',
            'hki' => 'terdaftar',
            'teknologi_tepat_guna' => 'diterapkan',
            'produk_purwarupa' => 'diuji',
            'buku_ajar' => 'terbit',
            'kegiatan_terlaksana' => 'Selesai',
            'kesesuaian_waktu' => 'Ya',
            'kesesuaian_metode' => 'Ya',
            'kesesuaian_personalia' => 'Ya',
            'kesesuaian_anggaran' => 'Ya',
            'kesesuaian_sarpras' => 'Ya',
            'kesesuaian_target' => 'Ya',
            'status_monev' => 'dinilai',
        ]);

        $res = $this->actingAs($this->dosen)->get(route('dosen.dashboard'));
        $res->assertOk()
            ->assertSee('Lanjutkan Draf')
            ->assertSee('Unggah Revisi')
            ->assertSee('Isi Monev')
            ->assertSee('Isi Laporan Akhir');
    }

    public function test_dosen_publications_page_combines_and_isolates_user_outputs(): void
    {
        Output::create([
            'user_id' => $this->dosen->id,
            'prodi_id' => $this->prodiRstj->id,
            'kategori' => 'publikasi',
            'judul' => 'Artikel Keselamatan Jalan Milik Dosen',
            'author_inventor' => $this->dosen->name,
            'tahun' => 2026,
        ]);

        CommunityServiceOutput::create([
            'user_id' => $this->dosen->id,
            'prodi_id' => $this->prodiRstj->id,
            'kategori' => 'hki',
            'judul' => 'Hak Cipta Modul Bengkel Milik Dosen',
            'pelaksana' => $this->dosen->name,
            'tahun' => 2026,
        ]);

        Output::create([
            'user_id' => $this->otherDosen->id,
            'prodi_id' => $this->prodiTro->id,
            'kategori' => 'publikasi',
            'judul' => 'Artikel Rahasia Dosen Lain',
            'author_inventor' => $this->otherDosen->name,
            'tahun' => 2026,
        ]);

        $res = $this->actingAs($this->dosen)->get(route('dosen.publications.index'));
        $res->assertOk()
            ->assertSee('Artikel Keselamatan Jalan Milik Dosen')
            ->assertSee('Hak Cipta Modul Bengkel Milik Dosen')
            ->assertDontSee('Artikel Rahasia Dosen Lain');

        $filtered = $this->actingAs($this->dosen)->get(route('dosen.publications.index', ['bidang' => 'pengabdian']));
        $filtered->assertOk()
            ->assertSee('Hak Cipta Modul Bengkel Milik Dosen')
            ->assertDontSee('Artikel Keselamatan Jalan Milik Dosen');
    }

    public function test_reviewer_history_page_shows_completed_and_rejected_reviews_only_for_self(): void
    {
        $p1 = Proposal::create([
            'kode_usulan' => 'PRP-HIS-1',
            'jenis' => 'penelitian',
            'judul' => 'Proposal Selesai Dinilai Penilai',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'total_anggaran' => 5000000,
            'status' => 'diterima',
        ]);

        $p2 = Proposal::create([
            'kode_usulan' => 'PRP-HIS-2',
            'jenis' => 'pengabdian',
            'judul' => 'Proposal Ditolak Penugasan Penilai',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan Masyarakat (PKM)',
            'total_anggaran' => 5000000,
            'status' => 'diajukan',
        ]);

        ProposalReview::create([
            'proposal_id' => $p1->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_SELESAI,
            'total_skor' => 6.40,
            'rekomendasi' => 'diterima',
            'tanggal_review' => now(),
        ]);

        ProposalReview::create([
            'proposal_id' => $p2->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_DITOLAK,
            'alasan_penolakan' => 'Sedang tugas dinas luar kota.',
            'ditolak_review_at' => now(),
        ]);

        ProposalReview::create([
            'proposal_id' => $p1->id,
            'reviewer_id' => $this->otherReviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_SELESAI,
            'total_skor' => 5.50,
            'rekomendasi' => 'revisi',
            'alasan_penolakan' => 'TIDAK_BOLEH_TAMPIL',
        ]);

        $res = $this->actingAs($this->reviewer)->get(route('reviewer.history.index'));
        $res->assertOk()
            ->assertSee('Proposal Selesai Dinilai Penilai')
            ->assertSee('Proposal Ditolak Penugasan Penilai')
            ->assertSee('Sedang tugas dinas luar kota.')
            ->assertDontSee('PRP-HIS-1'.'5.50');
    }

    public function test_admin_reports_page_and_csv_export_work_and_block_non_admin(): void
    {
        Proposal::create([
            'kode_usulan' => 'PRP-REP-1',
            'jenis' => 'penelitian',
            'judul' => 'Riset Laporan Terpadu RSTJ',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 12000000,
            'status' => 'diterima',
        ]);

        $this->actingAs($this->dosen)
            ->get(route('admin.reports.index'))
            ->assertRedirect('/dosen/dashboard');

        $res = $this->actingAs($this->admin)->get(route('admin.reports.index'));
        $res->assertOk()
            ->assertSee('Laporan &amp; Statistik Terpadu P3M', false)
            ->assertSee('D4 RSTJ - Rekayasa Sistem Transportasi Jalan')
            ->assertSee('DIPA PKTJ')
            ->assertSee('Rp 12.000.000');

        $csvRes = $this->actingAs($this->admin)->get(route('admin.reports.export-csv'));
        $csvRes->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('content-type'));
        $this->assertStringContainsString('PRP-REP-1', $csvRes->streamedContent());
    }
}
