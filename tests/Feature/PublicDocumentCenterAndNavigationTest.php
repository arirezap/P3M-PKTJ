<?php

namespace Tests\Feature;

use App\Models\CommunityServiceOutput;
use App\Models\Prodi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicDocumentCenterAndNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_navbar_displays_five_main_menus_symmetrical_submenus_and_jurnal(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk();
        $response->assertSee('Beranda');
        $response->assertSee('Profil');
        $response->assertSee('Riset');
        $response->assertSee('Pengabdian');
        $response->assertSee('Pusat Dokumen');
        $response->assertSee('Jurnal');

        // Sub-menu simetris Riset & Pengabdian
        $response->assertSee('Kegiatan &amp; Statistik', false);
        $response->assertSee('Luaran &amp; Dampak', false);
        $response->assertSee('Kerjasama');

        // Menu Layanan lama tidak lagi menjadi menu induk
        $response->assertDontSee('>Layanan<', false);
    }

    public function test_pusat_dokumen_renders_tabs_search_and_in_page_pdf_preview(): void
    {
        $res = $this->get(route('pusat-dokumen.index'));
        $res->assertOk();
        $res->assertSee('Pusat Dokumen P3M PKTJ');
        $res->assertSee('Semua Dokumen');
        $res->assertSee('Renstra &amp; Roadmap', false);
        $res->assertSee('Panduan &amp; Pedoman', false);
        $res->assertSee('SOP Penelitian');
        $res->assertSee('SOP Pengabdian');
        $res->assertSee('Pratinjau Dokumen di Layar');
        $res->assertSee('iframe', false);

        // Uji filter tab SOP Pengabdian
        $resSopPkm = $this->get(route('pusat-dokumen.index', ['tab' => 'sop_pengabdian']));
        $resSopPkm->assertOk();
        $resSopPkm->assertSee('SOP Bidang Pengabdian kepada Masyarakat');

        // Uji pencarian kata kunci
        $resSearch = $this->get(route('pusat-dokumen.index', ['q' => 'Sumberdaya']));
        $resSearch->assertOk();
        $resSearch->assertSee('Pedoman Penelitian dan Pengembangan Sumberdaya Manusia');
    }

    public function test_legacy_document_routes_redirect_to_matching_pusat_dokumen_tabs(): void
    {
        $this->get(route('profil.rencana-strategis'))
            ->assertRedirect(route('pusat-dokumen.index', ['tab' => 'renstra_roadmap', 'fokus' => 'renstra']));

        $this->get(route('profil.roadmap-penelitian'))
            ->assertRedirect(route('pusat-dokumen.index', ['tab' => 'renstra_roadmap', 'fokus' => 'roadmap']));

        $this->get(route('layanan.panduan-pedoman'))
            ->assertRedirect(route('pusat-dokumen.index', ['tab' => 'panduan']));

        $this->get(route('layanan.sop'))
            ->assertRedirect(route('pusat-dokumen.index', ['tab' => 'sop']));
    }

    public function test_pengabdian_luaran_supports_symmetrical_produk_tab_combining_ttg_and_modul(): void
    {
        $prodi = Prodi::first();

        CommunityServiceOutput::create([
            'kategori' => 'ttg',
            'judul' => 'Alat Uji Rem Portabel Bengkel Rakyat',
            'prodi_id' => $prodi->id,
            'pelaksana' => 'Tim PKM PKTJ',
            'mitra_sasaran' => 'Bengkel Motor Tegal',
            'tahun' => 2026,
        ]);

        CommunityServiceOutput::create([
            'kategori' => 'modul',
            'judul' => 'Modul Keselamatan Kerja Bengkel UMKM',
            'prodi_id' => $prodi->id,
            'pelaksana' => 'Tim PKM PKTJ',
            'mitra_sasaran' => 'Bengkel UMKM Slawi',
            'tahun' => 2026,
        ]);

        $res = $this->get(route('pengabdian.luaran', ['kategori' => 'produk']));
        $res->assertOk();
        $res->assertSee('Produk &amp; Jasa (TTG &amp; Modul)', false);
        $res->assertSee('Alat Uji Rem Portabel Bengkel Rakyat');
        $res->assertSee('Modul Keselamatan Kerja Bengkel UMKM');
    }
}
