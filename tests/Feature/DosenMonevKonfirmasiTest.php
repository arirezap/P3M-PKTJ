<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalMonev;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenMonevKonfirmasiTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;

    private User $dosenLain;

    private Prodi $prodi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4-TRO',
            'nama_prodi' => 'Teknologi Rekayasa Otomotif',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Hendro Peneliti',
            'email' => 'hendro.konfirmasi@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->dosenLain = User::create([
            'name' => 'Dosen Peneliti Lain',
            'email' => 'dosenlain.konfirmasi@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createProposal(array $attributes = []): Proposal
    {
        static $counter = 300;
        $counter++;

        return Proposal::create(array_merge([
            'kode_usulan' => 'USL-2026-MNV-'.str_pad($counter, 3, '0', STR_PAD_LEFT),
            'jenis' => 'penelitian',
            'judul' => 'Riset Evaluasi Lampu PJU Tenaga Surya '.$counter,
            'abstrak' => 'Ringkasan riset lampu PJU ramah lingkungan untuk jalur rawan kecelakaan.',
            'kata_kunci' => 'PJU, Solar Cell, Efisiensi Energi',
            'bidang_fokus' => 'Teknologi Rekayasa Transportasi',
            'topik_kegiatan' => 'Penerangan Jalan Berkelanjutan',
            'tahun_anggaran' => 2026,
            'lokasi_kegiatan' => 'Kampus PKTJ Tegal',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'skema' => 'Penelitian Terapan Vokasi',
            'total_anggaran' => 30000000,
            'status' => 'diterima',
        ], $attributes));
    }

    private function validMonevPayload(array $overrides = []): array
    {
        return array_merge([
            'konfirmasi' => 'setuju',
            'pernyataan_integritas' => '1',
            'capaian_penelitian' => '75_persen',
            'publikasi_ilmiah' => 'diterima',
            'pemakalah_ilmiah' => 'terlaksana',
            'hki' => 'terdaftar',
            'teknologi_tepat_guna' => 'draf',
            'produk_purwarupa' => 'draf',
            'buku_ajar' => 'belum_ada',
            'kegiatan_terlaksana' => 'Pengujian prototipe sensor PJU di ruas jalan pantura sudah 75% rampung.',
            'kesesuaian_waktu' => 'Sesuai dengan target jadwal triwulan ketiga.',
            'kesesuaian_metode' => 'Metode pengukuran lux dan konsumsi daya sesuai rancangan proposal.',
            'kesesuaian_personalia' => 'Seluruh anggota tim dosen dan teknisi berkontribusi aktif.',
            'kesesuaian_anggaran' => 'Pengeluaran bahan uji dan komponen baterai lithium sesuai pagu.',
            'kesesuaian_sarpras' => 'Laboratorium elektronika otomotif PKTJ mendukung penuh.',
            'kesesuaian_target' => 'Target luaran prototipe dan publikasi berjalan sesuai komitmen awal.',
        ], $overrides);
    }

    public function test_guest_cannot_submit_monev_konfirmasi(): void
    {
        $proposal = $this->createProposal();

        $this->post(route('dosen.monev.store', $proposal), $this->validMonevPayload())
            ->assertRedirect(route('login'));
    }

    public function test_dosen_can_view_monev_sub_menu_3_with_rekap_and_options(): void
    {
        $proposal = $this->createProposal();

        $response = $this->actingAs($this->dosen)->get(route('dosen.monev.create', [
            'proposal' => $proposal,
            'sub' => 3,
        ]));

        $response->assertOk();
        $response->assertSee('Sub Menu 3: Konfirmasi');
        $response->assertSee('3. Konfirmasi Pelaporan Monev');
        $response->assertSee('Pengirim cukup memilih Setuju untuk menyetujui ketentuan yang ada dan menyelesaikan kegiatan Monev yang dilakukan.');

        // Opsi Radio Setuju / Tidak Setuju
        $response->assertSee('Persetujuan Ketentuan Monev');
        $response->assertSee('Setuju');
        $response->assertSee('Tidak Setuju');

        // Panel Rekapitulasi Pra-Pengiriman
        $response->assertSee('Rekapitulasi Pra-Pengiriman Data Monev');
        $response->assertSee('1. Identitas Usulan Kegiatan');
        $response->assertSee('2. Laporan Monev dan Luaran');

        // Pernyataan Integritas Data & Tombol Aksi Simpan
        $response->assertSee('Pernyataan Kebenaran Data:');
        $response->assertSee('Simpan dan Selesaikan Monev');
    }

    public function test_dosen_submits_monev_with_setuju_completes_monev(): void
    {
        $proposal = $this->createProposal();

        $payload = $this->validMonevPayload([
            'konfirmasi' => 'setuju',
            'pernyataan_integritas' => '1',
        ]);

        $response = $this->actingAs($this->dosen)->post(
            route('dosen.monev.store', $proposal),
            $payload
        );

        $response->assertRedirect(route('dosen.proposals.monev.show', $proposal));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('proposal_monevs', [
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'konfirmasi_hasil' => 'setuju',
            'status_monev' => 'terkirim',
        ]);

        $proposal->refresh();
        $this->assertEquals('pelaksanaan', $proposal->status);
    }

    public function test_dosen_submits_monev_with_tidak_setuju_saves_draft(): void
    {
        $proposal = $this->createProposal();

        $payload = $this->validMonevPayload([
            'konfirmasi' => 'tidak_setuju',
            'pernyataan_integritas' => null,
        ]);

        $response = $this->actingAs($this->dosen)->post(
            route('dosen.monev.store', $proposal),
            $payload
        );

        $response->assertRedirect(route('dosen.monev.create', [
            'proposal' => $proposal,
            'sub' => 3,
        ]));
        $response->assertSessionHas('warning');

        $this->assertDatabaseHas('proposal_monevs', [
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'konfirmasi_hasil' => 'tidak_setuju',
            'status_monev' => 'draft',
        ]);

        $proposal->refresh();
        $this->assertEquals('diterima', $proposal->status);
    }

    public function test_monev_submission_validates_konfirmasi_and_integritas_when_setuju(): void
    {
        $proposal = $this->createProposal();

        $payload = $this->validMonevPayload([
            'konfirmasi' => 'setuju',
            'pernyataan_integritas' => null,
        ]);

        $response = $this->actingAs($this->dosen)->post(
            route('dosen.monev.store', $proposal),
            $payload
        );

        $response->assertSessionHasErrors(['pernyataan_integritas']);
    }

    public function test_dosen_can_view_konfirmasi_status_on_show_page(): void
    {
        $proposal = $this->createProposal();

        ProposalMonev::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '75_persen',
            'publikasi_ilmiah' => 'diterima',
            'pemakalah_ilmiah' => 'terlaksana',
            'hki' => 'terdaftar',
            'teknologi_tepat_guna' => 'draf',
            'produk_purwarupa' => 'draf',
            'buku_ajar' => 'belum_ada',
            'kegiatan_terlaksana' => 'Riset selesai 75%.',
            'kesesuaian_waktu' => 'Sesuai jadwal.',
            'kesesuaian_metode' => 'Sesuai metode.',
            'kesesuaian_personalia' => 'Sesuai tim.',
            'kesesuaian_anggaran' => 'Sesuai anggaran.',
            'kesesuaian_sarpras' => 'Sesuai sarpras.',
            'kesesuaian_target' => 'Sesuai target.',
            'konfirmasi_hasil' => 'setuju',
            'status_monev' => 'terkirim',
            'tanggal_monev' => now(),
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.monev.show', $proposal));

        $response->assertOk();
        $response->assertSee('Sub Menu 3: Konfirmasi');
        $response->assertSee('Konfirmasi Pelaporan Monev');
        $response->assertSee('Telah Disetujui Pengusul');
        $response->assertSee('Pengirim telah memilih Setuju untuk menyetujui ketentuan yang ada');
    }

    public function test_dosen_cannot_submit_konfirmasi_for_another_lecturer(): void
    {
        $proposal = $this->createProposal();

        $response = $this->actingAs($this->dosenLain)->post(
            route('dosen.monev.store', $proposal),
            $this->validMonevPayload()
        );

        $response->assertStatus(403);
    }
}