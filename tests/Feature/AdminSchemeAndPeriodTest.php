<?php

namespace Tests\Feature;

use App\Models\GrantPeriod;
use App\Models\GrantScheme;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSchemeAndPeriodTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodi;

    protected User $admin;

    protected User $dosen;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
            'status_aktif' => true,
        ]);

        $this->admin = User::factory()->create(['role' => 'admin', 'roles' => ['admin'], 'status_aktif' => true]);
        $this->dosen = User::factory()->create(['role' => 'dosen', 'roles' => ['dosen'], 'prodi_id' => $this->prodi->id, 'status_aktif' => true]);
    }

    public function test_non_admin_cannot_access_scheme_and_period_settings(): void
    {
        $this->actingAs($this->dosen)
            ->get(route('admin.settings.schemes-periods.index'))
            ->assertRedirect('/dosen/dashboard');
    }

    public function test_admin_can_manage_schemes_and_protect_used_scheme_from_deletion(): void
    {
        $res = $this->actingAs($this->admin)
            ->get(route('admin.settings.schemes-periods.index'));

        $res->assertOk()
            ->assertSee('Penelitian Terapan Vokasi Keselamatan Transportasi')
            ->assertSee('Rp 25.000.000');

        $this->assertEquals(7, GrantScheme::count());

        // Tambah skema baru
        $this->actingAs($this->admin)->post(route('admin.settings.schemes.store'), [
            'nama_skema' => 'Riset Inovasi Kendaraan Listrik',
            'jenis' => 'penelitian',
            'default_sumber_dana' => 'DIPA PKTJ',
            'plafon_anggaran' => 20000000,
            'mitra_wajib' => '1',
            'status_aktif' => '1',
            'luaran_jenis' => ['Jurnal Internasional', 'HKI'],
            'luaran_keterangan' => ['Artikel Scopus', 'Paten sederhana'],
        ])->assertRedirect();

        $scheme = GrantScheme::where('nama_skema', 'Riset Inovasi Kendaraan Listrik')->firstOrFail();
        $this->assertEquals(20000000, (float) $scheme->plafon_anggaran);
        $this->assertTrue($scheme->mitra_wajib);

        // Ubah plafon skema
        $this->actingAs($this->admin)->put(route('admin.settings.schemes.update', $scheme), [
            'nama_skema' => 'Riset Inovasi Kendaraan Listrik',
            'jenis' => 'penelitian',
            'default_sumber_dana' => 'DIPA PKTJ',
            'plafon_anggaran' => 18000000,
            'status_aktif' => '1',
            'luaran_jenis' => ['Jurnal Internasional'],
            'luaran_keterangan' => ['Artikel Scopus'],
        ])->assertRedirect();

        $this->assertEquals(18000000, (float) $scheme->fresh()->plafon_anggaran);

        // Buat proposal memakai skema ini -> tidak boleh dihapus
        Proposal::create([
            'kode_usulan' => 'PRP-SCH-001',
            'jenis' => 'penelitian',
            'judul' => 'Pengembangan Baterai Kendaraan Listrik',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => $scheme->nama_skema,
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 10000000,
            'status' => 'draft',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.settings.schemes.destroy', $scheme))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('grant_schemes', ['id' => $scheme->id]);

        // Nonaktifkan skema
        $this->actingAs($this->admin)
            ->patch(route('admin.settings.schemes.toggle', $scheme))
            ->assertRedirect();

        $this->assertFalse($scheme->fresh()->status_aktif);
    }

    public function test_admin_can_manage_periods_and_dosen_dashboard_reflects_active_schedule(): void
    {
        $first = GrantPeriod::create([
            'nama_periode' => 'Periode Lama 2025',
            'tahun_anggaran' => 2025,
            'status_aktif' => true,
        ]);

        $this->actingAs($this->admin)->post(route('admin.settings.periods.store'), [
            'nama_periode' => 'Hibah P3M Gelombang 1',
            'tahun_anggaran' => 2026,
            'proposal_buka' => now()->subDays(10)->toDateString(),
            'proposal_tutup' => now()->subDays(2)->toDateString(), // Sudah tutup
            'monev_buka' => now()->subDay()->toDateString(),
            'monev_tutup' => now()->addDays(10)->toDateString(), // Terbuka
            'laporan_buka' => now()->addDays(15)->toDateString(),
            'laporan_tutup' => now()->addDays(30)->toDateString(), // Belum dibuka
            'pengumuman' => 'Harap perhatikan tenggat unggah berkas tiap tahap.',
            'status_aktif' => '1',
        ])->assertRedirect();

        $this->assertFalse($first->fresh()->status_aktif);

        $dashboard = $this->actingAs($this->dosen)->get(route('dosen.dashboard'));
        $dashboard->assertOk()
            ->assertSee('Hibah P3M Gelombang 1')
            ->assertSee('Harap perhatikan tenggat unggah berkas tiap tahap.')
            ->assertSee('Pengajuan Proposal Ditutup')
            ->assertSee('Ditutup')
            ->assertSee('Dibuka')
            ->assertSee('Belum Dibuka');
    }

    public function test_rab_exceeding_scheme_ceiling_blocks_submit_but_allows_draft(): void
    {
        Storage::fake('public');
        GrantScheme::seedDefaultsIfEmpty();

        // PDP memiliki plafon 15.000.000; RAB 18.000.000 melebihi plafon
        $basePayload = [
            'jenis' => 'penelitian',
            'judul' => 'Uji Plafon Anggaran Proposal',
            'abstrak' => 'Abstrak uji plafon.',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'budgets' => [
                [
                    'kategori_belanja' => 'bahan_habis_pakai',
                    'tahun_ke' => 1,
                    'uraian' => 'Sensor Uji Jalan',
                    'volume' => 2,
                    'satuan' => 'Unit',
                    'harga_satuan' => 9000000,
                ],
            ],
            'persetujuan_konfirmasi' => '1',
            'file_proposal' => UploadedFile::fake()->create('proposal.pdf', 500, 'application/pdf'),
        ];

        // Kirim Proposal ditolak karena melebihi plafon 15 jt
        $submitRes = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), array_merge($basePayload, [
            'action_type' => 'diajukan',
        ]));
        $submitRes->assertSessionHasErrors('usulan_biaya');
        $this->assertDatabaseCount('proposals', 0);

        // Simpan Draf tetap diizinkan
        $draftRes = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), array_merge($basePayload, [
            'action_type' => 'draft',
        ]));
        $draftRes->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('proposals', [
            'judul' => 'Uji Plafon Anggaran Proposal',
            'status' => 'draft',
            'total_anggaran' => 18000000,
        ]);
    }

    public function test_closed_grant_period_blocks_final_submissions_but_allows_drafts_and_revisions(): void
    {
        Storage::fake('public');

        GrantPeriod::create([
            'nama_periode' => 'Periode Tertutup',
            'tahun_anggaran' => 2026,
            'proposal_buka' => now()->subDays(20)->toDateString(),
            'proposal_tutup' => now()->subDays(5)->toDateString(),
            'monev_buka' => now()->subDays(10)->toDateString(),
            'monev_tutup' => now()->subDay()->toDateString(),
            'laporan_buka' => now()->addDays(5)->toDateString(),
            'laporan_tutup' => now()->addDays(15)->toDateString(),
            'status_aktif' => true,
        ]);

        // 1. Proposal: Kirim ditolak, Simpan Draf diizinkan
        $propSubmit = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'action_type' => 'diajukan',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Saat Periode Tutup',
            'abstrak' => 'Abstrak.',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'usulan_biaya' => 5000000,
            'persetujuan_konfirmasi' => '1',
            'file_proposal' => UploadedFile::fake()->create('prop.pdf', 300, 'application/pdf'),
        ]);
        $propSubmit->assertSessionHasErrors('skema');

        $propDraft = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'action_type' => 'draft',
            'jenis' => 'penelitian',
            'judul' => 'Draf Saat Periode Tutup',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
        ]);
        $propDraft->assertRedirect()->assertSessionHasNoErrors();

        // 2. Monev & Laporan Akhir baru ditolak saat periode tutup, tetapi revisi tetap diizinkan
        $activeProposal = Proposal::create([
            'kode_usulan' => 'PRP-PRD-002',
            'jenis' => 'penelitian',
            'judul' => 'Proposal Pelaksanaan Periode',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'total_anggaran' => 10000000,
            'status' => 'diterima',
        ]);

        $monevSubmit = $this->actingAs($this->dosen)->post(route('dosen.proposals.monev.store', $activeProposal), [
            'action_type' => 'terkirim',
            'pernyataan_integritas' => '1',
        ]);
        $monevSubmit->assertSessionHas('error');

        $laporanSubmit = $this->actingAs($this->dosen)->post(route('dosen.proposals.final-report.store', $activeProposal), [
            'action_type' => 'terkirim',
            'pernyataan_keaslian' => '1',
            'file_laporan_akhir' => UploadedFile::fake()->create('lap.pdf', 300, 'application/pdf'),
        ]);
        $laporanSubmit->assertSessionHas('error');

        // Revisi Laporan Akhir tetap diizinkan walau periode laporan tutup
        ProposalFinalReport::create([
            'proposal_id' => $activeProposal->id,
            'user_id' => $this->dosen->id,
            'status_laporan' => 'revisi',
        ]);

        $revLaporan = $this->actingAs($this->dosen)->post(route('dosen.proposals.final-report.revision', $activeProposal), [
            'file_revisi_laporan' => UploadedFile::fake()->create('lap_revisi.pdf', 300, 'application/pdf'),
        ]);
        $revLaporan->assertRedirect()->assertSessionHas('success');

        // Revisi Monev juga tetap diizinkan
        ProposalMonev::create([
            'proposal_id' => $activeProposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '50%',
            'publikasi_ilmiah' => 'submitted',
            'pemakalah_ilmiah' => 'mengirim_abstrak',
            'hki' => 'penyiapan_dokumen',
            'teknologi_tepat_guna' => 'desain_alat',
            'produk_purwarupa' => 'prototipe_awal',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Awal',
            'kesesuaian_waktu' => 'Ya',
            'kesesuaian_metode' => 'Ya',
            'kesesuaian_personalia' => 'Ya',
            'kesesuaian_anggaran' => 'Ya',
            'kesesuaian_sarpras' => 'Ya',
            'kesesuaian_target' => 'Ya',
            'status_monev' => 'revisi',
        ]);

        $revMonev = $this->actingAs($this->dosen)->post(route('dosen.proposals.monev.store', $activeProposal), [
            'action_type' => 'terkirim',
            'pernyataan_integritas' => '1',
            'kegiatan_terlaksana' => 'Diperbaiki lengkap',
        ]);
        $revMonev->assertRedirect()->assertSessionHas('success');
    }
}
