<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenMonevIdentitasTest extends TestCase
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
            'email' => 'hendro.monev@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->dosenLain = User::create([
            'name' => 'Dosen Peneliti Lain',
            'email' => 'dosenlain.monev@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createProposal(array $attributes = []): Proposal
    {
        static $counter = 100;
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

    public function test_guest_cannot_access_monev_pages(): void
    {
        $proposal = $this->createProposal();

        $this->get(route('dosen.monev.index'))->assertRedirect(route('login'));
        $this->get(route('dosen.monev.create', $proposal))->assertRedirect(route('login'));
        $this->post(route('dosen.monev.update-identitas', $proposal))->assertRedirect(route('login'));
    }

    public function test_dosen_can_view_monev_index_with_approved_proposals(): void
    {
        $this->createProposal([
            'judul' => 'Riset Evaluasi Lampu PJU Tenaga Surya Ruas Pantura',
            'status' => 'diterima',
        ]);

        $redirectRes = $this->actingAs($this->dosen)->get(route('dosen.monev.index'));
        $redirectRes->assertRedirect(route('dosen.activities.index', ['fase' => 'monev']));

        $response = $this->actingAs($this->dosen)
            ->followingRedirects()
            ->get(route('dosen.monev.index'));

        $response->assertOk();
        $response->assertSee('Usulan &amp; Kegiatan Saya', false);
        $response->assertSee('Menunggu Pengisian');
        $response->assertSee('Riset Evaluasi Lampu PJU Tenaga Surya Ruas Pantura');
        $response->assertSee('Isi Monev');
    }

    public function test_dosen_can_view_sub_menu_1_identitas_laporan_monev_with_prefilled_data(): void
    {
        $proposal = $this->createProposal([
            'jenis' => 'penelitian',
            'judul' => 'Audit Keselamatan Tikungan Tajam Kaligua Brebes',
            'abstrak' => 'Analisis komprehensif geometrik jalan pegunungan...',
            'kata_kunci' => 'Geometrik, Tikungan, Blackspot',
            'bidang_fokus' => 'Rekayasa Transportasi Jalan',
            'topik_kegiatan' => 'Audit Keselamatan Blackspot',
            'tahun_anggaran' => 2026,
            'lokasi_kegiatan' => 'Jalur Wisata Kaligua Brebes',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.monev.create', ['proposal' => $proposal, 'sub' => 1]));

        $response->assertOk();
        $response->assertSee('Instrumen Pemantauan dan Evaluasi (Monev)');
        $response->assertSee('Verifikasi Identitas Kegiatan');
        $response->assertSee('Ubah Identitas');
        $response->assertSee('Audit Keselamatan Tikungan Tajam Kaligua Brebes');
        $response->assertSee('Analisis komprehensif geometrik jalan pegunungan...');
        $response->assertSee('Geometrik, Tikungan, Blackspot');
        $response->assertSee('Rekayasa Transportasi Jalan');
        $response->assertSee('Audit Keselamatan Blackspot');
        $response->assertSee('2026');
        $response->assertSee('Jalur Wisata Kaligua Brebes');
        $response->assertSee('Simpan Draf');
    }

    public function test_dosen_cannot_access_monev_of_another_lecturer(): void
    {
        $proposalLain = $this->createProposal([
            'user_id' => $this->dosenLain->id,
            'status' => 'diterima',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.monev.create', $proposalLain));

        $response->assertForbidden();
    }

    public function test_dosen_can_update_identitas_laporan_monev_and_redirect_to_sub_menu_2(): void
    {
        $proposal = $this->createProposal();

        $payload = [
            'jenis' => 'pengabdian',
            'judul' => 'Penyuluhan Keselamatan Berkendara Komunitas Truk Pantura',
            'ringkasan' => 'Edukasi dan pendampingan pengemudi angkutan barang terkait blind spot.',
            'kata_kunci' => 'Blind Spot, Truk Pantura, Keselamatan',
            'bidang_fokus' => 'Pemberdayaan Keselamatan Jalan',
            'topik_kegiatan' => 'Edukasi Pengemudi Profesional',
            'tahun_anggaran' => 2026,
            'lokasi_kegiatan' => 'Terminal Kargo Kota Tegal',
        ];

        $response = $this->actingAs($this->dosen)
            ->post(route('dosen.monev.update-identitas', $proposal), $payload);

        $response->assertRedirect(route('dosen.monev.create', ['proposal' => $proposal, 'sub' => 2]));
        $response->assertSessionHas('success');

        $proposal->refresh();
        $this->assertEquals('pengabdian', $proposal->jenis);
        $this->assertEquals('Penyuluhan Keselamatan Berkendara Komunitas Truk Pantura', $proposal->judul);
        $this->assertEquals('Edukasi dan pendampingan pengemudi angkutan barang terkait blind spot.', $proposal->abstrak);
        $this->assertEquals('Blind Spot, Truk Pantura, Keselamatan', $proposal->kata_kunci);
        $this->assertEquals('Pemberdayaan Keselamatan Jalan', $proposal->bidang_fokus);
        $this->assertEquals('Edukasi Pengemudi Profesional', $proposal->topik_kegiatan);
        $this->assertEquals(2026, $proposal->tahun_anggaran);
        $this->assertEquals('Terminal Kargo Kota Tegal', $proposal->lokasi_kegiatan);
    }

    public function test_update_identitas_validates_required_fields(): void
    {
        $proposal = $this->createProposal();

        $response = $this->actingAs($this->dosen)
            ->post(route('dosen.monev.update-identitas', $proposal), [
                'jenis' => '',
                'judul' => '',
                'ringkasan' => '',
                'kata_kunci' => '',
                'bidang_fokus' => '',
                'topik_kegiatan' => '',
                'tahun_anggaran' => 'abc',
                'lokasi_kegiatan' => '',
            ]);

        $response->assertSessionHasErrors([
            'jenis',
            'judul',
            'ringkasan',
            'kata_kunci',
            'bidang_fokus',
            'topik_kegiatan',
            'tahun_anggaran',
            'lokasi_kegiatan',
        ]);
    }

    public function test_sidebar_renders_monev_menu_with_badge(): void
    {
        $this->createProposal([
            'status' => 'diterima',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.dashboard'));

        $response->assertOk();
        $response->assertSee('Usulan & Kegiatan Saya');
        $response->assertSee('1 kegiatan memerlukan tindak lanjut');
        $response->assertSee('Pengisian Monev');
    }
}
