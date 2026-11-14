<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalReview;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenProposalRevisionTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;

    private User $dosenLain;

    private User $reviewer;

    private Prodi $prodi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4-RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Hendra Dosen',
            'email' => 'hendra@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->dosenLain = User::create([
            'name' => 'Dosen Peneliti Lain',
            'email' => 'dosenlain@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Prof. Reviewer PKTJ',
            'email' => 'reviewer@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'roles' => ['reviewer'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createProposal(array $attributes = []): Proposal
    {
        static $counter = 10;
        $counter++;

        return Proposal::create(array_merge([
            'kode_usulan' => 'USL-2026-REV-'.str_pad($counter, 3, '0', STR_PAD_LEFT),
            'jenis' => 'penelitian',
            'judul' => 'Kajian Penataan Geometrik Ruas Jalan '.$counter,
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi',
            'total_anggaran' => 35000000,
            'status' => 'revisi',
        ], $attributes));
    }

    public function test_guest_cannot_access_proposal_revision_pages(): void
    {
        $proposal = $this->createProposal();

        $this->get(route('dosen.proposals.revisi.index'))->assertRedirect(route('login'));
        $this->get(route('dosen.proposals.revisi.show', $proposal))->assertRedirect(route('login'));
        $this->post(route('dosen.proposals.revisi.store', $proposal))->assertRedirect(route('login'));
    }

    public function test_dosen_can_view_revisi_index_page_with_active_proposals(): void
    {
        $proposalRevisi = $this->createProposal([
            'judul' => 'Riset Perbaikan Geometrik Jalur Pantura',
            'status' => 'revisi',
        ]);

        ProposalReview::create([
            'proposal_id' => $proposalRevisi->id,
            'reviewer_id' => $this->reviewer->id,
            'status_review' => 'selesai',
            'rekomendasi' => 'revisi',
            'catatan_reviewer' => 'Perbaiki rancangan sampel dan instrumen uji lapangan.',
            'batas_waktu_review' => Carbon::now()->addDays(5)->toDateString(),
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.revisi.index'));

        $response->assertOk();
        $response->assertSee('Review Proposal: Revisi Proposal');
        $response->assertSee('Revisi Proposal Usulan');
        $response->assertSee('Perlu Revisi Segera');
        $response->assertSee('Riset Perbaikan Geometrik Jalur Pantura');
        $response->assertSee('Perbaiki rancangan sampel dan instrumen uji lapangan.');
        $response->assertSee('Sisa ');
        $response->assertSee('Hari');
        $response->assertSee('Unggah Revisi');
    }

    public function test_dosen_can_view_revisi_index_riwayat_tab(): void
    {
        $this->createProposal([
            'judul' => 'Riset Evaluasi Lampu Jalan Cerdas',
            'status' => 'sedang_direview',
            'file_revisi' => 'proposals_revisi/evaluasi-lampu-revisi.pdf',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.revisi.index', ['tab' => 'riwayat']));

        $response->assertOk();
        $response->assertSee('Riwayat Revisi Terkirim');
        $response->assertSee('Riset Evaluasi Lampu Jalan Cerdas');
        $response->assertSee('Naskah Revisi Terkirim');
    }

    public function test_dosen_can_view_show_revision_page_for_own_proposal_in_revisi_status(): void
    {
        $proposal = $this->createProposal([
            'judul' => 'Riset Integrasi Halte Bus Trans',
            'status' => 'revisi',
        ]);

        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'status_review' => 'selesai',
            'rekomendasi' => 'revisi',
            'catatan_reviewer' => 'Perbaiki anggaran honorarium narasumber.',
            'batas_waktu_review' => Carbon::now()->addDays(4)->toDateString(),
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.revisi.show', $proposal));

        $response->assertOk();
        $response->assertSee('Formulir Pengunggahan Naskah Revisi');
        $response->assertSee('Batas Waktu Pengunggahan Revisi');
        $response->assertSee('Perbaiki anggaran honorarium narasumber.');
        $response->assertSee('Simpan Berkas Revisi Proposal');
    }

    public function test_dosen_is_redirected_if_proposal_is_not_in_revisi_status(): void
    {
        $proposal = $this->createProposal([
            'status' => 'diajukan',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.revisi.show', $proposal));

        $response->assertRedirect(route('dosen.proposals.revisi.index'));
        $response->assertSessionHas('info');
    }

    public function test_dosen_cannot_access_revision_page_of_another_lecturer(): void
    {
        $proposalLain = $this->createProposal([
            'user_id' => $this->dosenLain->id,
            'status' => 'revisi',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.revisi.show', $proposalLain));

        $response->assertForbidden();
    }

    public function test_dosen_can_upload_pdf_revision_file_within_deadline(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal([
            'status' => 'revisi',
        ]);

        $file = UploadedFile::fake()->create('naskah_revisi_final.pdf', 2048, 'application/pdf');

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.revisi.store', $proposal), [
            'file_revisi' => $file,
            'catatan_pengusul' => 'Sudah diperbaiki pada bagian metode dan anggaran.',
        ]);

        $response->assertRedirect(route('dosen.proposals.revisi.index'));
        $response->assertSessionHas('success');

        $proposal->refresh();
        $this->assertEquals('sedang_direview', $proposal->status);
        $this->assertNotNull($proposal->file_revisi);
        Storage::disk('public')->assertExists($proposal->file_revisi);
        $this->assertStringContainsString('Sudah diperbaiki pada bagian metode dan anggaran.', (string) $proposal->catatan_admin);
    }

    public function test_dosen_cannot_upload_invalid_file_extension(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal([
            'status' => 'revisi',
        ]);

        $invalidFile = UploadedFile::fake()->create('naskah.docx', 1000, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.revisi.store', $proposal), [
            'file_revisi' => $invalidFile,
        ]);

        $response->assertSessionHasErrors(['file_revisi']);
        $this->assertEquals('revisi', $proposal->fresh()->status);
    }

    public function test_dosen_cannot_upload_file_exceeding_10mb(): void
    {
        Storage::fake('public');

        $proposal = $this->createProposal([
            'status' => 'revisi',
        ]);

        $largeFile = UploadedFile::fake()->create('naskah_besar.pdf', 11000, 'application/pdf');

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.revisi.store', $proposal), [
            'file_revisi' => $largeFile,
        ]);

        $response->assertSessionHasErrors(['file_revisi']);
        $this->assertEquals('revisi', $proposal->fresh()->status);
    }

    public function test_sidebar_shows_active_revision_badge(): void
    {
        $this->createProposal([
            'status' => 'revisi',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.dashboard'));

        $response->assertOk();
        $response->assertSee('2. Revisi Proposal');
    }
}
