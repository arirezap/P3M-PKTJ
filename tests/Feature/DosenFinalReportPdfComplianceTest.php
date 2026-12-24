<?php

namespace Tests\Feature;

use App\Models\GrantPeriod;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalBudget;
use App\Models\ProposalMember;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenFinalReportPdfComplianceTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodi;

    private User $dosen;

    private User $dosenAnggota;

    private User $reviewer;

    private Proposal $proposal;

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
            'name' => 'Dr. Ketua Laporan, M.T.',
            'email' => 'ketua.laporan@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'prodi_id' => $this->prodi->id,
            'nidn_nip' => '0611223344',
            'status_aktif' => true,
        ]);

        $this->dosenAnggota = User::create([
            'name' => 'Ir. Anggota Baru, M.T.',
            'email' => 'anggota.baru@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'prodi_id' => $this->prodi->id,
            'nidn_nip' => '0699887766',
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Prof. Penilai Akhir, M.Sc.',
            'email' => 'penilai.akhir@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        GrantPeriod::create([
            'nama_periode' => 'Periode Uji Laporan Akhir',
            'tahun_anggaran' => 2026,
            'proposal_buka' => now()->subMonths(6)->toDateString(),
            'proposal_tutup' => now()->subMonths(5)->toDateString(),
            'monev_buka' => now()->subMonths(3)->toDateString(),
            'monev_tutup' => now()->subMonths(2)->toDateString(),
            'laporan_buka' => now()->subDays(5)->toDateString(),
            'laporan_tutup' => now()->addDays(15)->toDateString(),
            'status_aktif' => true,
        ]);

        $this->proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-RSTJ-901',
            'jenis' => 'penelitian',
            'judul' => 'Riset Audit Keselamatan Jalan Berbasis Sensor',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'sumber_dana' => 'DIPA PKTJ',
            'tahun_anggaran' => 2026,
            'total_anggaran' => 15000000,
            'status' => 'pelaksanaan',
            'luaran_target' => [
                ['jenis' => 'Jurnal Nasional', 'keterangan' => 'Artikel Jurnal Sinta 2'],
                ['jenis' => 'HKI', 'keterangan' => 'Hak Cipta Perangkat Lunak'],
            ],
        ]);

        ProposalBudget::create([
            'proposal_id' => $this->proposal->id,
            'kategori_belanja' => 'bahan_habis_pakai',
            'tahun_ke' => 1,
            'uraian' => 'Sensor Ultrasonik & Mikrokontroler',
            'volume' => 1,
            'satuan' => 'Paket',
            'harga_satuan' => 15000000,
            'total_harga' => 15000000,
        ]);

        ProposalMember::create([
            'proposal_id' => $this->proposal->id,
            'user_id' => null,
            'nama' => 'Anggota Lama',
            'peran' => 'dosen_anggota',
            'kategori_anggota' => 'internal',
        ]);
    }

    public function test_dosen_can_submit_final_report_with_filename_and_optional_output_files(): void
    {
        $reportPdf = UploadedFile::fake()->create('laporan_akhir_2026.pdf', 1024, 'application/pdf');
        $outputPdf = UploadedFile::fake()->create('artikel_sinta2.pdf', 512, 'application/pdf');

        $response = $this->actingAs($this->dosen)
            ->post(route('dosen.proposals.final-report.store', $this->proposal), [
                'action_type' => 'terkirim',
                'nama_berkas_laporan' => 'Naskah Final Riset Keselamatan Jalan TA 2026',
                'file_laporan_akhir' => $reportPdf,
                'ringkasan_hasil' => 'Pengujian sensor mencapai akurasi 94%.',
                'luaran_items' => [
                    [
                        'jenis' => 'Jurnal Nasional',
                        'keterangan' => 'Terbit di Jurnal Keselamatan Transportasi',
                        'status_capaian' => 'tercapai',
                        'tautan' => 'https://ktj.pktj.ac.id/artikel-1',
                    ],
                    [
                        'jenis' => 'HKI',
                        'keterangan' => 'Masih dalam antrean verifikasi DJKI',
                        'status_capaian' => 'proses',
                        'tautan' => '',
                    ],
                ],
                'luaran_files' => [
                    0 => $outputPdf,
                ],
                'realisasi' => [
                    [
                        'kategori' => 'bahan_habis_pakai',
                        'uraian' => 'Sensor Ultrasonik & Mikrokontroler',
                        'anggaran_usulan' => 15000000,
                        'realisasi' => 15000000,
                        'keterangan' => 'Lunas sesuai kuitansi',
                    ],
                ],
                'pernyataan_keaslian' => '1',
            ]);

        $response->assertRedirect(route('dosen.proposals.show', ['proposal' => $this->proposal, 'tab' => 'laporan']));

        $report = $this->proposal->fresh()->finalReport;
        $this->assertNotNull($report);
        $this->assertSame('Naskah Final Riset Keselamatan Jalan TA 2026', $report->nama_berkas_laporan);
        $this->assertSame('tercapai', $report->capaian_luaran['items'][0]['status_capaian']);
        $this->assertNotNull($report->capaian_luaran['items'][0]['file_bukti']);
        $this->assertNull($report->capaian_luaran['items'][1]['file_bukti']);
        Storage::disk('public')->assertExists($report->capaian_luaran['items'][0]['file_bukti']);

        $this->actingAs($this->dosen)
            ->get(route('dosen.proposals.final-report.show', $this->proposal))
            ->assertOk()
            ->assertSee('Naskah Final Riset Keselamatan Jalan TA 2026')
            ->assertSee('Unduh Bukti Luaran');

        $review = ProposalReview::create([
            'proposal_id' => $this->proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_FINAL_REPORT,
            'status_review' => ProposalReview::STATUS_PROSES,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        $this->actingAs($this->reviewer)
            ->get(route('reviewer.reviews.final-report.show', $review))
            ->assertOk()
            ->assertSee('Naskah Final Riset Keselamatan Jalan TA 2026')
            ->assertSee('Unduh Bukti Luaran');
    }

    public function test_validation_rejects_invalid_output_file_format(): void
    {
        $reportPdf = UploadedFile::fake()->create('laporan.pdf', 500, 'application/pdf');
        $invalidFile = UploadedFile::fake()->create('lampiran_berbahaya.exe', 100);

        $response = $this->actingAs($this->dosen)
            ->post(route('dosen.proposals.final-report.store', $this->proposal), [
                'action_type' => 'draft',
                'file_laporan_akhir' => $reportPdf,
                'luaran_items' => [
                    [
                        'jenis' => 'Jurnal Nasional',
                        'keterangan' => 'Artikel',
                        'status_capaian' => 'proses',
                    ],
                ],
                'luaran_files' => [
                    0 => $invalidFile,
                ],
            ]);

        $response->assertSessionHasErrors('luaran_files.0');
    }

    public function test_dosen_can_update_team_members_directly_during_final_report_submission(): void
    {
        $reportPdf = UploadedFile::fake()->create('laporan_tim.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->dosen)
            ->post(route('dosen.proposals.final-report.store', $this->proposal), [
                'action_type' => 'terkirim',
                'file_laporan_akhir' => $reportPdf,
                'ada_perubahan_anggota' => '1',
                'perubahan_anggota' => 'Penggantian anggota dosen karena tugas belajar dan penambahan taruna.',
                'members' => [
                    [
                        'kategori_anggota' => 'internal',
                        'peran' => 'dosen_anggota',
                        'nama' => $this->dosenAnggota->name,
                        'nidn_nim' => $this->dosenAnggota->nidn_nip,
                        'prodi' => 'D4 RSTJ',
                        'tugas' => 'Analisis data sensor',
                    ],
                    [
                        'kategori_anggota' => 'taruna',
                        'peran' => 'mahasiswa',
                        'nama' => 'Taruna Raka Pratama',
                        'nidn_nim' => '2401001',
                        'prodi' => 'D4 RSTJ',
                        'tugas' => 'Survei lapangan',
                    ],
                ],
                'pernyataan_keaslian' => '1',
            ]);

        $response->assertRedirect();

        $members = $this->proposal->fresh()->members;
        $this->assertCount(2, $members);
        $this->assertDatabaseMissing('proposal_members', [
            'proposal_id' => $this->proposal->id,
            'nama' => 'Anggota Lama',
        ]);
        $this->assertDatabaseHas('proposal_members', [
            'proposal_id' => $this->proposal->id,
            'user_id' => $this->dosenAnggota->id,
            'nama' => $this->dosenAnggota->name,
        ]);
        $this->assertDatabaseHas('proposal_members', [
            'proposal_id' => $this->proposal->id,
            'kategori_anggota' => 'taruna',
            'nama' => 'Taruna Raka Pratama',
            'prodi' => 'D4 RSTJ',
        ]);
    }

    public function test_dosen_can_add_extra_realization_items_exceeding_initial_rab_without_blocking(): void
    {
        $reportPdf = UploadedFile::fake()->create('laporan_rab.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->dosen)
            ->post(route('dosen.proposals.final-report.store', $this->proposal), [
                'action_type' => 'terkirim',
                'file_laporan_akhir' => $reportPdf,
                'realisasi' => [
                    [
                        'kategori' => 'bahan_habis_pakai',
                        'uraian' => 'Sensor Ultrasonik & Mikrokontroler',
                        'anggaran_usulan' => 15000000,
                        'realisasi' => 15000000,
                        'keterangan' => 'Sesuai RAB',
                        'is_tambahan' => 0,
                    ],
                    [
                        'kategori' => 'publikasi_diseminasi',
                        'uraian' => 'Biaya Publikasi Artikel Sinta 2',
                        'anggaran_usulan' => 0,
                        'realisasi' => 2000000,
                        'keterangan' => 'Bukti transfer jurnal',
                        'is_tambahan' => 1,
                    ],
                ],
                'pernyataan_keaslian' => '1',
            ]);

        $response->assertRedirect();

        $report = $this->proposal->fresh()->finalReport;
        $this->assertNotNull($report);
        $this->assertEquals(17000000, (float) $report->total_realisasi_anggaran);
        $this->assertCount(2, $report->rincian_realisasi);
        $this->assertSame('Biaya Publikasi Artikel Sinta 2', $report->rincian_realisasi[1]['uraian']);
    }
}
