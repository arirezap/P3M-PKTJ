<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\ReviewRubricCriterion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDynamicReviewRubricTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodi;

    private User $admin;

    private User $dosen;

    private User $reviewer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
        ]);

        $this->admin = User::create([
            'name' => 'Admin P3M PKTJ',
            'email' => 'admin.rubrik@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Dosen Peneliti, M.T.',
            'email' => 'dosen.rubrik@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Prof. Penilai Rubrik, M.Sc.',
            'email' => 'reviewer.rubrik@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    public function test_only_admin_can_access_dynamic_rubric_settings_and_defaults_are_seeded(): void
    {
        $this->actingAs($this->dosen)
            ->get(route('admin.settings.rubrics.index'))
            ->assertRedirect();

        $this->actingAs($this->reviewer)
            ->get(route('admin.settings.rubrics.index'))
            ->assertRedirect();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.settings.rubrics.index'));

        $response->assertOk()
            ->assertSee('Pengaturan Rubrik Penilaian Dinamis')
            ->assertSee('Perumusan Masalah, Tujuan, dan Peta Jalan');

        // Total kriteria awal untuk 6 paket: Proposal (5+6), Monev (7+7), Laporan Akhir (4+4) = 33
        $this->assertDatabaseCount('review_rubric_criteria', 33);
    }

    public function test_admin_can_update_rubric_package_only_when_total_weight_is_exactly_100_percent(): void
    {
        ReviewRubricCriterion::seedDefaultsIfEmpty();

        // Bobot tidak tepat 100% harus ditolak
        $invalidResponse = $this->actingAs($this->admin)
            ->put(route('admin.settings.rubrics.update'), [
                'tahap' => ProposalReview::STAGE_PROPOSAL,
                'jenis' => 'penelitian',
                'criteria' => [
                    ['nama' => 'Orisinalitas Riset', 'bobot' => 40, 'desc' => 'Kebaruan topik'],
                    ['nama' => 'Kesiapan Implementasi', 'bobot' => 40, 'desc' => 'Kelayakan lapangan'],
                ],
            ]);

        $invalidResponse->assertSessionHasErrors('criteria');

        // Bobot tepat 100% berhasil disimpan
        $validResponse = $this->actingAs($this->admin)
            ->put(route('admin.settings.rubrics.update'), [
                'tahap' => ProposalReview::STAGE_PROPOSAL,
                'jenis' => 'penelitian',
                'criteria' => [
                    ['nama' => 'Orisinalitas Riset Transportasi', 'bobot' => 60, 'desc' => 'Kebaruan topik keselamatan'],
                    ['nama' => 'Kesiapan Implementasi Lapangan', 'bobot' => 40, 'desc' => 'Kelayakan pengujian'],
                ],
            ]);

        $validResponse->assertRedirect(route('admin.settings.rubrics.index', [
            'tahap' => ProposalReview::STAGE_PROPOSAL,
            'jenis' => 'penelitian',
        ]));

        $this->assertSame(2, ReviewRubricCriterion::where('tahap', 'proposal')->where('jenis', 'penelitian')->count());
        $this->assertDatabaseHas('review_rubric_criteria', [
            'tahap' => 'proposal',
            'jenis' => 'penelitian',
            'kode_kriteria' => 'kriteria_1',
            'nama_kriteria' => 'Orisinalitas Riset Transportasi',
            'bobot' => 60,
        ]);
    }

    public function test_reviewer_split_views_read_dynamic_rubrics_and_compute_weighted_scores(): void
    {
        ReviewRubricCriterion::seedDefaultsIfEmpty();

        ReviewRubricCriterion::replacePackage(ProposalReview::STAGE_PROPOSAL, 'penelitian', [
            ['nama' => 'Kriteria Proposal Dinamis A', 'bobot' => 70, 'desc' => 'Bobot utama'],
            ['nama' => 'Kriteria Proposal Dinamis B', 'bobot' => 30, 'desc' => 'Bobot pendukung'],
        ]);

        ReviewRubricCriterion::replacePackage(ProposalReview::STAGE_MONEV, 'penelitian', [
            ['nama' => 'Kriteria Monev Dinamis A', 'bobot' => 50, 'desc' => 'Kemajuan inti'],
            ['nama' => 'Kriteria Monev Dinamis B', 'bobot' => 50, 'desc' => 'Luaran sementara'],
        ]);

        ReviewRubricCriterion::replacePackage(ProposalReview::STAGE_FINAL_REPORT, 'penelitian', [
            ['nama' => 'Kriteria Akhir Dinamis A', 'bobot' => 80, 'desc' => 'Hasil akhir'],
            ['nama' => 'Kriteria Akhir Dinamis B', 'bobot' => 20, 'desc' => 'Pertanggungjawaban'],
        ]);

        $proposal = $this->createProposal('PR-2026-RSTJ-810');
        $monev = ProposalMonev::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '75%',
            'publikasi_ilmiah' => 'submitted',
            'pemakalah_ilmiah' => 'terdaftar',
            'hki' => 'terdaftar',
            'teknologi_tepat_guna' => 'uji_coba',
            'produk_purwarupa' => 'uji_fungsi',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Pengujian lapangan berjalan lancar.',
            'kesesuaian_waktu' => 'Sesuai jadwal.',
            'kesesuaian_metode' => 'Sesuai metode.',
            'kesesuaian_personalia' => 'Tim lengkap.',
            'kesesuaian_anggaran' => 'Serapan sesuai.',
            'kesesuaian_sarpras' => 'Sarana memadai.',
            'kesesuaian_target' => 'Target tercapai.',
            'status_monev' => 'proses_penilaian',
            'tanggal_monev' => now(),
        ]);
        $finalReport = ProposalFinalReport::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'tahun' => '2026',
            'ringkasan_hasil' => 'Ringkasan laporan akhir pengujian dinamis.',
            'total_realisasi_anggaran' => 12000000,
            'status_laporan' => 'dalam_review',
        ]);

        $proposalReview = ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        $monevReview = ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_MONEV,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        $finalReview = ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_FINAL_REPORT,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.show', $proposalReview))
            ->assertOk()
            ->assertSee('Kriteria Proposal Dinamis A')
            ->assertSee('Bobot: 70%')
            ->assertSee('Rubrik Penelitian (2 Kriteria)');

        // Skor proposal: 7 * 70% + 5 * 30% = 4.90 + 1.50 = 6.40
        $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.update', $proposalReview), [
                'action_type' => 'selesai',
                'kriteria_1' => 7,
                'kriteria_2' => 5,
                'rekomendasi' => 'diterima',
                'catatan_reviewer' => 'Usulan sangat relevan dan siap dijalankan.',
                'persetujuan_komitmen' => '1',
                'konfirmasi_hasil' => 'setuju',
            ])
            ->assertRedirect(route('reviewer.reviews.show', $proposalReview));

        $this->assertEquals(6.40, (float) $proposalReview->fresh()->total_skor);

        // Skor monev: 6 * 50% + 2 * 50% = 4.00
        $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.monev.show', $monevReview))
            ->assertOk()
            ->assertSee('Kriteria Monev Dinamis A')
            ->assertSee('Rubrik Penilaian Monev (2 Komponen)');

        $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.monev.update', $monevReview), [
                'action_type' => 'selesai',
                'monev_1' => 6,
                'monev_2' => 2,
                'catatan_reviewer' => 'Kemajuan pelaksanaan baik, percepat luaran artikel.',
                'konfirmasi_hasil' => 'setuju',
            ])
            ->assertRedirect(route('reviewer.reviews.show', $monevReview));

        $this->assertEquals(4.00, (float) $monevReview->fresh()->total_skor);
        $this->assertEquals(4.00, (float) $monev->fresh()->total_skor_monev);

        // Skor laporan akhir: 7 * 80% + 5 * 20% = 5.60 + 1.00 = 6.60
        $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.final-report.show', $finalReview))
            ->assertOk()
            ->assertSee('Kriteria Akhir Dinamis A')
            ->assertSee('Rubrik Penilaian Laporan Akhir (2 Kriteria)');

        $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.final-report.update', $finalReview), [
                'action_type' => 'selesai',
                'kriteria_1' => 7,
                'kriteria_2' => 5,
                'rekomendasi' => 'diterima',
                'catatan_reviewer' => 'Laporan akhir lengkap dan serapan anggaran sesuai.',
                'konfirmasi_hasil' => 'setuju',
            ])
            ->assertRedirect(route('reviewer.reviews.show', $finalReview));

        $this->assertEquals(6.60, (float) $finalReview->fresh()->total_skor);
        $this->assertEquals(6.60, (float) $finalReport->fresh()->total_skor_laporan);
    }

    public function test_completed_review_preserves_rubric_snapshot_while_draft_and_new_reviews_use_latest_rubric(): void
    {
        ReviewRubricCriterion::seedDefaultsIfEmpty();

        $proposalA = $this->createProposal('PR-2026-RSTJ-820');
        $proposalB = $this->createProposal('PR-2026-RSTJ-821');

        $completedReview = ProposalReview::create([
            'proposal_id' => $proposalA->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        // Selesaikan review A dengan rubrik baku (5 kriteria)
        $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.update', $completedReview), [
                'action_type' => 'selesai',
                'kriteria_1' => 6,
                'kriteria_2' => 6,
                'kriteria_3' => 6,
                'kriteria_4' => 6,
                'kriteria_5' => 6,
                'rekomendasi' => 'diterima',
                'catatan_reviewer' => 'Penilaian selesai pada rubrik standar awal.',
                'persetujuan_komitmen' => '1',
                'konfirmasi_hasil' => 'setuju',
            ])
            ->assertRedirect();

        $draftReview = ProposalReview::create([
            'proposal_id' => $proposalB->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        // Admin mengubah rubrik proposal penelitian menjadi 2 kriteria baru
        $this->actingAs($this->admin)
            ->put(route('admin.settings.rubrics.update'), [
                'tahap' => ProposalReview::STAGE_PROPOSAL,
                'jenis' => 'penelitian',
                'criteria' => [
                    ['nama' => 'Kriteria Baru Pertama', 'bobot' => 50, 'desc' => 'Indikator baru satu'],
                    ['nama' => 'Kriteria Baru Kedua', 'bobot' => 50, 'desc' => 'Indikator baru dua'],
                ],
            ])
            ->assertRedirect();

        // Review yang sudah selesai tetap menampilkan rekaman 5 kriteria dan total skor 6.00
        $this->assertEquals(6.00, (float) $completedReview->fresh()->total_skor);
        $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.show', $completedReview))
            ->assertOk()
            ->assertSee('Perumusan Masalah, Tujuan, dan Peta Jalan')
            ->assertSee('Rubrik Penelitian (5 Kriteria)')
            ->assertSee('rekaman rubrik saat penilaian dikirim');

        // Review draf / baru langsung mengikuti rubrik aktif terbaru (2 kriteria baru)
        $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.show', $draftReview))
            ->assertOk()
            ->assertSee('Kriteria Baru Pertama')
            ->assertSee('Rubrik Penelitian (2 Kriteria)');
    }

    public function test_admin_can_reset_rubric_package_to_default_standard(): void
    {
        ReviewRubricCriterion::seedDefaultsIfEmpty();

        ReviewRubricCriterion::replacePackage(ProposalReview::STAGE_PROPOSAL, 'penelitian', [
            ['nama' => 'Kriteria Sementara', 'bobot' => 100, 'desc' => 'Sementara'],
        ]);

        $this->assertSame(1, ReviewRubricCriterion::where('tahap', 'proposal')->where('jenis', 'penelitian')->count());

        $this->actingAs($this->admin)
            ->post(route('admin.settings.rubrics.reset'), [
                'tahap' => ProposalReview::STAGE_PROPOSAL,
                'jenis' => 'penelitian',
            ])
            ->assertRedirect(route('admin.settings.rubrics.index', [
                'tahap' => ProposalReview::STAGE_PROPOSAL,
                'jenis' => 'penelitian',
            ]));

        $this->assertSame(5, ReviewRubricCriterion::where('tahap', 'proposal')->where('jenis', 'penelitian')->count());
        $this->assertDatabaseHas('review_rubric_criteria', [
            'tahap' => 'proposal',
            'jenis' => 'penelitian',
            'nama_kriteria' => 'Luaran (Proses dan Produk)',
            'bobot' => 35,
        ]);
    }

    private function createProposal(string $kode): Proposal
    {
        return Proposal::create([
            'kode_usulan' => $kode,
            'jenis' => 'penelitian',
            'judul' => 'Riset Keselamatan Jalan Berbasis Sensor '.$kode,
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'skema' => 'Penelitian Terapan',
            'sumber_dana' => 'DIPA PKTJ',
            'tahun_anggaran' => '2026',
            'total_anggaran' => 15000000,
            'status' => 'proses_penilaian',
        ]);
    }
}
