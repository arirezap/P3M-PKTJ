<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewerRequestStageComplianceTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodi;

    private User $dosen;

    private User $reviewer;

    private Proposal $proposal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Dosen Pengusul, M.T.',
            'email' => 'dosen.req@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Prof. Penilai Permintaan, M.Sc.',
            'email' => 'reviewer.req@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-RSTJ-720',
            'jenis' => 'penelitian',
            'judul' => 'Pengembangan Sistem Deteksi Kantuk Pengemudi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'sumber_dana' => 'DIPA PKTJ',
            'tahun_anggaran' => 2026,
            'total_anggaran' => 15000000,
            'status' => 'sedang_direview',
        ]);
    }

    public function test_pending_assignment_displays_three_schedule_dates_and_locks_right_rubric_panel(): void
    {
        $review = ProposalReview::create([
            'proposal_id' => $this->proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_MENUNGGU,
            'batas_waktu_review' => now()->addDays(7)->toDateString(),
        ]);

        $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.show', $review))
            ->assertOk()
            ->assertSee('Tanggal Penugasan Admin')
            ->assertSee('Tanggal Respon Penilai')
            ->assertSee('Menunggu Respon')
            ->assertSee('Batas Waktu Penilaian')
            ->assertSee('Pratinjau PDF')
            ->assertSee('Lembar Penilaian Menunggu Persetujuan Kesediaan')
            ->assertDontSee('Kalkulasi Skor Terbobot');
    }

    public function test_server_blocks_score_submission_before_reviewer_agrees_across_all_three_stages(): void
    {
        ProposalMonev::create([
            'proposal_id' => $this->proposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '75%',
            'publikasi_ilmiah' => 'submitted',
            'pemakalah_ilmiah' => 'terdaftar',
            'hki' => 'terdaftar',
            'teknologi_tepat_guna' => 'uji_coba',
            'produk_purwarupa' => 'uji_fungsi',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Pelaksanaan berjalan baik.',
            'kesesuaian_waktu' => 'Sesuai.',
            'kesesuaian_metode' => 'Sesuai.',
            'kesesuaian_personalia' => 'Lengkap.',
            'kesesuaian_anggaran' => 'Sesuai.',
            'kesesuaian_sarpras' => 'Memadai.',
            'kesesuaian_target' => 'Tercapai.',
            'status_monev' => 'proses_penilaian',
        ]);

        ProposalFinalReport::create([
            'proposal_id' => $this->proposal->id,
            'user_id' => $this->dosen->id,
            'ringkasan_hasil' => 'Laporan akhir selesai.',
            'total_realisasi_anggaran' => 15000000,
            'status_laporan' => 'dalam_review',
        ]);

        $proposalReview = ProposalReview::create([
            'proposal_id' => $this->proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_MENUNGGU,
        ]);

        $monevReview = ProposalReview::create([
            'proposal_id' => $this->proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_MONEV,
            'status_review' => ProposalReview::STATUS_MENUNGGU,
        ]);

        $finalReview = ProposalReview::create([
            'proposal_id' => $this->proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_FINAL_REPORT,
            'status_review' => ProposalReview::STATUS_MENUNGGU,
        ]);

        $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.update', $proposalReview), [
                'action_type' => 'selesai',
                'kriteria_1' => 6,
                'kriteria_2' => 6,
                'kriteria_3' => 6,
                'kriteria_4' => 6,
                'kriteria_5' => 6,
                'rekomendasi' => 'diterima',
                'catatan_reviewer' => 'Coba kirim sebelum setujui penugasan.',
                'persetujuan_komitmen' => '1',
            ])
            ->assertRedirect(route('reviewer.reviews.show', $proposalReview))
            ->assertSessionHas('error');

        $this->assertEquals(ProposalReview::STATUS_MENUNGGU, $proposalReview->fresh()->status_review);
        $this->assertNull($proposalReview->fresh()->total_skor);

        $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.monev.update', $monevReview), [
                'action_type' => 'draft',
                'monev_1' => 6,
            ])
            ->assertRedirect(route('reviewer.reviews.monev.show', $monevReview))
            ->assertSessionHas('error');

        $this->assertEquals(ProposalReview::STATUS_MENUNGGU, $monevReview->fresh()->status_review);

        $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.final-report.update', $finalReview), [
                'action_type' => 'draft',
                'kriteria_1' => 6,
            ])
            ->assertRedirect(route('reviewer.reviews.final-report.show', $finalReview))
            ->assertSessionHas('error');

        $this->assertEquals(ProposalReview::STATUS_MENUNGGU, $finalReview->fresh()->status_review);
    }

    public function test_agreeing_with_commitment_checkbox_unlocks_rubric_and_records_response_date(): void
    {
        $review = ProposalReview::create([
            'proposal_id' => $this->proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_MENUNGGU,
        ]);

        // Tanpa centang kotak persetujuan harus ditolak validasi
        $this->actingAs($this->reviewer)
            ->post(route('reviewer.reviews.agree', $review), [])
            ->assertSessionHasErrors('persetujuan_komitmen');

        // Dengan centang kotak persetujuan berhasil dan membuka borang rubrik
        $this->actingAs($this->reviewer)
            ->post(route('reviewer.reviews.agree', $review), [
                'persetujuan_komitmen' => '1',
            ])
            ->assertRedirect(route('reviewer.reviews.show', $review));

        $review->refresh();
        $this->assertNotNull($review->disetujui_review_at);
        $this->assertTrue($review->isAccepted());

        $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.show', $review))
            ->assertOk()
            ->assertSee('Disetujui (')
            ->assertSee('Kalkulasi Skor Terbobot')
            ->assertDontSee('Lembar Penilaian Menunggu Persetujuan Kesediaan');
    }
}
