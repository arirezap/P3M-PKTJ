<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenWorkspaceNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodi;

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

        $this->dosen = User::create([
            'name' => 'Dr. Ir. Hendro Wibowo, M.T.',
            'email' => 'hendro.nav@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'nidn_nip' => '0612048001',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    public function test_peneliti_sidebar_displays_only_3_primary_menus_with_accurate_badge(): void
    {
        // 1 usulan butuh revisi + 1 usulan butuh Monev & Laporan = 2 usulan memerlukan tindak lanjut
        Proposal::create([
            'kode_usulan' => 'PR-2026-RSTJ-001',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Perlu Revisi Proposal',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'status' => 'revisi',
        ]);

        Proposal::create([
            'kode_usulan' => 'PKM-2026-RSTJ-002',
            'jenis' => 'pengabdian',
            'judul' => 'Kegiatan Butuh Monev dan Laporan',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan Masyarakat (PKM)',
            'status' => 'pelaksanaan',
        ]);

        // Usulan selesai (archive + monev dinilai + laporan diterima) tidak dihitung di lencana tindak lanjut
        $doneProposal = Proposal::create([
            'kode_usulan' => 'PR-2025-RSTJ-003',
            'jenis' => 'penelitian',
            'judul' => 'Kegiatan Tuntas Terarsip',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2025,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'status' => 'archive',
        ]);

        ProposalMonev::create([
            'proposal_id' => $doneProposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '100%',
            'publikasi_ilmiah' => 'published',
            'pemakalah_ilmiah' => 'terlaksana',
            'hki' => 'terdaftar',
            'teknologi_tepat_guna' => 'terpasang',
            'produk_purwarupa' => 'selesai',
            'buku_ajar' => 'terbit',
            'kegiatan_terlaksana' => 'Selesai penuh.',
            'kesesuaian_waktu' => 'Sesuai.',
            'kesesuaian_metode' => 'Sesuai.',
            'kesesuaian_personalia' => 'Sesuai.',
            'kesesuaian_anggaran' => '100%.',
            'kesesuaian_sarpras' => 'Memadai.',
            'kesesuaian_target' => 'Tercapai.',
            'status_monev' => 'dinilai',
        ]);

        ProposalFinalReport::create([
            'proposal_id' => $doneProposal->id,
            'user_id' => $this->dosen->id,
            'status_laporan' => 'diterima',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.dashboard'));

        $response->assertOk();
        $response->assertSee('Menu Peneliti');
        $response->assertSee('Beranda');
        $response->assertSee('Usulan &amp; Kegiatan Saya', false);
        $response->assertSee('Panduan & Templat', false);
        $response->assertSee('2 kegiatan memerlukan tindak lanjut');

        // Menu lama yang dipecah tidak boleh tampil lagi di sidebar Peneliti
        $response->assertDontSee('Pendaftaran Proposal');
        $response->assertDontSee('1. Progres Proposal');
        $response->assertDontSee('2. Revisi Proposal');
        $response->assertDontSee('1. Identitas Laporan Monev');
        $response->assertDontSee('1. Progres Monev');
        $response->assertDontSee('1. Identitas Laporan');
    }

    public function test_unified_activities_page_supports_bidang_fase_tahun_and_search_filters(): void
    {
        Proposal::create([
            'kode_usulan' => 'PR-2026-RSTJ-101',
            'jenis' => 'penelitian',
            'judul' => 'Draf Audit Marka Jalan',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'total_anggaran' => 15000000,
            'status' => 'draft',
        ]);

        Proposal::create([
            'kode_usulan' => 'PR-2026-RSTJ-102',
            'jenis' => 'penelitian',
            'judul' => 'Revisi Detektor Kelelahan Pengemudi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'total_anggaran' => 25000000,
            'status' => 'revisi',
        ]);

        Proposal::create([
            'kode_usulan' => 'PKM-2025-RSTJ-103',
            'jenis' => 'pengabdian',
            'judul' => 'Pelatihan Keselamatan Perlintasan Desa Binaan',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2025,
            'skema' => 'Pengabdian Kemitraan Masyarakat (PKM)',
            'total_anggaran' => 18000000,
            'status' => 'archive',
        ]);

        // 1. Semua kegiatan + tombol aksi kontekstual
        $resAll = $this->actingAs($this->dosen)->get(route('dosen.activities.index'));
        $resAll->assertOk();
        $resAll->assertSee('Draf Audit Marka Jalan');
        $resAll->assertSee('Revisi Detektor Kelelahan Pengemudi');
        $resAll->assertSee('Pelatihan Keselamatan Perlintasan Desa Binaan');
        $resAll->assertSee('Lanjutkan Draf');
        $resAll->assertSee('Unggah Revisi');

        // 2. Filter Bidang: Pengabdian
        $resPkm = $this->actingAs($this->dosen)->get(route('dosen.activities.index', ['tab' => 'pengabdian']));
        $resPkm->assertOk();
        $resPkm->assertSee('Pelatihan Keselamatan Perlintasan Desa Binaan');
        $resPkm->assertDontSee('Draf Audit Marka Jalan');

        // 3. Filter Fase: Revisi
        $resRevisi = $this->actingAs($this->dosen)->get(route('dosen.activities.index', ['fase' => 'revisi']));
        $resRevisi->assertOk();
        $resRevisi->assertSee('Revisi Detektor Kelelahan Pengemudi');
        $resRevisi->assertDontSee('Draf Audit Marka Jalan');

        // 4. Filter Tahun: 2025
        $resTahun = $this->actingAs($this->dosen)->get(route('dosen.activities.index', ['tahun' => 2025]));
        $resTahun->assertOk();
        $resTahun->assertSee('Pelatihan Keselamatan Perlintasan Desa Binaan');
        $resTahun->assertDontSee('Revisi Detektor Kelelahan Pengemudi');

        // 5. Pencarian kata kunci
        $resSearch = $this->actingAs($this->dosen)->get(route('dosen.activities.index', ['search' => 'Marka']));
        $resSearch->assertOk();
        $resSearch->assertSee('Draf Audit Marka Jalan');
        $resSearch->assertDontSee('Revisi Detektor Kelelahan Pengemudi');
    }

    public function test_legacy_list_routes_redirect_safely_to_unified_activities_page(): void
    {
        // Tamu tetap diarahkan ke login
        $this->get(route('dosen.proposals.progress'))->assertRedirect(route('login'));
        $this->get(route('dosen.proposals.revisi.index'))->assertRedirect(route('login'));
        $this->get(route('dosen.monev.index'))->assertRedirect(route('login'));
        $this->get(route('dosen.monev.progress'))->assertRedirect(route('login'));
        $this->get(route('dosen.final-reports.index'))->assertRedirect(route('login'));

        // Pengguna masuk diarahkan ke Usulan & Kegiatan Saya dengan fase yang sesuai
        $this->actingAs($this->dosen)
            ->get(route('dosen.proposals.progress'))
            ->assertRedirect(route('dosen.activities.index', ['fase' => 'proposal']));

        $this->actingAs($this->dosen)
            ->get(route('dosen.proposals.revisi.index'))
            ->assertRedirect(route('dosen.activities.index', ['fase' => 'revisi']));

        $this->actingAs($this->dosen)
            ->get(route('dosen.monev.index'))
            ->assertRedirect(route('dosen.activities.index', ['fase' => 'monev']));

        $this->actingAs($this->dosen)
            ->get(route('dosen.monev.progress', ['jenis' => 'pengabdian', 'tahap' => 'selesai']))
            ->assertRedirect(route('dosen.activities.index', ['tab' => 'pengabdian', 'fase' => 'monev', 'tahap' => 'selesai']));

        $this->actingAs($this->dosen)
            ->get(route('dosen.final-reports.index'))
            ->assertRedirect(route('dosen.activities.index', ['fase' => 'laporan']));
    }

    public function test_peneliti_can_browse_filter_and_download_panduan_dan_templat(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('documents/pedoman-2026.pdf', 'dummy pdf content');
        Storage::disk('public')->put('documents/sop-penelitian.pdf', 'dummy sop content');

        $pedoman = Document::create([
            'judul' => 'Pedoman Penelitian Terapan PKTJ 2026',
            'kategori' => 'pedoman_penelitian',
            'deskripsi' => 'Panduan penyusunan proposal dan RAB penelitian.',
            'file_path' => 'documents/pedoman-2026.pdf',
            'file_size' => '1.2 MB',
            'tahun' => '2026',
            'download_count' => 0,
        ]);

        Document::create([
            'judul' => 'SOP Penugasan Penilai Penelitian',
            'kategori' => 'sop_penelitian',
            'deskripsi' => 'Prosedur penelaahan proposal penelitian.',
            'file_path' => 'documents/sop-penelitian.pdf',
            'file_size' => '540 KB',
            'tahun' => '2026',
            'download_count' => 0,
        ]);

        $resAll = $this->actingAs($this->dosen)->get(route('dosen.guidelines.index'));
        $resAll->assertOk();
        $resAll->assertSee('Panduan &amp; Templat P3M PKTJ', false);
        $resAll->assertSee('Pedoman Penelitian Terapan PKTJ 2026');
        $resAll->assertSee('SOP Penugasan Penilai Penelitian');

        $resSop = $this->actingAs($this->dosen)->get(route('dosen.guidelines.index', ['kategori' => 'sop']));
        $resSop->assertOk();
        $resSop->assertSee('SOP Penugasan Penilai Penelitian');
        $resSop->assertDontSee('Pedoman Penelitian Terapan PKTJ 2026');

        $resSearch = $this->actingAs($this->dosen)->get(route('dosen.guidelines.index', ['search' => 'Terapan']));
        $resSearch->assertOk();
        $resSearch->assertSee('Pedoman Penelitian Terapan PKTJ 2026');
        $resSearch->assertDontSee('SOP Penugasan Penilai Penelitian');

        $downloadRes = $this->actingAs($this->dosen)->get(route('dosen.guidelines.download', $pedoman));
        $downloadRes->assertOk();
        $this->assertEquals(1, $pedoman->fresh()->download_count);
    }
}
