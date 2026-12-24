<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $dosen;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('role', 'admin')->first();
        $this->dosen = User::where('role', 'dosen')->first();
    }

    public function test_admin_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Selamat Datang');
        $response->assertSee('Pusat kendali Sistem Informasi Manajemen');
    }

    public function test_admin_can_view_and_create_posts(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/posts');
        $response->assertStatus(200);

        $createResponse = $this->actingAs($this->admin)->get('/admin/posts/create');
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Tulis Publikasi Baru');

        $postData = [
            'judul' => 'Pengujian Berita Baru CMS P3M',
            'kategori' => 'berita',
            'ringkasan' => 'Ringkasan berita pengujian sistem.',
            'konten' => '<p>Konten lengkap berita menggunakan TinyMCE.</p>',
            'status' => 'published',
            'tanggal_publikasi' => date('Y-m-d'),
        ];

        $storeResponse = $this->actingAs($this->admin)->post('/admin/posts', $postData);
        $storeResponse->assertRedirect('/admin/posts');

        $this->assertDatabaseHas('posts', [
            'judul' => 'Pengujian Berita Baru CMS P3M',
            'kategori' => 'berita',
        ]);
    }

    public function test_admin_can_view_and_upload_documents(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin)->get('/admin/documents');
        $response->assertStatus(200);

        $file = UploadedFile::fake()->create('sop_pengujian.pdf', 500, 'application/pdf');

        $docData = [
            'judul' => 'SOP Pengujian Sistem SIM P3M',
            'kategori' => 'sop_penelitian',
            'deskripsi' => 'Keterangan dokumen pengujian.',
            'file_dokumen' => $file,
            'tahun' => '2026',
        ];

        $storeResponse = $this->actingAs($this->admin)->post('/admin/documents', $docData);
        $storeResponse->assertRedirect('/admin/documents');

        $this->assertDatabaseHas('documents', [
            'judul' => 'SOP Pengujian Sistem SIM P3M',
            'kategori' => 'sop_penelitian',
        ]);
    }

    public function test_admin_can_view_researches_and_community_services(): void
    {
        $responseRiset = $this->actingAs($this->admin)->get('/admin/researches');
        $responseRiset->assertStatus(200);
        $responseRiset->assertSee('Data Rekapitulasi Riset');

        $responsePkm = $this->actingAs($this->admin)->get('/admin/community-services');
        $responsePkm->assertStatus(200);
        $responsePkm->assertSee('Data Rekapitulasi Pengabdian');
    }

    public function test_admin_can_view_proposals_and_users(): void
    {
        $responseProp = $this->actingAs($this->admin)->get('/admin/proposals');
        $responseProp->assertStatus(200);

        $responseUser = $this->actingAs($this->admin)->get('/admin/users');
        $responseUser->assertStatus(200);
        $responseUser->assertSee('Manajemen Akun Dosen & Reviewer', false);
    }

    public function test_dosen_cannot_access_admin_cms_routes(): void
    {
        $response = $this->actingAs($this->dosen)->get('/admin/posts');
        $response->assertRedirect('/dosen/dashboard');

        $responseDocs = $this->actingAs($this->dosen)->get('/admin/documents');
        $responseDocs->assertRedirect('/dosen/dashboard');
    }

    public function test_admin_layout_renders_sticky_sidebar_navigation_and_logout_accessibility(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');
        $response->assertStatus(200);

        // Sidebar groups
        $response->assertSee('Menu Utama');
        $response->assertSee('Manajemen Usulan (SIM)');
        $response->assertSee('Database Riset & PkM', false);
        $response->assertSee('Publikasi & Dokumen', false);
        $response->assertSee('Profil & Pengaturan Portal', false);

        // Sidebar navigation items
        $response->assertSee('Dasbor Utama');
        $response->assertSee('Pengelolaan Usulan & Penugasan', false);
        $response->assertSee('Pengguna & Peran', false);
        $response->assertSee('Data Riset per Prodi');
        $response->assertSee('Luaran Riset (Publikasi & HKI)', false);
        $response->assertSee('Struktur Organisasi (SDM)', false);

        // Sticky sidebar and viewport-locked classes
        $response->assertSee('lg:sticky lg:top-0', false);
        $response->assertSee('h-screen', false);

        // High-availability logout and public portal links (single source, no duplicates)
        $content = $response->getContent();
        $this->assertSame(1, substr_count($content, '<span>Keluar Sistem</span>'));
        $this->assertSame(1, substr_count($content, '<span>Lihat Portal Publik</span>'));
        $response->assertSee('Keluar Sistem');
        $response->assertSee('Lihat Portal Publik');
        $response->assertSee(route('logout'), false);

        // No duplicate collapse button, no raw markdown, no decorative pulse, no global TinyMCE
        $response->assertDontSee('toggleCollapse');
        $response->assertDontSee('Kecilkan');
        $response->assertDontSee('Tutup Sidebar');
        $response->assertDontSee('*submission*');
        $response->assertDontSee('animate-pulse');
        $response->assertDontSee('Sistem SIM Aktif & Terhubung', false);
        $response->assertDontSee('tinymce.min.js');
        $response->assertSee('Buka Menu');
        $response->assertSee('PKTJ Tegal');
    }

    public function test_tinymce_is_only_loaded_on_post_editor_pages(): void
    {
        $post = Post::create([
            'judul' => 'Berita Uji Editor',
            'slug' => 'berita-uji-editor',
            'kategori' => 'berita',
            'ringkasan' => 'Ringkasan berita uji editor.',
            'konten' => '<p>Isi berita uji editor.</p>',
            'status' => 'published',
            'tanggal_publikasi' => now()->toDateString(),
            'user_id' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertDontSee('tinymce.min.js');

        $this->actingAs($this->admin)->get(route('admin.posts.create'))
            ->assertStatus(200)
            ->assertSee('tinymce.min.js');

        $this->actingAs($this->admin)->get(route('admin.posts.edit', $post))
            ->assertStatus(200)
            ->assertSee('tinymce.min.js');
    }
}
