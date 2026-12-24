<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleSwitchTest extends TestCase
{
    use RefreshDatabase;

    private User $multiUser;

    private User $singleDosen;

    protected function setUp(): void
    {
        parent::setUp();

        $prodi = Prodi::create([
            'nama_prodi' => 'D4 Rekayasa Sistem Transportasi Jalan',
            'kode_prodi' => 'D4 RSTJ',
            'jenjang' => 'D4',
            'status_aktif' => true,
        ]);

        // Pengguna dengan 3 peran sekaligus (seperti akun Naomi)
        $this->multiUser = User::factory()->create([
            'name' => 'Naomi Srie Kusumastutie, S.T., M.T.',
            'email' => 'naomi.kusumastutie@pktj.ac.id',
            'nidn_nip' => '0612108101',
            'role' => 'admin',
            'roles' => ['peneliti', 'reviewer', 'admin'],
            'prodi_id' => $prodi->id,
            'status_aktif' => true,
        ]);

        // Pengguna peran tunggal (hanya dosen)
        $this->singleDosen = User::factory()->create([
            'name' => 'Dosen Murni',
            'email' => 'dosen@pktj.ac.id',
            'nidn_nip' => '0612108102',
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $prodi->id,
            'status_aktif' => true,
        ]);
    }

    public function test_guest_cannot_switch_role(): void
    {
        $response = $this->get(route('role.switch', 'peneliti'));
        $response->assertRedirect('/login');
    }

    public function test_multi_role_user_can_switch_to_peneliti(): void
    {
        $response = $this->actingAs($this->multiUser)->get(route('role.switch', 'peneliti'));

        $response->assertRedirect(route('dosen.dashboard'));
        $response->assertSessionHas('active_role', 'peneliti');
        $response->assertSessionHas('success');

        // Buka dashboard dosen dan pastikan menu navigasi dosen muncul
        $dashboardResponse = $this->actingAs($this->multiUser)->get(route('dosen.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Mode: Dosen / Peneliti');
        $dashboardResponse->assertSee('Pindah Peran');
        $this->assertSame(1, substr_count($dashboardResponse->getContent(), '>Pindah Peran</span>'));
        $this->assertSame(1, substr_count($dashboardResponse->getContent(), '<span>Keluar Sistem</span>'));
        $this->assertSame(1, substr_count($dashboardResponse->getContent(), '<span>Lihat Portal Publik</span>'));
        $dashboardResponse->assertDontSee('toggleCollapse');
        $dashboardResponse->assertDontSee('Kecilkan');
        $dashboardResponse->assertSee('Buat Usulan Baru');
        $dashboardResponse->assertSee('Beranda');
        $dashboardResponse->assertSee('Usulan & Kegiatan Saya');
        $dashboardResponse->assertSee('Panduan & Templat', false);
    }

    public function test_multi_role_user_can_switch_to_reviewer(): void
    {
        $response = $this->actingAs($this->multiUser)->get(route('role.switch', 'reviewer'));

        $response->assertRedirect(route('reviewer.dashboard'));
        $response->assertSessionHas('active_role', 'reviewer');
        $response->assertSessionHas('success');

        // Buka dashboard reviewer dan pastikan menu navigasi reviewer muncul
        $dashboardResponse = $this->actingAs($this->multiUser)->get(route('reviewer.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Mode: Reviewer');
        $dashboardResponse->assertSee('Pindah Peran');
        $this->assertSame(1, substr_count($dashboardResponse->getContent(), '>Pindah Peran</span>'));
        $this->assertSame(1, substr_count($dashboardResponse->getContent(), '<span>Keluar Sistem</span>'));
        $dashboardResponse->assertDontSee('toggleCollapse');
        $dashboardResponse->assertSee('Beranda Penilai');
        $dashboardResponse->assertSee('Daftar Penugasan');
    }

    public function test_multi_role_user_can_switch_to_admin(): void
    {
        $response = $this->actingAs($this->multiUser)->get(route('role.switch', 'admin'));

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('active_role', 'admin');
        $response->assertSessionHas('success');

        // Buka dashboard admin dan pastikan sidebar admin muncul
        $dashboardResponse = $this->actingAs($this->multiUser)->get(route('admin.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Mode: Administrator');
        $dashboardResponse->assertSee('Pindah Peran');
        $this->assertSame(1, substr_count($dashboardResponse->getContent(), '>Pindah Peran</span>'));
        $this->assertSame(1, substr_count($dashboardResponse->getContent(), '<span>Keluar Sistem</span>'));
        $dashboardResponse->assertDontSee('toggleCollapse');
        $dashboardResponse->assertSee('Pengelolaan Usulan & Penugasan', false);
    }

    public function test_user_cannot_switch_to_unassigned_role(): void
    {
        // Dosen murni mencoba switch ke admin
        $response = $this->actingAs($this->singleDosen)->get(route('role.switch', 'admin'));

        $response->assertSessionHas('error', 'Anda tidak memiliki hak akses untuk peran tersebut.');
        $this->assertNotEquals('admin', session('active_role'));
    }

    public function test_single_role_user_does_not_see_pindah_peran_button(): void
    {
        $response = $this->actingAs($this->singleDosen)->get(route('dosen.dashboard'));

        $response->assertStatus(200);
        $response->assertDontSee('Pindah Peran');
    }
}
