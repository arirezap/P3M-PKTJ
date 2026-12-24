<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewerAssignmentListModalTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodi;

    private User $dosen;

    private User $reviewer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4 RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Andi Pengusul',
            'email' => 'andi.pengusul@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Prof. Budi Penilai',
            'email' => 'budi.penilai@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'roles' => ['reviewer'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createAssignedReview(string $jenis, string $stage, array $reviewOverrides = []): ProposalReview
    {
        static $seq = 1;
        $seq++;

        $proposal = Proposal::create([
            'kode_usulan' => ($jenis === 'pengabdian' ? 'PKM' : 'PR').'-2026-RSTJ-'.str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
            'jenis' => $jenis,
            'judul' => 'Usulan '.$jenis.' Tahap '.$stage.' '.$seq,
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => $jenis === 'pengabdian' ? 'PKM Terapan Berbasis Mitra' : 'Penelitian Terapan Vokasi',
            'total_anggaran' => 15000000,
            'status' => 'sedang_direview',
        ]);

        return ProposalReview::create(array_merge([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => $stage,
            'status_review' => ProposalReview::STATUS_MENUNGGU,
            'batas_waktu_review' => now()->addDays(2)->toDateString(),
        ], $reviewOverrides));
    }

    public function test_reviewer_sidebar_renders_two_menus_with_pending_confirmation_badge(): void
    {
        $this->createAssignedReview('penelitian', ProposalReview::STAGE_PROPOSAL);
        $this->createAssignedReview('pengabdian', ProposalReview::STAGE_MONEV);

        $response = $this->actingAs($this->reviewer)->get(route('reviewer.dashboard'));

        $response->assertOk();
        $response->assertSee('Beranda Penilai');
        $response->assertSee('Daftar Penugasan');
        $response->assertSee('>2<', false);
        $response->assertDontSee('Telaah Penelitian');
        $response->assertDontSee('Telaah Pengabdian');
    }

    public function test_unified_assignments_page_filters_by_bidang_tahap_status_and_hides_rejected_by_default(): void
    {
        $rProp = $this->createAssignedReview('penelitian', ProposalReview::STAGE_PROPOSAL);
        $rMonev = $this->createAssignedReview('pengabdian', ProposalReview::STAGE_MONEV, [
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);
        $rRejected = $this->createAssignedReview('penelitian', ProposalReview::STAGE_FINAL_REPORT, [
            'status_review' => ProposalReview::STATUS_DITOLAK,
            'alasan_penolakan' => 'Konflik kepentingan jadwal dinas.',
            'ditolak_review_at' => now(),
        ]);

        // Bawaan antrean aktif: tampilkan aktif, sembunyikan ditolak
        $defaultRes = $this->actingAs($this->reviewer)->get(route('reviewer.assignments.index'));
        $defaultRes->assertOk();
        $defaultRes->assertSee($rProp->proposal->kode_usulan);
        $defaultRes->assertSee($rMonev->proposal->kode_usulan);
        $defaultRes->assertDontSee($rRejected->proposal->kode_usulan);

        // Filter Tahap Monev
        $monevRes = $this->actingAs($this->reviewer)->get(route('reviewer.assignments.index', ['tahap' => 'monev']));
        $monevRes->assertOk();
        $monevRes->assertSee($rMonev->proposal->kode_usulan);
        $monevRes->assertDontSee($rProp->proposal->kode_usulan);

        // Filter Status Menunggu Konfirmasi
        $waitRes = $this->actingAs($this->reviewer)->get(route('reviewer.assignments.index', ['status' => 'menunggu']));
        $waitRes->assertOk();
        $waitRes->assertSee($rProp->proposal->kode_usulan);
        $waitRes->assertDontSee($rMonev->proposal->kode_usulan);

        // Filter Status Ditolak menampilkan riwayat penolakan
        $rejectedRes = $this->actingAs($this->reviewer)->get(route('reviewer.assignments.index', ['status' => 'ditolak']));
        $rejectedRes->assertOk();
        $rejectedRes->assertSee($rRejected->proposal->kode_usulan);
        $rejectedRes->assertSee('Konflik kepentingan jadwal dinas.');
    }

    public function test_agreeing_assignment_redirects_directly_to_matching_stage_assessment_sheet(): void
    {
        $rProp = $this->createAssignedReview('penelitian', ProposalReview::STAGE_PROPOSAL);
        $rMonev = $this->createAssignedReview('penelitian', ProposalReview::STAGE_MONEV);
        $rLaporan = $this->createAssignedReview('pengabdian', ProposalReview::STAGE_FINAL_REPORT);

        $this->actingAs($this->reviewer)
            ->post(route('reviewer.reviews.agree', $rProp), ['persetujuan_komitmen' => '1'])
            ->assertRedirect(route('reviewer.reviews.show', $rProp));

        $this->actingAs($this->reviewer)
            ->post(route('reviewer.reviews.agree', $rMonev), ['persetujuan_komitmen' => '1'])
            ->assertRedirect(route('reviewer.reviews.monev.show', $rMonev));

        $this->actingAs($this->reviewer)
            ->post(route('reviewer.reviews.agree', $rLaporan), ['persetujuan_komitmen' => '1'])
            ->assertRedirect(route('reviewer.reviews.final-report.show', $rLaporan));
    }

    public function test_rejecting_from_modal_requires_reason_and_returns_to_dashboard(): void
    {
        $rProp = $this->createAssignedReview('penelitian', ProposalReview::STAGE_PROPOSAL);

        $this->actingAs($this->reviewer)
            ->post(route('reviewer.reviews.reject', $rProp), ['alasan_penolakan' => 'pendek'])
            ->assertSessionHasErrors(['alasan_penolakan']);

        $this->actingAs($this->reviewer)
            ->post(route('reviewer.reviews.reject', $rProp), [
                'alasan_penolakan' => 'Saya memiliki keterlibatan langsung dalam tim riset terkait.',
            ])
            ->assertRedirect(route('reviewer.dashboard'));

        $rProp->refresh();
        $this->assertTrue($rProp->isRejected());
    }
}
