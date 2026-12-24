<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDosenProfileIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodiRstj;

    protected Prodi $prodiTro;

    protected User $admin;

    protected User $ketuaDosen;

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

        $this->admin = User::factory()->create([
            'name' => 'Admin P3M Integrasi',
            'email' => 'admin.int@pktj.ac.id',
            'role' => 'admin',
            'roles' => ['admin'],
            'prodi_id' => $this->prodiRstj->id,
            'status_aktif' => true,
        ]);

        $this->ketuaDosen = User::factory()->create([
            'name' => 'Dr. Ketua Pengusul, M.T.',
            'email' => 'ketua.int@pktj.ac.id',
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'nidn_nip' => '0611018501',
            'nip_nik' => '198501112010121001',
            'jabatan_fungsional' => 'Lektor',
            'prodi_id' => $this->prodiRstj->id,
            'status_aktif' => true,
        ]);
    }

    public function test_admin_can_create_edit_filter_dosen_profile_and_sidebar_is_single_door(): void
    {
        // 1. Cek sidebar 1 pintu Pengguna & Peran dan filter Prodi
        $resIndex = $this->actingAs($this->admin)->get(route('admin.users.index'));
        $resIndex->assertOk();
        $resIndex->assertSee('Pengguna &amp; Peran', false);
        $resIndex->assertDontSee('User & Roles (Pengaturan Peran)');
        $resIndex->assertSee('D4 RSTJ - Rekayasa Sistem Transportasi Jalan');
        $resIndex->assertSee('D4 TRO - Teknologi Rekayasa Otomotif');

        // 2. Daftarkan dosen lengkap via 1 pintu Admin
        $resStore = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Dr. Ir. Sari Wulandari, M.T.',
            'email' => 'sari.wulandari@pktj.ac.id',
            'password' => 'rahasia123',
            'roles' => ['peneliti', 'reviewer'],
            'nidn_nip' => '0622058802',
            'nip_nik' => '198805222015042001',
            'jabatan_fungsional' => 'Lektor',
            'prodi_id' => $this->prodiTro->id,
            'keahlian' => 'Sistem Pengereman Kendaraan Listrik',
            'status_aktif' => '1',
        ]);

        $resStore->assertRedirect(route('admin.users.index'));
        $resStore->assertSessionHas('success');

        $dosen = User::where('email', 'sari.wulandari@pktj.ac.id')->firstOrFail();
        $this->assertEquals('0622058802', $dosen->nidn_nip);
        $this->assertEquals('198805222015042001', $dosen->nip_nik);
        $this->assertEquals('Lektor', $dosen->jabatan_fungsional);
        $this->assertEquals($this->prodiTro->id, $dosen->prodi_id);
        $this->assertTrue($dosen->status_aktif);

        // 3. Filter daftar berdasarkan Prodi TRO & pencarian NIP/NIK
        $resFilter = $this->actingAs($this->admin)->get(route('admin.users.index', [
            'prodi' => 'TRO',
            'search' => '198805222015042001',
        ]));
        $resFilter->assertOk();
        $resFilter->assertSee('Dr. Ir. Sari Wulandari, M.T.');
        $resFilter->assertSee('Lektor');
        $resFilter->assertSee('D4 TRO');
        $resFilter->assertDontSee('Dr. Ketua Pengusul, M.T.');

        // 4. Sunting profil dosen via halaman edit
        $resUpdate = $this->actingAs($this->admin)->put(route('admin.users.update', $dosen), [
            'name' => 'Prof. Dr. Ir. Sari Wulandari, M.T.',
            'email' => 'sari.wulandari@pktj.ac.id',
            'roles' => ['peneliti', 'reviewer'],
            'nidn_nip' => '0622058802',
            'nip_nik' => '198805222015042099',
            'jabatan_fungsional' => 'Lektor Kepala',
            'prodi_id' => $this->prodiTro->id,
            'keahlian' => 'Sistem Pengereman Kendaraan Listrik',
            'status_aktif' => '1',
        ]);

        $resUpdate->assertRedirect(route('admin.users.index'));
        $dosen->refresh();
        $this->assertEquals('Lektor Kepala', $dosen->jabatan_fungsional);
        $this->assertEquals('198805222015042099', $dosen->nip_nik);
    }

    public function test_admin_dosen_profile_syncs_to_public_portal_researcher_directory_and_internal_team_search(): void
    {
        $dosen = User::factory()->create([
            'name' => 'Dr. Hendra Kusuma, M.T.',
            'email' => 'hendra.kusuma@pktj.ac.id',
            'password' => bcrypt('password123'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'nidn_nip' => '0615098901',
            'nip_nik' => '198909152019031005',
            'jabatan_fungsional' => 'Lektor Kepala',
            'prodi_id' => $this->prodiTro->id,
            'keahlian' => 'Diagnostik Emisi Kendaraan',
            'status_aktif' => true,
        ]);

        // 1. Cek Direktori Profil Peneliti Publik
        $resDir = $this->get(route('profil.peneliti', ['q' => '198909152019031005']));
        $resDir->assertOk();
        $resDir->assertSee('Dr. Hendra Kusuma, M.T.');
        $resDir->assertSee('Lektor Kepala');
        $resDir->assertSee('0615098901');
        $resDir->assertSee('198909152019031005');
        $resDir->assertSee('D4 TRO');

        // 2. Cek Halaman Detail Profil Peneliti Publik
        $resDetail = $this->get(route('profil.peneliti.show', $dosen));
        $resDetail->assertOk();
        $resDetail->assertSee('Jabatan Fungsional: Lektor Kepala');
        $resDetail->assertSee('198909152019031005');

        // 3. Cek Direktori Anggota Internal pada Wizard Pengajuan Usulan Peneliti
        $resWizard = $this->actingAs($this->ketuaDosen)->get(route('dosen.proposals.create'));
        $resWizard->assertOk();
        $resWizard->assertSee('Dr. Hendra Kusuma, M.T.');
        $resWizard->assertSee('198909152019031005');
        $resWizard->assertSee('Lektor Kepala');
        $resWizard->assertSee('D4 TRO');

        // 4. Cek Login menggunakan NIP/NIK terpisah (keluar dari sesi ketua terlebih dahulu)
        $this->post(route('logout'));
        $resLogin = $this->post(route('login.post'), [
            'login' => '198909152019031005',
            'password' => 'password123',
        ]);
        $resLogin->assertRedirect('/dosen/dashboard');
        $this->assertAuthenticatedAs($dosen);

        // 5. Jika Admin menonaktifkan akun, profil tidak tampil di Portal Publik
        $this->actingAs($this->admin)
            ->put(route('admin.users.update', $dosen), [
                'name' => $dosen->name,
                'email' => $dosen->email,
                'roles' => ['peneliti'],
                'nidn_nip' => $dosen->nidn_nip,
                'nip_nik' => $dosen->nip_nik,
                'jabatan_fungsional' => $dosen->jabatan_fungsional,
                'prodi_id' => $dosen->prodi_id,
                'status_aktif' => '0',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertFalse($dosen->fresh()->status_aktif);
        $this->get(route('profil.peneliti.show', $dosen))->assertNotFound();
    }
}
