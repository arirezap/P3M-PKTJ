<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\CommunityServiceOutput;
use App\Models\Output;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMember;
use App\Models\ProposalReview;
use App\Models\Research;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalSyncTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodiRstj;

    protected Prodi $prodiTro;

    protected Prodi $prodiTo;

    protected User $admin;

    protected User $dosen;

    protected User $reviewer;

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

        $this->prodiTo = Prodi::create([
            'kode_prodi' => 'TO',
            'nama_prodi' => 'Teknologi Otomotif',
            'jenjang' => 'D3',
            'status_aktif' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Admin P3M PKTJ',
            'email' => 'admin.sync@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'roles' => ['admin'],
            'status_aktif' => true,
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Ir. Hendro Wibowo, M.T.',
            'email' => 'hendro.sync@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'nidn_nip' => '0612048001',
            'prodi_id' => $this->prodiRstj->id,
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Prof. Dr. Santoso, M.T.',
            'email' => 'santoso.sync@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'roles' => ['reviewer'],
            'nidn_nip' => '0601017001',
            'prodi_id' => $this->prodiTro->id,
            'status_aktif' => true,
        ]);
    }

    public function test_archiving_research_proposal_syncs_research_and_outputs_to_public_portal(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-RSTJ-701',
            'jenis' => 'penelitian',
            'judul' => 'Sistem Deteksi Kecepatan Kendaraan Berbasis Kamera Cerdas',
            'abstrak' => 'Riset pengembangan kamera deteksi kecepatan koridor jalan tol.',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 30000000,
            'nama_mitra' => 'Dinas Perhubungan Kota Tegal',
            'dana_mitra' => 5000000,
            'status' => 'pelaksanaan',
        ]);

        ProposalMember::create([
            'proposal_id' => $proposal->id,
            'nama' => 'Ir. Bambang Prasetyo, M.T.',
            'peran' => 'dosen_anggota',
            'kategori_anggota' => 'internal',
        ]);

        ProposalMember::create([
            'proposal_id' => $proposal->id,
            'nama' => 'Taruna Rizky Aditya',
            'peran' => 'mahasiswa',
            'kategori_anggota' => 'taruna',
        ]);

        ProposalFinalReport::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'file_laporan_akhir' => 'final_reports/laporan_701.pdf',
            'total_realisasi_anggaran' => 28500000,
            'status_laporan' => 'diterima',
            'capaian_luaran' => [
                'jurnal' => [
                    'nama_jurnal' => 'Jurnal Keselamatan Transportasi Jalan (Sinta 2)',
                    'doi_url' => 'https://doi.org/10.1234/jktj.2026.701',
                ],
                'prosiding' => [
                    'nama_konferensi' => 'Seminar Nasional Vokasi Transportasi 2026',
                    'link_prosiding' => 'https://prosiding.pktj.ac.id/2026/701',
                ],
                'hki' => [
                    'judul_hki' => 'Hak Cipta Perangkat Lunak Deteksi Kecepatan',
                    'nomor_hki' => 'EC00202670101',
                ],
                'produk' => [
                    'spesifikasi' => 'Purwarupa kamera deteksi kecepatan real-time berbasis edge AI',
                    'link_dokumentasi' => 'https://pktj.ac.id/produk/701',
                ],
            ],
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.penelitian.archive', $proposal));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $research = Research::where('proposal_id', $proposal->id)->first();
        $this->assertNotNull($research);
        $this->assertEquals('PR-2026-RSTJ-701', $research->kode_penelitian);
        $this->assertEquals(28500000, (float) $research->anggaran);
        $this->assertEquals('Selesai', $research->status);
        $this->assertEquals('DIPA PKTJ', $research->sumber_dana);
        $this->assertEquals('final_reports/laporan_701.pdf', $research->berkas_laporan);
        $this->assertStringContainsString('Ir. Bambang Prasetyo, M.T.', (string) $research->anggota);

        // 4 luaran tersinkronisasi (jurnal, prosiding, hki, produk)
        $outputs = Output::where('proposal_id', $proposal->id)->get();
        $this->assertCount(4, $outputs);
        $this->assertEquals(2, $outputs->where('kategori', 'publikasi')->count());
        $this->assertEquals(1, $outputs->where('kategori', 'hki')->count());
        $this->assertEquals(1, $outputs->where('kategori', 'produk')->count());
        $this->assertTrue($outputs->every(fn ($o) => (int) $o->research_id === $research->id && (float) $o->realisasi_dana === 28500000.0));

        // Terlihat pada halaman Portal Publik Penelitian & Luaran
        $publicResearchRes = $this->get(route('riset.penelitian', ['tahun' => 2026]));
        $publicResearchRes->assertStatus(200);
        $publicResearchRes->assertSee('Sistem Deteksi Kecepatan Kendaraan Berbasis Kamera Cerdas');
        $publicResearchRes->assertSee('28.500.000');

        $publicOutputRes = $this->get(route('riset.luaran', ['tahun' => 2026]));
        $publicOutputRes->assertStatus(200);
        $publicOutputRes->assertSee('Hak Cipta Perangkat Lunak Deteksi Kecepatan');
        $publicOutputRes->assertSee('Produk & Purwarupa Riset: Sistem Deteksi Kecepatan Kendaraan Berbasis Kamera Cerdas');
    }

    public function test_archiving_research_uses_rab_and_target_luaran_or_summary_fallbacks(): void
    {
        // Kasus A: Realisasi 0 & capaian_luaran kosong, tetapi memiliki luaran_target di Proposal
        $proposalWithTargets = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-702',
            'jenis' => 'penelitian',
            'judul' => 'Optimasi Rem Regeneratif Kendaraan Listrik Kampus',
            'abstrak' => 'Optimasi sistem pengereman regeneratif.',
            'prodi_id' => $this->prodiTro->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'sumber_dana' => 'Kemdiktisaintek',
            'total_anggaran' => 22000000,
            'luaran_target' => [
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Artikel Sinta 3 pengereman regeneratif',
                    'kategori_status' => 'wajib',
                ],
                [
                    'jenis' => 'HKI',
                    'keterangan' => 'Hak Cipta modul kontrol rem',
                    'kategori_status' => 'wajib',
                ],
            ],
            'status' => 'pelaksanaan',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.archive', $proposalWithTargets))
            ->assertRedirect();

        $researchA = Research::where('proposal_id', $proposalWithTargets->id)->firstOrFail();
        $this->assertEquals(22000000, (float) $researchA->anggaran);
        $this->assertEquals('Selesai', $researchA->status);

        $outputsA = Output::where('proposal_id', $proposalWithTargets->id)->get();
        $this->assertCount(2, $outputsA);
        $this->assertEquals(1, $outputsA->where('kategori', 'publikasi')->count());
        $this->assertEquals(1, $outputsA->where('kategori', 'hki')->count());

        // Kasus B: capaian_luaran dan luaran_target keduanya kosong -> dibuat 1 ringkasan luaran
        $proposalEmptyOutputs = Proposal::create([
            'kode_usulan' => 'PR-2026-TO-703',
            'jenis' => 'penelitian',
            'judul' => 'Audit Emisi Gas Buang Armada Bus Kampus',
            'abstrak' => 'Ringkasan audit emisi gas buang armada bus.',
            'prodi_id' => $this->prodiTo->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'sumber_dana' => 'Mandiri / Swadana',
            'total_anggaran' => 12500000,
            'luaran_target' => null,
            'status' => 'pelaksanaan',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.archive', $proposalEmptyOutputs))
            ->assertRedirect();

        $outputsB = Output::where('proposal_id', $proposalEmptyOutputs->id)->get();
        $this->assertCount(1, $outputsB);
        $this->assertEquals('publikasi', $outputsB->first()->kategori);
        $this->assertEquals(12500000, (float) $outputsB->first()->realisasi_dana);
    }

    public function test_archiving_pengabdian_uses_resolved_funding_and_syncs_to_public_portal(): void
    {
        // Kasus 1: Pengabdian tanpa realisasi laporan akhir -> memakai total_anggaran (bukan 0)
        $pkmRabOnly = Proposal::create([
            'kode_usulan' => 'PKM-2026-RSTJ-801',
            'jenis' => 'pengabdian',
            'judul' => 'Pelatihan Keselamatan Perlintasan Sebidang Desa Binaan',
            'abstrak' => 'Edukasi keselamatan warga sekitar perlintasan sebidang.',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pemberdayaan Desa Binaan Vokasi Transportasi',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 18500000,
            'nama_mitra' => 'Pemerintah Desa Kertayasa',
            'lokasi_kegiatan' => 'Kabupaten Tegal',
            'status' => 'pelaksanaan',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.pengabdian.archive', $pkmRabOnly))
            ->assertRedirect();

        $serviceA = CommunityService::where('proposal_id', $pkmRabOnly->id)->firstOrFail();
        $this->assertEquals(18500000, (float) $serviceA->anggaran);
        $this->assertEquals('Selesai', $serviceA->status);
        $this->assertEquals('Kabupaten Tegal', $serviceA->lokasi_kegiatan);

        $publicPkmRes = $this->get(route('pengabdian.pkm', ['tahun' => 2026]));
        $publicPkmRes->assertStatus(200);
        $publicPkmRes->assertSee('Pelatihan Keselamatan Perlintasan Sebidang Desa Binaan');
        $publicPkmRes->assertSee('18.500.000');

        // Kasus 2: Pengabdian dengan realisasi anggaran pada Laporan Akhir -> memakai realisasi
        $pkmWithRealisasi = Proposal::create([
            'kode_usulan' => 'PKM-2026-TRO-802',
            'jenis' => 'pengabdian',
            'judul' => 'Pendampingan Uji Emisi Bengkel Rakyat Pantura',
            'abstrak' => 'Penerapan alat uji emisi portabel di bengkel mitra.',
            'prodi_id' => $this->prodiTro->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan Masyarakat (PKM)',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 20000000,
            'nama_mitra' => 'Paguyuban Bengkel Tegal',
            'status' => 'pelaksanaan',
        ]);

        ProposalFinalReport::create([
            'proposal_id' => $pkmWithRealisasi->id,
            'user_id' => $this->dosen->id,
            'total_realisasi_anggaran' => 19250000,
            'status_laporan' => 'diterima',
            'capaian_luaran' => [
                'produk' => [
                    'spesifikasi' => 'Alat ukur emisi gas buang terkalibrasi',
                ],
            ],
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.pengabdian.archive', $pkmWithRealisasi))
            ->assertRedirect();

        $serviceB = CommunityService::where('proposal_id', $pkmWithRealisasi->id)->firstOrFail();
        $this->assertEquals(19250000, (float) $serviceB->anggaran);
        $this->assertCount(1, CommunityServiceOutput::where('proposal_id', $pkmWithRealisasi->id)->get());

        $publicPkmOutputRes = $this->get(route('pengabdian.luaran', ['tahun' => 2026]));
        $publicPkmOutputRes->assertStatus(200);
        $publicPkmOutputRes->assertSee('Pendampingan Uji Emisi Bengkel Rakyat Pantura');
    }

    public function test_status_transitions_and_reviewer_acceptance_sync_public_portal_idempotently(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-RSTJ-901',
            'jenis' => 'penelitian',
            'judul' => 'Analisis Antrean Pelabuhan Penyeberangan Berbasis Simulasi',
            'abstrak' => 'Simulasi antrean kendaraan di terminal penyeberangan.',
            'prodi_id' => $this->prodiRstj->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 27000000,
            'status' => 'sedang_direview',
        ]);

        // 1. Admin menetapkan status 'diterima' -> sinkron berstatus 'Berjalan'
        $this->actingAs($this->admin)
            ->patch(route('admin.penelitian.update-status', $proposal), [
                'status' => 'diterima',
            ])
            ->assertRedirect();

        $research = Research::where('proposal_id', $proposal->id)->firstOrFail();
        $this->assertEquals('Berjalan', $research->status);

        // 2. Penilai menerima Laporan Akhir -> sinkron berstatus 'Selesai' tanpa duplikasi
        $proposal->update(['status' => 'laporan_akhir']);
        ProposalFinalReport::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'total_realisasi_anggaran' => 26400000,
            'status_laporan' => 'terkirim',
        ]);

        $review = ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_FINAL_REPORT,
            'status_review' => ProposalReview::STATUS_MENUNGGU,
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
        ]);

        $this->actingAs($this->reviewer)
            ->put(route('reviewer.reviews.final-report.update', $review), [
                'kriteria_1' => 6,
                'kriteria_2' => 7,
                'kriteria_3' => 6,
                'kriteria_4' => 6,
                'rekomendasi' => 'diterima',
                'catatan_reviewer' => 'Laporan akhir lengkap dan memenuhi seluruh target luaran.',
                'konfirmasi_hasil' => 'setuju',
            ])
            ->assertRedirect(route('reviewer.reviews.show', $review));

        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.decide', $proposal), [
                'tahap' => 'laporan_akhir',
                'keputusan' => 'diterima',
            ])
            ->assertRedirect();

        $this->assertEquals(1, Research::where('proposal_id', $proposal->id)->count());
        $research->refresh();
        $this->assertEquals('Selesai', $research->status);
        $this->assertEquals(26400000, (float) $research->anggaran);

        // 3. Pengarsipan ulang tetap idempoten, lalu pemulihan (restore) mengembalikan status 'Berjalan'
        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.archive', $proposal))
            ->assertRedirect();
        $this->assertEquals(1, Research::where('proposal_id', $proposal->id)->count());
        $this->assertEquals(1, Output::where('proposal_id', $proposal->id)->count());

        $proposal->finalReport->update(['status_laporan' => 'revisi']);
        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.restore', $proposal))
            ->assertRedirect();

        $this->assertEquals('Berjalan', $research->fresh()->status);
    }
}
