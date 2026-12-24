<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalBudget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenProposalSchemaBudgetSyncTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;

    private Prodi $prodi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4 RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Bima Peneliti',
            'email' => 'bima.skema@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    public function test_server_recalculates_rab_subtotals_and_overrides_total_anggaran_on_store_and_update(): void
    {
        $storeResponse = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'jenis' => 'penelitian',
            'judul' => 'Audit Keselamatan Simpang Bersinyal Perkotaan',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'usulan_biaya' => 99999999,
            'action_type' => 'draft',
            'budgets' => [
                [
                    'kategori_belanja' => 'honorarium',
                    'tahun_ke' => 1,
                    'uraian' => 'Honorarium Surveyor Lalu Lintas',
                    'volume' => 3,
                    'satuan' => 'Orang-Hari',
                    'harga_satuan' => 500000,
                    'total_harga' => 9999999, // sengaja tidak cocok
                ],
                [
                    'kategori_belanja' => 'sewa_alat',
                    'tahun_ke' => 1,
                    'uraian' => 'Sewa Kamera Pencacah Volume Kendaraan',
                    'volume' => 2.5,
                    'satuan' => 'Hari',
                    'harga_satuan' => 1200000,
                    'total_harga' => 100, // sengaja tidak cocok
                ],
            ],
        ]);

        $proposal = Proposal::where('judul', 'Audit Keselamatan Simpang Bersinyal Perkotaan')->first();
        $this->assertNotNull($proposal);
        $storeResponse->assertRedirect(route('dosen.proposals.show', $proposal));

        // 3 * 500.000 = 1.500.000; 2.5 * 1.200.000 = 3.000.000; Total = 4.500.000
        $this->assertEquals(4500000.00, (float) $proposal->total_anggaran);

        $honor = $proposal->budgets()->where('kategori_belanja', 'honorarium')->first();
        $sewa = $proposal->budgets()->where('kategori_belanja', 'sewa_alat')->first();
        $this->assertEquals(1500000.00, (float) $honor->total_harga);
        $this->assertEquals(3000000.00, (float) $sewa->total_harga);

        // Perbarui RAB via update() dan pastikan server tetap menghitung ulang
        $updateResponse = $this->actingAs($this->dosen)->put(route('dosen.proposals.update', $proposal), [
            'jenis' => 'penelitian',
            'judul' => 'Audit Keselamatan Simpang Bersinyal Perkotaan',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'Kemdiktisaintek',
            'usulan_biaya' => 50000000,
            'action_type' => 'draft',
            'budgets' => [
                [
                    'kategori_belanja' => 'bahan_habis_pakai',
                    'tahun_ke' => 1,
                    'uraian' => 'Baterai & Kartu Memori Pencacah',
                    'volume' => 4,
                    'satuan' => 'Paket',
                    'harga_satuan' => 400000,
                    'total_harga' => 1000,
                ],
            ],
        ]);

        $updateResponse->assertRedirect(route('dosen.proposals.show', $proposal));
        $proposal->refresh();
        $this->assertEquals(1600000.00, (float) $proposal->total_anggaran);
        $this->assertEquals('Kemdiktisaintek', $proposal->sumber_dana);
    }

    public function test_draft_without_rab_preserves_manual_usulan_biaya_fallback(): void
    {
        $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'jenis' => 'penelitian',
            'judul' => 'Draf Estimasi Awal Tanpa Rincian RAB',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'usulan_biaya' => 15000000,
            'action_type' => 'draft',
        ]);

        $proposal = Proposal::where('judul', 'Draf Estimasi Awal Tanpa Rincian RAB')->first();
        $this->assertNotNull($proposal);
        $this->assertEquals(15000000.00, (float) $proposal->total_anggaran);
        $this->assertEquals('DIPA PKTJ', $proposal->sumber_dana);
        $this->assertFalse((bool) $proposal->mitra_wajib);
    }

    public function test_scheme_defaults_populate_sumber_dana_mitra_wajib_and_luaran_wajib(): void
    {
        $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'jenis' => 'penelitian',
            'judul' => 'Pengembangan Sistem Pengereman Kolaborasi Industri',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Kerjasama Industri Otomotif',
            'tahun_anggaran' => 2026,
            'action_type' => 'draft',
        ]);

        $proposal = Proposal::where('judul', 'Pengembangan Sistem Pengereman Kolaborasi Industri')->first();
        $this->assertNotNull($proposal);
        $this->assertEquals('Mitra Industri', $proposal->sumber_dana);
        $this->assertTrue((bool) $proposal->mitra_wajib);
        $this->assertIsArray($proposal->luaran_target);
        $this->assertCount(2, $proposal->luaran_target);
        $this->assertEquals('Jurnal Nasional', $proposal->luaran_target[0]['jenis']);
        $this->assertEquals('Produk/Jasa', $proposal->luaran_target[1]['jenis']);
    }

    public function test_mitra_wajib_scheme_enforces_mitra_fields_on_submission_even_when_flag_is_zero(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->dosen)
            ->from(route('dosen.proposals.create'))
            ->post(route('dosen.proposals.store'), [
                'jenis' => 'pengabdian',
                'judul' => 'Pendampingan Kemitraan Keselamatan Angkutan Umum',
                'prodi_id' => $this->prodi->id,
                'skema' => 'Pengabdian Kemitraan Masyarakat (PKM)',
                'tahun_anggaran' => 2026,
                'mitra_wajib' => 0,
                'action_type' => 'diajukan',
                'persetujuan_konfirmasi' => 1,
                'file_proposal' => UploadedFile::fake()->create('proposal.pdf', 200, 'application/pdf'),
            ]);

        $response->assertRedirect(route('dosen.proposals.create'));
        $response->assertSessionHasErrors(['nama_mitra', 'dana_mitra', 'file_mitra']);
    }

    public function test_all_six_budget_categories_save_with_standardized_labels_and_reject_invalid_code(): void
    {
        $budgets = [];
        foreach (array_keys(ProposalBudget::CATEGORIES) as $idx => $kode) {
            $budgets[] = [
                'kategori_belanja' => $kode,
                'tahun_ke' => 1,
                'uraian' => 'Item Belanja '.($idx + 1),
                'volume' => 1,
                'satuan' => 'Paket',
                'harga_satuan' => 1000000,
            ];
        }

        $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'jenis' => 'penelitian',
            'judul' => 'Uji Enam Kategori Belanja Seragam',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'action_type' => 'draft',
            'budgets' => $budgets,
        ]);

        $proposal = Proposal::where('judul', 'Uji Enam Kategori Belanja Seragam')->first();
        $this->assertNotNull($proposal);
        $this->assertCount(6, $proposal->budgets);
        $this->assertEquals(6000000.00, (float) $proposal->total_anggaran);

        $sewa = $proposal->budgets->where('kategori_belanja', 'sewa_alat')->first();
        $lainnya = $proposal->budgets->where('kategori_belanja', 'lainnya')->first();
        $publikasi = $proposal->budgets->where('kategori_belanja', 'publikasi_diseminasi')->first();

        $this->assertEquals('Biaya Sewa / Peralatan', $sewa->kategori_label);
        $this->assertEquals('Operasional & Lainnya', $lainnya->kategori_label);
        $this->assertEquals('Publikasi / HKI', $publikasi->kategori_label);

        // Kode kategori tidak dikenal wajib ditolak validasi
        $invalidRes = $this->actingAs($this->dosen)
            ->from(route('dosen.proposals.create'))
            ->post(route('dosen.proposals.store'), [
                'jenis' => 'penelitian',
                'judul' => 'Uji Kategori Tidak Sah',
                'prodi_id' => $this->prodi->id,
                'skema' => 'Penelitian Dosen Pemula (PDP)',
                'tahun_anggaran' => 2026,
                'action_type' => 'draft',
                'budgets' => [
                    [
                        'kategori_belanja' => 'kategori_tidak_valid',
                        'uraian' => 'Item Aneh',
                        'harga_satuan' => 500000,
                    ],
                ],
            ]);

        $invalidRes->assertRedirect(route('dosen.proposals.create'));
        $invalidRes->assertSessionHasErrors(['budgets.0.kategori_belanja']);
    }

    public function test_create_and_edit_views_render_funding_sources_dynamic_years_and_six_budget_categories(): void
    {
        $createRes = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));
        $createRes->assertOk();
        foreach (Proposal::FUNDING_SOURCES as $source) {
            $createRes->assertSee($source);
        }
        foreach (ProposalBudget::CATEGORIES as $label) {
            $createRes->assertSee($label);
        }

        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-D4RSTJ-901',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Edit Enam Kategori',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 5000000,
            'status' => 'draft',
        ]);

        $editRes = $this->actingAs($this->dosen)->get(route('dosen.proposals.edit', $proposal));
        $editRes->assertOk();
        foreach (Proposal::FUNDING_SOURCES as $source) {
            $editRes->assertSee($source);
        }
        foreach (ProposalBudget::CATEGORIES as $label) {
            $editRes->assertSee($label);
        }
    }
}
