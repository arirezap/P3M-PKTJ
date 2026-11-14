<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenProposalProgressTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;

    private User $dosenReviewer;

    private Prodi $prodi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4-RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
        ]);

        // Dosen murni (hanya pengusul)
        $this->dosen = User::create([
            'name' => 'Dosen Pengusul Murni',
            'email' => 'pengusul@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        // Dosen dengan peran ganda (pengusul + reviewer)
        $this->dosenReviewer = User::create([
            'name' => 'Dosen Dan Reviewer',
            'email' => 'reviewer.dosen@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti', 'reviewer'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createProposal(array $attributes = []): Proposal
    {
        static $counter = 1;
        $counter++;

        return Proposal::create(array_merge([
            'kode_usulan' => 'USL-2026-TEST-'.str_pad($counter, 3, '0', STR_PAD_LEFT),
            'jenis' => 'penelitian',
            'judul' => 'Riset Evaluasi Keselamatan Simpang '.$counter,
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'total_anggaran' => 30000000,
            'status' => 'diajukan',
        ], $attributes));
    }

    public function test_guest_cannot_access_proposal_progress_pages(): void
    {
        $proposal = $this->createProposal();

        $this->get(route('dosen.proposals.progress'))->assertRedirect(route('login'));
        $this->get(route('dosen.proposals.progress.show', $proposal))->assertRedirect(route('login'));
    }

    public function test_dosen_can_view_proposal_progress_index_page(): void
    {
        $this->createProposal([
            'judul' => 'Riset Evaluasi Keselamatan Simpang Jalan Tol',
            'status' => 'diajukan',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.progress'));

        $response->assertOk();
        $response->assertSee('Review Proposal: Progres Proposal');
        $response->assertSee('Progres Proposal Usulan');
        $response->assertSee('1. Terkirim');
        $response->assertSee('2. Proses Review');
        $response->assertSee('3. Revisi');
        $response->assertSee('4. Keputusan');
        $response->assertSee('5. Selesai');
        $response->assertSee('Riset Evaluasi Keselamatan Simpang Jalan Tol');
    }

    public function test_dosen_sees_dual_role_card_if_they_are_also_a_reviewer(): void
    {
        // Berikan 1 review penugasan kepada dosenReviewer
        $otherProposal = $this->createProposal();

        ProposalReview::create([
            'proposal_id' => $otherProposal->id,
            'reviewer_id' => $this->dosenReviewer->id,
            'status_review' => 'menunggu',
        ]);

        $response = $this->actingAs($this->dosenReviewer)->get(route('dosen.proposals.progress'));

        $response->assertOk();
        $response->assertSee('Akses Peran Ganda Aktif');
        $response->assertSee('Dosen Pengusul & Reviewer Penilai PKTJ', false);
        $response->assertSee('Beralih ke Portal Reviewer');
        $response->assertSee('1 Menunggu Telaah');
    }

    public function test_dosen_does_not_see_dual_role_card_if_they_are_not_a_reviewer(): void
    {
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.progress'));

        $response->assertOk();
        $response->assertDontSee('Akses Peran Ganda Aktif');
        $response->assertDontSee('Dosen Pengusul & Reviewer Penilai PKTJ');
    }

    public function test_dosen_can_filter_proposals_by_5_stages(): void
    {
        $this->createProposal([
            'judul' => 'Proposal Tahap Terkirim',
            'status' => 'diajukan',
        ]);

        $this->createProposal([
            'judul' => 'Proposal Tahap Review',
            'status' => 'sedang_direview',
        ]);

        $this->createProposal([
            'judul' => 'Proposal Tahap Revisi',
            'status' => 'revisi',
        ]);

        $this->createProposal([
            'judul' => 'Proposal Tahap Diterima',
            'status' => 'diterima',
        ]);

        $this->createProposal([
            'judul' => 'Proposal Tahap Selesai',
            'status' => 'pelaksanaan',
        ]);

        // Filter tab terkirim
        $resTerkirim = $this->actingAs($this->dosen)->get(route('dosen.proposals.progress', ['tab' => 'terkirim']));
        $resTerkirim->assertSee('Proposal Tahap Terkirim');
        $resTerkirim->assertDontSee('Proposal Tahap Review');

        // Filter tab proses_review
        $resReview = $this->actingAs($this->dosen)->get(route('dosen.proposals.progress', ['tab' => 'proses_review']));
        $resReview->assertSee('Proposal Tahap Review');
        $resReview->assertDontSee('Proposal Tahap Terkirim');

        // Filter tab revisi
        $resRevisi = $this->actingAs($this->dosen)->get(route('dosen.proposals.progress', ['tab' => 'revisi']));
        $resRevisi->assertSee('Proposal Tahap Revisi');
        $resRevisi->assertDontSee('Proposal Tahap Review');

        // Filter tab diterima_ditolak
        $resKeputusan = $this->actingAs($this->dosen)->get(route('dosen.proposals.progress', ['tab' => 'diterima_ditolak']));
        $resKeputusan->assertSee('Proposal Tahap Diterima');
        $resKeputusan->assertDontSee('Proposal Tahap Revisi');

        // Filter tab selesai
        $resSelesai = $this->actingAs($this->dosen)->get(route('dosen.proposals.progress', ['tab' => 'selesai']));
        $resSelesai->assertSee('Proposal Tahap Selesai');
        $resSelesai->assertDontSee('Proposal Tahap Diterima');
    }

    public function test_dosen_can_view_proposal_progress_show_page_with_5_stages(): void
    {
        $proposal = $this->createProposal([
            'kode_usulan' => 'USL-2026-TEST-777',
            'judul' => 'Pengembangan Sistem Sensor Cerdas PKTJ',
            'status' => 'sedang_direview',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.progress.show', $proposal));

        $response->assertOk();
        $response->assertSee('USL-2026-TEST-777');
        $response->assertSee('1. Terkirim');
        $response->assertSee('2. Proses Review');
        $response->assertSee('3. Revisi');
        $response->assertSee('4. Diterima / Ditolak', false);
        $response->assertSee('5. Selesai');
        $response->assertSee('Sedang Dinilai Reviewer');
    }

    public function test_dosen_cannot_view_other_dosens_proposal_progress(): void
    {
        $otherDosen = User::create([
            'name' => 'Dosen Lainnya',
            'email' => 'other@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $otherProposal = $this->createProposal([
            'user_id' => $otherDosen->id,
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.progress.show', $otherProposal));

        $response->assertForbidden();
    }

    public function test_dosen_can_upload_revision_when_proposal_status_is_revisi(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal([
            'status' => 'revisi',
            'catatan_admin' => 'Perbaiki tinjauan pustaka dan rincian biaya pengujian laboratorium.',
        ]);

        $file = UploadedFile::fake()->create('revisi_proposal_final.pdf', 1024, 'application/pdf');

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.progress.upload-revision', $proposal), [
            'file_revisi' => $file,
            'catatan_pengusul' => 'Tinjauan pustaka telah disesuaikan dan biaya lab diperjelas.',
        ]);

        $response->assertRedirect(route('dosen.proposals.progress.show', $proposal));
        $response->assertSessionHas('success');

        $proposal->refresh();
        $this->assertEquals('sedang_direview', $proposal->status);
        $this->assertNotNull($proposal->file_revisi);
        Storage::disk('public')->assertExists($proposal->file_revisi);
        $this->assertStringContainsString('Tinjauan pustaka telah disesuaikan', $proposal->catatan_admin);
    }

    public function test_dosen_cannot_upload_revision_if_status_is_not_revisi(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal([
            'status' => 'diajukan',
        ]);

        $file = UploadedFile::fake()->create('revisi.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.progress.upload-revision', $proposal), [
            'file_revisi' => $file,
        ]);

        $response->assertSessionHas('error', 'Usulan tidak dalam status revisi.');
        $proposal->refresh();
        $this->assertEquals('diajukan', $proposal->status);
    }

    public function test_upload_revision_validates_pdf_and_file_size(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal([
            'status' => 'revisi',
        ]);

        // File format bukan PDF
        $invalidFile = UploadedFile::fake()->create('revisi.docx', 500, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.progress.upload-revision', $proposal), [
            'file_revisi' => $invalidFile,
        ]);

        $response->assertSessionHasErrors('file_revisi');
    }
}
