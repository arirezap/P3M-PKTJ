<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenActivityWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodi;

    private User $dosen;

    private User $otherDosen;

    private User $reviewer;

    private User $rejectedReviewer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4-RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Andi Peneliti',
            'email' => 'andi.peneliti@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->otherDosen = User::create([
            'name' => 'Dr. Bima Peneliti Lain',
            'email' => 'bima.peneliti@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Prof. Citra Penilai',
            'email' => 'citra.penilai@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'roles' => ['reviewer'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->rejectedReviewer = User::create([
            'name' => 'Dr. Dedi Penilai Menolak',
            'email' => 'dedi.menolak@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'roles' => ['reviewer'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createProposal(array $overrides = []): Proposal
    {
        static $seq = 1;
        $seq++;

        return Proposal::create(array_merge([
            'kode_usulan' => 'WS-2026-'.str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
            'jenis' => 'penelitian',
            'judul' => 'Kajian Keselamatan Simpang Berbasis Sensor '.$seq,
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 20000000,
            'status' => 'diajukan',
        ], $overrides));
    }

    private function createMonev(Proposal $proposal, array $overrides = []): ProposalMonev
    {
        return ProposalMonev::create(array_merge([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '50%',
            'publikasi_ilmiah' => 'submitted',
            'pemakalah_ilmiah' => 'mengirim_abstrak',
            'hki' => 'penyiapan_dokumen',
            'teknologi_tepat_guna' => 'desain_alat',
            'produk_purwarupa' => 'prototipe_awal',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Pengumpulan data lapangan tahap pertama.',
            'kesesuaian_waktu' => 'Sesuai jadwal.',
            'kesesuaian_metode' => 'Sesuai metode.',
            'kesesuaian_personalia' => 'Seluruh tim aktif.',
            'kesesuaian_anggaran' => 'Penyerapan 50%.',
            'kesesuaian_sarpras' => 'Lab memadai.',
            'kesesuaian_target' => 'Target tercapai.',
            'status_monev' => 'terkirim',
            'tanggal_monev' => now(),
        ], $overrides));
    }

    public function test_workspace_renders_three_tabs_and_locks_post_proposal_phases_when_not_accepted(): void
    {
        $proposal = $this->createProposal(['status' => 'diajukan']);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));

        $response->assertOk();
        $response->assertSee('1. Proposal');
        $response->assertSee('2. Monev');
        $response->assertSee('3. Laporan Kegiatan');
        $response->assertSee('Fase 2. Monev Belum Terbuka');
        $response->assertSee('Fase 3. Laporan Kegiatan Belum Terbuka');
        $response->assertSee('4. Keputusan');
        $response->assertSee("activeTab: 'proposal'", false);
    }

    public function test_workspace_auto_selects_active_phase_and_respects_tab_query(): void
    {
        $accepted = $this->createProposal(['status' => 'diterima']);
        $this->actingAs($this->dosen)
            ->get(route('dosen.proposals.show', $accepted))
            ->assertOk()
            ->assertSee("activeTab: 'monev'", false);

        $this->actingAs($this->dosen)
            ->get(route('dosen.proposals.show', ['proposal' => $accepted, 'tab' => 'proposal']))
            ->assertOk()
            ->assertSee("activeTab: 'proposal'", false);

        ProposalFinalReport::create([
            'proposal_id' => $accepted->id,
            'user_id' => $this->dosen->id,
            'file_laporan_akhir' => 'final_reports/laporan.pdf',
            'total_realisasi_anggaran' => 20000000,
            'status_laporan' => 'terkirim',
            'tanggal_penyerahan' => now(),
        ]);

        $reportPage = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $accepted));
        $reportPage->assertOk();
        $reportPage->assertSee("activeTab: 'laporan'", false);
        $reportPage->assertSee('4. Selesai');
        $reportPage->assertDontSee('5. Selesai');
    }

    public function test_proposal_revision_panel_shows_countdown_note_file_hides_rejected_reviewer_and_uploads_inline(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal(['status' => 'revisi']);

        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_SELESAI,
            'rekomendasi' => 'revisi',
            'catatan_reviewer' => 'Perjelas metode pengujian lapangan dan komponen RAB.',
            'file_catatan_revisi' => 'catatan_revisi/koreksi-proposal.pdf',
            'batas_waktu_review' => Carbon::now()->addDays(5)->toDateString(),
        ]);

        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->rejectedReviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_DITOLAK,
            'alasan_penolakan' => 'Konflik kepentingan tim.',
            'ditolak_review_at' => now(),
        ]);

        $expectedDays = (int) ceil(Carbon::now()->diffInHours(Carbon::now()->addDays(5)->endOfDay(), false) / 24);
        $page = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));
        $page->assertOk();
        $page->assertSee($expectedDays.' Hari');
        $page->assertSee('Perjelas metode pengujian lapangan dan komponen RAB.');
        $page->assertSee('Unduh Berkas Catatan Revisi Penilai');
        $page->assertSee('Prof. Citra Penilai');
        $page->assertDontSee('Dr. Dedi Penilai Menolak');

        $revisionFile = UploadedFile::fake()->create('revisi_inline.pdf', 512, 'application/pdf');
        $uploadRes = $this->actingAs($this->dosen)->post(route('dosen.proposals.upload-revision', $proposal), [
            'file_revisi' => $revisionFile,
            'catatan_pengusul' => 'Metodologi dan RAB telah diperbaiki sesuai arahan.',
            'redirect_to' => 'workspace',
        ]);

        $uploadRes->assertRedirect(route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'proposal']));
        $proposal->refresh();
        $this->assertSame('sedang_direview', $proposal->status);
        $this->assertStringContainsString('Metodologi dan RAB telah diperbaiki sesuai arahan.', (string) $proposal->catatan_admin);
        Storage::disk('public')->assertExists($proposal->file_revisi);
    }

    public function test_monev_score_and_notes_stay_locked_until_completed(): void
    {
        $proposal = $this->createProposal(['status' => 'pelaksanaan']);
        $monev = $this->createMonev($proposal, [
            'status_monev' => 'proses_penilaian',
            'total_skor_monev' => 6.45,
            'catatan_reviewer' => 'Catatan rahasia sebelum penilaian selesai.',
        ]);

        $lockedRes = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'monev']));
        $lockedRes->assertOk();
        $lockedRes->assertSee('Laporan Monev Sedang Dalam Proses Penilaian');
        $lockedRes->assertDontSee('6.45');
        $lockedRes->assertDontSee('Catatan rahasia sebelum penilaian selesai.');

        $monev->update(['status_monev' => 'selesai']);

        $openRes = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'monev']));
        $openRes->assertOk();
        $openRes->assertSee('6.45');
        $openRes->assertSee('Catatan rahasia sebelum penilaian selesai.');
    }

    public function test_final_report_revision_panel_and_inline_upload_work_from_workspace(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal(['status' => 'laporan_akhir']);
        $report = ProposalFinalReport::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'file_laporan_akhir' => 'final_reports/awal.pdf',
            'total_realisasi_anggaran' => 20000000,
            'status_laporan' => 'revisi',
            'catatan_reviewer' => 'Lengkapi lampiran bukti transaksi SPJ.',
            'file_catatan_revisi' => 'catatan_revisi/catatan-laporan.pdf',
            'tanggal_penyerahan' => now(),
        ]);

        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_FINAL_REPORT,
            'status_review' => ProposalReview::STATUS_SELESAI,
            'rekomendasi' => 'revisi',
            'batas_waktu_review' => Carbon::now()->addDays(4)->toDateString(),
        ]);

        $expectedReportDays = (int) ceil(Carbon::now()->diffInHours(Carbon::now()->addDays(4)->endOfDay(), false) / 24);
        $page = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'laporan']));
        $page->assertOk();
        $page->assertSee($expectedReportDays.' Hari');
        $page->assertSee('Lengkapi lampiran bukti transaksi SPJ.');
        $page->assertSee('Unduh Berkas Catatan Revisi Penilai');

        $file = UploadedFile::fake()->create('revisi_laporan.pdf', 800, 'application/pdf');
        $uploadRes = $this->actingAs($this->dosen)->post(route('dosen.proposals.final-report.revision', $proposal), [
            'file_revisi_laporan' => $file,
            'redirect_to' => 'workspace',
        ]);

        $uploadRes->assertRedirect(route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'laporan']));
        $report->refresh();
        $this->assertSame('proses_review', $report->status_laporan);
        Storage::disk('public')->assertExists($report->file_revisi_laporan);
    }

    public function test_other_researcher_cannot_access_workspace(): void
    {
        $proposal = $this->createProposal();

        $this->actingAs($this->otherDosen)
            ->get(route('dosen.proposals.show', $proposal))
            ->assertForbidden();
    }
}
