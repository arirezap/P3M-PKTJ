<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalBudget;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReviewerSplitViewAssessmentTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodi;

    protected User $dosen;

    protected User $reviewer;

    protected Proposal $proposalPenelitian;

    protected Proposal $proposalPengabdian;

    protected ProposalReview $reviewPenelitian;

    protected ProposalReview $reviewPengabdian;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->prodi = Prodi::create([
            'kode_prodi' => 'RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Dosen Pengusul, M.T.',
            'email' => 'dosen.split@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Prof. Penilai Split, M.Sc.',
            'email' => 'reviewer.split@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->proposalPenelitian = Proposal::create([
            'kode_usulan' => 'PR-2026-RSTJ-101',
            'jenis' => 'penelitian',
            'judul' => 'Analisis Keselamatan Simpang Bersinyal Kota Tegal',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan',
            'sumber_dana' => 'DIPA PKTJ',
            'file_proposal' => 'proposals/usulan_penelitian.pdf',
            'status' => 'sedang_direview',
            'total_anggaran' => 12000000,
        ]);

        ProposalBudget::create([
            'proposal_id' => $this->proposalPenelitian->id,
            'kategori_belanja' => 'bahan_habis_pakai',
            'uraian' => 'Sensor Lalu Lintas',
            'volume' => 2,
            'satuan' => 'Unit',
            'harga_satuan' => 6000000,
            'total_harga' => 12000000,
        ]);

        $this->reviewPenelitian = ProposalReview::create([
            'proposal_id' => $this->proposalPenelitian->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        $this->proposalPengabdian = Proposal::create([
            'kode_usulan' => 'PKM-2026-RSTJ-201',
            'jenis' => 'pengabdian',
            'judul' => 'Pendampingan Keselamatan Bengkel Karoseri Tegal',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan',
            'sumber_dana' => 'DIPA PKTJ',
            'file_proposal' => 'proposals/usulan_pengabdian.pdf',
            'status' => 'sedang_direview',
            'total_anggaran' => 8000000,
        ]);

        $this->reviewPengabdian = ProposalReview::create([
            'proposal_id' => $this->proposalPengabdian->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);
    }

    public function test_proposal_split_view_renders_pdf_preview_rab_and_clean_actions(): void
    {
        $res = $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.show', $this->reviewPenelitian));

        $res->assertOk();
        $res->assertSee('Pratinjau PDF');
        $res->assertSee('Ringkasan Data & RAB', false);
        $res->assertSee('Buka di Tab Baru');
        $res->assertSee('Unduh Berkas');
        $res->assertSee('Sensor Lalu Lintas');
        $res->assertSee('Simpan Draf');
        $res->assertSee('Kirim Penilaian');
        $res->assertDontSee('Diterima dengan Revisi');
        $res->assertDontSee('Tidak Setuju (Tunda Penyerahan)');
    }

    public function test_proposal_draft_save_allows_partial_scores_and_preserves_status_for_pengabdian(): void
    {
        // Simpan Draf hanya dengan 2 dari 6 kriteria dan tanpa komentar penuh
        $draftRes = $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.update', $this->reviewPengabdian), [
                'action_type' => 'draft',
                'kriteria_1' => 6,
                'kriteria_2' => 5,
                'catatan_reviewer' => 'Draf awal',
            ]);

        $draftRes->assertRedirect(route('reviewer.reviews.show', $this->reviewPengabdian));
        $draftRes->assertSessionHas('success');

        $this->reviewPengabdian->refresh();
        $this->proposalPengabdian->refresh();

        $this->assertEquals(ProposalReview::STATUS_PROSES, $this->reviewPengabdian->status_review);
        $this->assertNull($this->reviewPengabdian->tanggal_review);
        $this->assertEquals('sedang_direview', $this->proposalPengabdian->status);
        $this->assertEquals(6, $this->reviewPengabdian->detail_nilai['kriteria_1']);
        $this->assertEquals(5, $this->reviewPengabdian->detail_nilai['kriteria_2']);

        // Skor 4 tetap ditolak saat Simpan Draf
        $invalidDraft = $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.update', $this->reviewPengabdian), [
                'action_type' => 'draft',
                'kriteria_1' => 4,
            ]);
        $invalidDraft->assertSessionHasErrors(['kriteria_1']);

        // Kirim Penilaian final 6 kriteria Pengabdian (bobot: 20, 15, 15, 20, 10, 20)
        // 6*0.20 + 6*0.15 + 7*0.15 + 6*0.20 + 5*0.10 + 7*0.20 = 1.20 + 0.90 + 1.05 + 1.20 + 0.50 + 1.40 = 6.25
        $submitRes = $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.update', $this->reviewPengabdian), [
                'action_type' => 'selesai',
                'kriteria_1' => 6,
                'kriteria_2' => 6,
                'kriteria_3' => 7,
                'kriteria_4' => 6,
                'kriteria_5' => 5,
                'kriteria_6' => 7,
                'rekomendasi' => 'diterima',
                'catatan_reviewer' => 'Solusi pengabdian sangat tepat bagi mitra bengkel karoseri dan anggaran wajar.',
                'persetujuan_komitmen' => '1',
            ]);

        $submitRes->assertRedirect(route('reviewer.reviews.show', $this->reviewPengabdian));
        $this->reviewPengabdian->refresh();

        $this->assertEquals(ProposalReview::STATUS_SELESAI, $this->reviewPengabdian->status_review);
        $this->assertEquals(6.25, (float) $this->reviewPengabdian->total_skor);
        $this->assertNotNull($this->reviewPengabdian->tanggal_review);
    }

    public function test_monev_split_view_renders_14_answers_and_supports_partial_draft_save(): void
    {
        $monev = ProposalMonev::create([
            'proposal_id' => $this->proposalPengabdian->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '75%',
            'publikasi_ilmiah' => 'submitted',
            'pemakalah_ilmiah' => 'terdaftar',
            'hki' => 'terdaftar',
            'teknologi_tepat_guna' => 'uji_coba',
            'produk_purwarupa' => 'uji_fungsi',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Pelatihan keselamatan kerja di dua bengkel karoseri Tegal.',
            'kesesuaian_waktu' => 'Sesuai jadwal bulan ke-4.',
            'kesesuaian_metode' => 'Metode pendampingan langsung berjalan lancar.',
            'kesesuaian_personalia' => 'Seluruh tim dosen aktif terlibat.',
            'kesesuaian_anggaran' => 'Serapan anggaran 75 persen.',
            'kesesuaian_sarpras' => 'Alat peraga tersedia lengkap.',
            'kesesuaian_target' => 'Target modul keselamatan tercapai.',
            'status_monev' => 'terkirim',
            'tanggal_monev' => now(),
        ]);

        $monevReview = ProposalReview::create([
            'proposal_id' => $this->proposalPengabdian->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_MONEV,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        $resShow = $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.monev.show', $monevReview));

        $resShow->assertOk();
        $resShow->assertSee('14 Jawaban Monev');
        $resShow->assertSee('Capaian Pengabdian kepada Masyarakat');
        $resShow->assertSee('Pelatihan keselamatan kerja di dua bengkel karoseri Tegal.');
        $resShow->assertSee('Simpan Draf');
        $resShow->assertSee('Kirim Penilaian');

        // Simpan Draf Monev parsial
        $draftRes = $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.monev.update', $monevReview), [
                'action_type' => 'draft',
                'monev_1' => 6,
                'monev_2' => 5,
                'catatan_reviewer' => 'Catatan sementara monev.',
            ]);

        $draftRes->assertRedirect(route('reviewer.reviews.monev.show', $monevReview));

        $monev->refresh();
        $monevReview->refresh();
        $this->assertEquals('proses_penilaian', $monev->status_monev);
        $this->assertEquals(ProposalReview::STATUS_PROSES, $monevReview->status_review);
        $this->assertEquals(6, $monevReview->stageDetailScores(ProposalReview::STAGE_MONEV)['monev_1']);

        // Kirim Penilaian Monev lengkap
        $submitRes = $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.monev.update', $monevReview), [
                'action_type' => 'selesai',
                'monev_1' => 7,
                'monev_2' => 6,
                'monev_3' => 6,
                'monev_4' => 5,
                'monev_5' => 6,
                'monev_6' => 6,
                'monev_7' => 6,
                'catatan_reviewer' => 'Pelaksanaan kegiatan pengabdian di bengkel mitra berjalan sangat baik.',
                'persetujuan_komitmen' => '1',
            ]);

        $submitRes->assertRedirect(route('reviewer.reviews.show', $monevReview));
        $monev->refresh();
        $monevReview->refresh();
        $this->assertEquals('menunggu_keputusan', $monev->status_monev);
        $this->assertEquals(ProposalReview::STATUS_SELESAI, $monevReview->status_review);
    }

    public function test_final_report_split_view_cleans_copy_paste_labels_and_supports_draft_save(): void
    {
        $finalReport = ProposalFinalReport::create([
            'proposal_id' => $this->proposalPengabdian->id,
            'user_id' => $this->dosen->id,
            'identitas_jenis' => 'pengabdian',
            'identitas_judul' => $this->proposalPengabdian->judul,
            'identitas_abstrak' => 'Abstrak hasil pendampingan bengkel karoseri.',
            'identitas_kata_kunci' => 'Karoseri, Keselamatan Kerja',
            'identitas_bidang_fokus' => 'Keselamatan Transportasi',
            'identitas_topik_kegiatan' => 'K3 Bengkel Karoseri',
            'identitas_tahun' => 2026,
            'identitas_lokasi_penelitian' => 'Kabupaten Tegal',
            'file_laporan_akhir' => 'final_reports/laporan_pkm.pdf',
            'ringkasan_hasil' => 'Dua bengkel karoseri telah menerapkan SOP keselamatan kerja baru.',
            'total_realisasi_anggaran' => 8000000,
            'status_laporan' => 'terkirim',
            'tanggal_penyerahan' => now(),
        ]);

        $reportReview = ProposalReview::create([
            'proposal_id' => $this->proposalPengabdian->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_FINAL_REPORT,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        $resShow = $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.final-report.show', $reportReview));

        $resShow->assertOk();
        $resShow->assertSee('Pratinjau PDF');
        $resShow->assertSee('Ringkasan & Realisasi', false);
        $resShow->assertSee('1. Identitas Laporan Kegiatan');
        $resShow->assertSee('Lokasi Pelaksanaan');
        $resShow->assertDontSee('Lokasi Penelitian');
        $resShow->assertSee('100%');
        $resShow->assertSee('Simpan Draf');
        $resShow->assertSee('Kirim Penilaian');

        // Simpan Draf Laporan Akhir parsial
        $draftRes = $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.final-report.update', $reportReview), [
                'action_type' => 'draft',
                'kriteria_1' => 6,
                'catatan_reviewer' => 'Draf ulasan laporan akhir.',
            ]);

        $draftRes->assertRedirect(route('reviewer.reviews.final-report.show', $reportReview));

        $finalReport->refresh();
        $reportReview->refresh();
        $this->assertEquals('proses_review', $finalReport->status_laporan);
        $this->assertEquals(ProposalReview::STATUS_PROSES, $reportReview->status_review);
        $this->assertEquals(6, $reportReview->stageDetailScores(ProposalReview::STAGE_FINAL_REPORT)['kriteria_1']);

        // Kirim Penilaian Laporan Akhir lengkap dengan lampiran catatan revisi
        $fileCatatan = UploadedFile::fake()->create('catatan_revisi_pkm.pdf', 300, 'application/pdf');
        $submitRes = $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.final-report.update', $reportReview), [
                'action_type' => 'selesai',
                'kriteria_1' => 7,
                'kriteria_2' => 6,
                'kriteria_3' => 7,
                'kriteria_4' => 6,
                'rekomendasi' => 'diterima',
                'file_catatan_revisi' => $fileCatatan,
                'catatan_reviewer' => 'Laporan akhir pengabdian lengkap dan dampak bagi mitra karoseri sangat jelas.',
                'persetujuan_komitmen' => '1',
            ]);

        $submitRes->assertRedirect(route('reviewer.reviews.show', $reportReview));
        $finalReport->refresh();
        $reportReview->refresh();
        $this->assertEquals('menunggu_keputusan', $finalReport->status_laporan);
        $this->assertEquals(6.55, (float) $finalReport->total_skor_laporan);
        $this->assertEquals(ProposalReview::STATUS_SELESAI, $reportReview->status_review);
    }
}
