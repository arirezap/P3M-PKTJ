<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenMonevProgressTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodi;

    protected User $admin;

    protected User $dosen;

    protected User $otherDosen;

    protected User $dualRoleReviewer;

    protected Proposal $proposal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'TRO',
            'nama_prodi' => 'Teknologi Rekayasa Otomotif',
            'jenjang' => 'D4',
            'status_aktif' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Admin P3M PKTJ',
            'email' => 'admin.p3m@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'roles' => ['admin'],
            'status_aktif' => true,
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Ir. Hendro Wibowo, M.T.',
            'email' => 'hendro@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'nidn_nip' => '0612048001',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->otherDosen = User::create([
            'name' => 'Budi Santoso, M.Sc.',
            'email' => 'budi@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'nidn_nip' => '0615028501',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->dualRoleReviewer = User::create([
            'name' => 'Prof. Dr. Slamet Riyadi, M.T.',
            'email' => 'slamet.penilai@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti', 'reviewer'],
            'nidn_nip' => '0601017502',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-101',
            'jenis' => 'penelitian',
            'judul' => 'Optimasi Sistem Pengereman Darurat Berbasis Sensor Radar',
            'abstrak' => 'Abstrak pengujian pengereman berbasis sensor radar.',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 30000000,
            'status' => 'pelaksanaan',
        ]);
    }

    protected function createMonev(Proposal $proposal, string $status = 'terkirim', array $overrides = []): ProposalMonev
    {
        return ProposalMonev::create(array_merge([
            'proposal_id' => $proposal->id,
            'user_id' => $proposal->user_id,
            'capaian_penelitian' => '75%',
            'publikasi_ilmiah' => 'under_review',
            'pemakalah_ilmiah' => 'terdaftar',
            'hki' => 'pendaftaran_djki',
            'teknologi_tepat_guna' => 'uji_lapangan',
            'produk_purwarupa' => 'prototipe_teruji',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Uji coba lintasan skala penuh telah selesai dilaksanakan.',
            'kesesuaian_waktu' => 'Sesuai jadwal penelitian.',
            'kesesuaian_metode' => 'Metode uji sesuai usulan awal.',
            'kesesuaian_personalia' => 'Seluruh tim peneliti aktif terlibat.',
            'kesesuaian_anggaran' => 'Serapan anggaran mencapai 70 persen.',
            'kesesuaian_sarpras' => 'Laboratorium pengujian tersedia.',
            'kesesuaian_target' => 'Target luaran tercapai sesuai rencana.',
            'status_monev' => $status,
            'tanggal_monev' => now(),
        ], $overrides));
    }

    public function test_dosen_sees_review_monev_menu_and_three_stages_on_progres_monev(): void
    {
        $response = $this->actingAs($this->dosen)
            ->followingRedirects()
            ->get(route('dosen.monev.progress'));

        $response->assertStatus(200);
        $response->assertSee('Usulan &amp; Kegiatan Saya', false);
        $response->assertSee('1. Terkirim');
        $response->assertSee('2. Proses Penilaian');
        $response->assertSee('3. Selesai');
        $response->assertDontSee('2. Revisi Monev');
    }

    public function test_other_dosen_cannot_view_another_researchers_monev_progress(): void
    {
        $this->createMonev($this->proposal, 'terkirim');

        $response = $this->actingAs($this->otherDosen)
            ->get(route('dosen.monev.progress.show', $this->proposal));

        $response->assertStatus(403);
    }

    public function test_draft_monev_shows_reminder_banner_and_is_not_listed_in_submitted_progress(): void
    {
        $draftProposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-102',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Draf Monev Belum Terkirim',
            'abstrak' => 'Abstrak draf.',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dasar',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 20000000,
            'status' => 'pelaksanaan',
        ]);

        $this->createMonev($draftProposal, 'draft', ['tanggal_monev' => null]);

        $indexResponse = $this->actingAs($this->dosen)
            ->followingRedirects()
            ->get(route('dosen.monev.progress'));

        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Terdapat 1 Laporan Monev Berstatus Draf');

        $submittedResponse = $this->actingAs($this->dosen)
            ->followingRedirects()
            ->get(route('dosen.monev.progress', ['tahap' => 'terkirim']));
        $submittedResponse->assertStatus(200);
        $submittedResponse->assertDontSee('Usulan Draf Monev Belum Terkirim');

        $detailResponse = $this->actingAs($this->dosen)
            ->get(route('dosen.monev.progress.show', $draftProposal));

        $detailResponse->assertRedirect(route('dosen.monev.create', $draftProposal));
        $detailResponse->assertSessionHas('warning');
    }

    public function test_admin_assign_reviewer_automatically_transitions_submitted_monev_to_proses_penilaian(): void
    {
        $monev = $this->createMonev($this->proposal, 'terkirim');

        // Dosen PKTJ berperan ganda (role=dosen, roles=['peneliti','reviewer']) muncul pada daftar penilai CMS Admin
        $adminIndex = $this->actingAs($this->admin)
            ->get(route('admin.penelitian.index', ['tab' => 'sedang_ditugaskan']));
        $adminIndex->assertStatus(200);
        $adminIndex->assertSee('Prof. Dr. Slamet Riyadi, M.T.');
        $adminIndex->assertSee('Optimasi Sistem Pengereman Darurat Berbasis Sensor Radar');
        $adminIndex->assertSee('1.) Terkirim');

        // Admin menugaskan dosen PKTJ berperan ganda sebagai penilai
        $assignResponse = $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $this->proposal), [
                'reviewer_id' => $this->dualRoleReviewer->id,
                'batas_waktu_review' => now()->addDays(10)->toDateString(),
            ]);

        $assignResponse->assertRedirect();
        $assignResponse->assertSessionHas('success');

        $this->assertEquals('pelaksanaan', $this->proposal->fresh()->status);
        $this->assertEquals('proses_penilaian', $monev->fresh()->status_monev);

        $progressResponse = $this->actingAs($this->dosen)
            ->get(route('dosen.monev.progress.show', $this->proposal));
        $progressResponse->assertStatus(200);
        $progressResponse->assertSee('2.) Proses Penilaian');
        $progressResponse->assertSee('Prof. Dr. Slamet Riyadi, M.T.');
    }

    public function test_score_and_notes_remain_locked_until_selesai_then_appear_after_final_approval(): void
    {
        $monev = $this->createMonev($this->proposal, 'terkirim');

        // 1. Tahap 1.) Terkirim: nilai dan catatan belum muncul
        $stage1Res = $this->actingAs($this->dosen)
            ->get(route('dosen.monev.progress.show', $this->proposal));
        $stage1Res->assertStatus(200);
        $stage1Res->assertSee('1.) Terkirim');
        $stage1Res->assertSee('masih terkunci dan akan muncul secara otomatis');

        // 2. Admin menugaskan penilai PKTJ -> otomatis masuk Tahap 2.) Proses Penilaian
        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.assign-reviewer', $this->proposal), [
                'reviewer_id' => $this->dualRoleReviewer->id,
            ]);

        $review = ProposalReview::where('proposal_id', $this->proposal->id)
            ->where('reviewer_id', $this->dualRoleReviewer->id)
            ->firstOrFail();

        // 3. Penilai PKTJ beralih peran dan menyimpan penilaian sementara (Tunda Penyerahan / tidak_setuju)
        $this->actingAs($this->dualRoleReviewer)
            ->get(route('role.switch', 'reviewer'))
            ->assertRedirect(route('reviewer.dashboard'));

        $this->actingAs($this->dualRoleReviewer)
            ->post(route('reviewer.reviews.agree', $review), ['persetujuan_komitmen' => '1'])
            ->assertRedirect();

        $this->actingAs($this->dualRoleReviewer)
            ->put(route('reviewer.reviews.monev.update', $review), [
                'monev_1' => 6,
                'monev_2' => 6,
                'monev_3' => 6,
                'monev_4' => 3,
                'monev_5' => 6,
                'monev_6' => 6,
                'monev_7' => 6,
                'catatan_reviewer' => 'CATATAN_DRAF_BELUM_FINAL_RAHASIA',
                'konfirmasi_hasil' => 'tidak_setuju',
            ])
            ->assertRedirect(route('reviewer.reviews.show', $review));

        $this->assertEquals('proses_penilaian', $monev->fresh()->status_monev);
        $this->assertEquals(5.85, (float) $monev->fresh()->total_skor_monev);

        // Nilai & catatan sementara TIDAK boleh muncul di halaman peneliti sebelum Selesai
        $stage2Index = $this->actingAs($this->dosen)
            ->followingRedirects()
            ->get(route('dosen.monev.progress'));
        $stage2Index->assertStatus(200);
        $stage2Index->assertDontSee('CATATAN_DRAF_BELUM_FINAL_RAHASIA');
        $stage2Index->assertDontSeeText('5.85');
        $stage2Index->assertDontSee('5.85 / 7.00');

        $stage2Show = $this->actingAs($this->dosen)
            ->get(route('dosen.monev.progress.show', $this->proposal));
        $stage2Show->assertStatus(200);
        $stage2Show->assertSee('2.) Proses Penilaian');
        $stage2Show->assertDontSee('CATATAN_DRAF_BELUM_FINAL_RAHASIA');
        $stage2Show->assertDontSeeText('5.85');
        $stage2Show->assertDontSee('5.85 / 7.00');

        $monevShowLocked = $this->actingAs($this->dosen)
            ->get(route('dosen.monev.show', $this->proposal));
        $monevShowLocked->assertStatus(200);
        $monevShowLocked->assertDontSee('CATATAN_DRAF_BELUM_FINAL_RAHASIA');
        $monevShowLocked->assertDontSeeText('5.85');

        // 4. Penilai PKTJ menyelesaikan penilaian dengan memilih Setuju -> Tahap 3.) Selesai
        $this->actingAs($this->dualRoleReviewer)
            ->put(route('reviewer.reviews.monev.update', $review), [
                'monev_1' => 6,
                'monev_2' => 7,
                'monev_3' => 6,
                'monev_4' => 5,
                'monev_5' => 6,
                'monev_6' => 7,
                'monev_7' => 5,
                'catatan_reviewer' => 'CATATAN_FINAL_MONEV_TERBIT_UNTUK_PENGUSUL',
                'konfirmasi_hasil' => 'setuju',
            ])
            ->assertRedirect(route('reviewer.reviews.show', $review));

        $this->assertEquals('menunggu_keputusan', $monev->fresh()->status_monev);
        $this->assertEquals(6.25, (float) $monev->fresh()->total_skor_monev);

        // 5. Admin menetapkan keputusan akhir Monev -> Tahap 3.) Selesai
        $this->actingAs($this->admin)
            ->post(route('admin.penelitian.decide', $this->proposal), [
                'tahap' => 'monev',
                'keputusan' => 'diterima',
            ])
            ->assertRedirect();

        $this->assertEquals('dinilai', $monev->fresh()->status_monev);
        $this->assertEquals(6.25, (float) $monev->fresh()->total_skor_monev);

        // Nilai & catatan kini muncul lengkap pada Tahap 3.) Selesai di portal Peneliti
        $stage3Index = $this->actingAs($this->dosen)
            ->followingRedirects()
            ->get(route('dosen.monev.progress', ['tahap' => 'selesai']));
        $stage3Index->assertStatus(200);
        $stage3Index->assertSee('3. Selesai');
        $stage3Index->assertSee('6.25');
        $stage3Index->assertSee('CATATAN_FINAL_MONEV_TERBIT_UNTUK_PENGUSUL');

        $stage3Show = $this->actingAs($this->dosen)
            ->get(route('dosen.monev.progress.show', $this->proposal));
        $stage3Show->assertStatus(200);
        $stage3Show->assertSee('6.25');
        $stage3Show->assertSee('CATATAN_FINAL_MONEV_TERBIT_UNTUK_PENGUSUL');

        $monevShowDone = $this->actingAs($this->dosen)
            ->get(route('dosen.monev.show', $this->proposal));
        $monevShowDone->assertStatus(200);
        $monevShowDone->assertSee('6.25');
        $monevShowDone->assertSee('CATATAN_FINAL_MONEV_TERBIT_UNTUK_PENGUSUL');
    }

    public function test_dual_role_pktj_dosen_sees_reviewer_card_and_filters_work(): void
    {
        $this->createMonev($this->proposal, 'proses_penilaian');

        ProposalReview::create([
            'proposal_id' => $this->proposal->id,
            'reviewer_id' => $this->dualRoleReviewer->id,
            'status_review' => 'menunggu',
        ]);

        // Penilai PKTJ yang juga merupakan peneliti melihat kartu peran ganda pada halaman Usulan & Kegiatan Saya
        $dualRes = $this->actingAs($this->dualRoleReviewer)
            ->followingRedirects()
            ->get(route('dosen.monev.progress'));
        $dualRes->assertStatus(200);
        $dualRes->assertSee('Peran Ganda Dosen PKTJ');
        $dualRes->assertSee('penugasan penelaahan yang menunggu konfirmasi atau penilaian');
        $dualRes->assertSee('Buka Portal Reviewer');

        // Pengabdian PkM + Pencarian + Filter tahap untuk dosen pengusul biasa
        $pkmProposal = Proposal::create([
            'kode_usulan' => 'PKM-2026-TRO-201',
            'jenis' => 'pengabdian',
            'judul' => 'Pelatihan Uji Emisi Kendaraan Angkutan Umum',
            'abstrak' => 'Abstrak PkM.',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 15000000,
            'status' => 'pelaksanaan',
        ]);
        $this->createMonev($pkmProposal, 'terkirim');

        $filterRes = $this->actingAs($this->dosen)
            ->followingRedirects()
            ->get(route('dosen.monev.progress', ['tahap' => 'terkirim', 'jenis' => 'pengabdian', 'search' => 'Emisi']));
        $filterRes->assertStatus(200);
        $filterRes->assertSee('Pelatihan Uji Emisi Kendaraan Angkutan Umum');
        $filterRes->assertDontSee('Optimasi Sistem Pengereman Darurat Berbasis Sensor Radar');

        // Pastikan Admin PkM juga memantau Monev terkirim dan proses penilaian
        $adminPkmRes = $this->actingAs($this->admin)
            ->get(route('admin.pengabdian.index', ['tab' => 'sedang_ditugaskan']));
        $adminPkmRes->assertStatus(200);
        $adminPkmRes->assertSee('Pelatihan Uji Emisi Kendaraan Angkutan Umum');
        $adminPkmRes->assertSee('1.) Terkirim');
    }
}
