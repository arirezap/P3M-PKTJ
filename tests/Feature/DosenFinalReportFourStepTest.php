<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalBudget;
use App\Models\ProposalFinalReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenFinalReportFourStepTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodi;

    private User $dosen;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D3 TO',
            'nama_prodi' => 'Teknologi Otomotif',
            'jenjang' => 'D3',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Bambang Pelaksana',
            'email' => 'bambang.laporan@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'nidn_nip' => '0619098201',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createProposal(string $jenis = 'pengabdian'): Proposal
    {
        $proposal = Proposal::create([
            'kode_usulan' => ($jenis === 'pengabdian' ? 'PKM' : 'PR').'-2026-TO-010',
            'jenis' => $jenis,
            'judul' => 'Pemberdayaan Bengkel Rakyat Ramah Lingkungan',
            'abstrak' => 'Abstrak awal proposal pengabdian.',
            'kata_kunci' => 'bengkel, emisi, pkm',
            'bidang_fokus' => 'Teknologi Otomotif',
            'topik_kegiatan' => 'Uji Emisi Kendaraan',
            'lokasi_kegiatan' => 'Kabupaten Tegal',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'PKM Terapan Berbasis Mitra',
            'total_anggaran' => 12000000,
            'luaran_target' => [
                ['jenis' => 'Produk/Jasa', 'keterangan' => 'Alat uji emisi portabel bagi bengkel mitra', 'kategori_status' => 'wajib'],
            ],
            'status' => 'pelaksanaan',
        ]);

        $proposal->members()->create([
            'nama' => 'Ir. Rina Anggota',
            'peran' => 'dosen_anggota',
            'kategori_anggota' => 'internal',
            'nidn_nim' => '0611088501',
        ]);

        ProposalBudget::create([
            'proposal_id' => $proposal->id,
            'kategori_belanja' => 'bahan_habis_pakai',
            'uraian' => 'Sensor Gas Buang',
            'volume' => 2,
            'satuan' => 'Unit',
            'harga_satuan' => 6000000,
            'total_harga' => 12000000,
        ]);

        return $proposal;
    }

    public function test_final_report_form_renders_4_steps_with_inherited_proposal_data_and_dynamic_labels(): void
    {
        $pkm = $this->createProposal('pengabdian');

        $response = $this->actingAs($this->dosen)->get(route('dosen.final-reports.create', $pkm));

        $response->assertOk();
        $response->assertSee('Penyampaian Laporan Akhir Kegiatan (Pengabdian kepada Masyarakat)');
        $response->assertSee('1. Verifikasi Identitas, Abstrak & Anggota Tim');
        $response->assertSee('2. Berkas Laporan Akhir & Bukti Luaran Terealisasi');
        $response->assertSee('3. Realisasi Anggaran 100% (Perbandingan RAB Awal)');
        $response->assertSee('4. Ringkasan & Kirim Laporan Kegiatan');
        $response->assertSee('Ir. Rina Anggota');
        $response->assertSee('Alat uji emisi portabel bagi bengkel mitra');
        $response->assertSee('Sensor Gas Buang');
        $response->assertDontSee('Lokasi Penelitian');
        $response->assertDontSee('Anggota Peneliti');
    }

    public function test_dosen_can_save_final_report_draft_without_pdf_or_checkbox(): void
    {
        $pkm = $this->createProposal('pengabdian');

        $res = $this->actingAs($this->dosen)->post(route('dosen.proposals.final-report.store', $pkm), [
            'action_type' => 'draft',
            'abstrak' => 'Abstrak disempurnakan dengan hasil pelatihan 30 mekanik.',
            'perubahan_anggota' => 'Tidak ada perubahan anggota.',
            'ringkasan_hasil' => 'Bengkel mitra mampu melakukan uji emisi mandiri.',
            'realisasi' => [
                [
                    'kategori' => 'bahan_habis_pakai',
                    'uraian' => 'Sensor Gas Buang',
                    'anggaran_usulan' => 12000000,
                    'realisasi' => 11500000,
                    'keterangan' => 'Nota lunas toko mitra',
                ],
            ],
        ]);

        $res->assertRedirect(route('dosen.final-reports.create', $pkm));
        $this->assertDatabaseHas('proposal_final_reports', [
            'proposal_id' => $pkm->id,
            'identitas_abstrak' => 'Abstrak disempurnakan dengan hasil pelatihan 30 mekanik.',
            'total_realisasi_anggaran' => 11500000.00,
            'status_laporan' => 'draft',
        ]);

        $pkm->refresh();
        $this->assertSame('pelaksanaan', $pkm->status);
        $this->assertSame('Abstrak disempurnakan dengan hasil pelatihan 30 mekanik.', $pkm->abstrak);
    }

    public function test_submitting_final_report_requires_checkbox_and_redirects_to_workspace_laporan_tab(): void
    {
        Storage::fake('public');
        $pkm = $this->createProposal('pengabdian');

        $pdf = UploadedFile::fake()->create('laporan_pkm.pdf', 1200, 'application/pdf');

        $this->actingAs($this->dosen)
            ->post(route('dosen.proposals.final-report.store', $pkm), [
                'action_type' => 'terkirim',
                'file_laporan_akhir' => $pdf,
                'total_realisasi_anggaran' => 12000000,
            ])
            ->assertSessionHasErrors(['pernyataan_keaslian']);

        $okRes = $this->actingAs($this->dosen)->post(route('dosen.proposals.final-report.store', $pkm), [
            'action_type' => 'terkirim',
            'file_laporan_akhir' => $pdf,
            'pernyataan_keaslian' => '1',
            'realisasi' => [
                [
                    'kategori' => 'bahan_habis_pakai',
                    'uraian' => 'Sensor Gas Buang',
                    'anggaran_usulan' => 12000000,
                    'realisasi' => 11800000,
                    'keterangan' => 'Nota terlampir',
                ],
            ],
        ]);

        $okRes->assertRedirect(route('dosen.proposals.show', ['proposal' => $pkm, 'tab' => 'laporan']));
        $this->assertDatabaseHas('proposal_final_reports', [
            'proposal_id' => $pkm->id,
            'status_laporan' => 'terkirim',
            'total_realisasi_anggaran' => 11800000.00,
        ]);

        $report = ProposalFinalReport::where('proposal_id', $pkm->id)->first();
        $this->assertNotNull($report);
        Storage::disk('public')->assertExists($report->file_laporan_akhir);
        $this->assertSame('laporan_akhir', $pkm->fresh()->status);
    }
}
