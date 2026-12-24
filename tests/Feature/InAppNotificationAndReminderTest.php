<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InAppNotificationAndReminderTest extends TestCase
{
    use RefreshDatabase;

    protected Prodi $prodi;

    protected User $admin;

    protected User $dosen;

    protected User $reviewer;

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
        $this->reviewer = User::factory()->create(['role' => 'reviewer', 'roles' => ['reviewer'], 'prodi_id' => $this->prodi->id, 'status_aktif' => true]);
    }

    public function test_seven_lifecycle_events_create_accurate_in_app_notifications(): void
    {
        Storage::fake('public');

        // 1. Dokumen baru terkirim (Proposal) -> Admin mendapat pemberitahuan
        $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'action_type' => 'diajukan',
            'jenis' => 'penelitian',
            'judul' => 'Riset Notifikasi Terpadu',
            'abstrak' => 'Abstrak pengujian notifikasi.',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'usulan_biaya' => 5000000,
            'persetujuan_konfirmasi' => '1',
            'file_proposal' => UploadedFile::fake()->create('proposal.pdf', 300, 'application/pdf'),
        ])->assertRedirect();

        $proposal = Proposal::where('judul', 'Riset Notifikasi Terpadu')->firstOrFail();

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->admin->id,
            'type' => AppNotification::TYPE_DOCUMENT_SUBMITTED,
        ]);

        // 2. Reviewer ditugaskan -> Penilai mendapat pemberitahuan
        $this->actingAs($this->admin)->post(route('admin.proposals.assign-reviewer', $proposal), [
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => 'proposal',
            'batas_waktu_review' => now()->addDays(10)->toDateString(),
        ])->assertRedirect();

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->reviewer->id,
            'type' => AppNotification::TYPE_REVIEWER_ASSIGNED,
        ]);

        $review = ProposalReview::where('proposal_id', $proposal->id)->firstOrFail();

        $this->actingAs($this->reviewer)->post(route('reviewer.reviews.agree', $review), [
            'persetujuan_komitmen' => '1',
        ])->assertRedirect();

        // 3. Penilaian selesai -> Admin mendapat pemberitahuan
        $this->actingAs($this->reviewer)->put(route('reviewer.reviews.update', $review), [
            'kriteria_1' => 6, 'kriteria_2' => 6, 'kriteria_3' => 6, 'kriteria_4' => 6, 'kriteria_5' => 6,
            'catatan_reviewer' => 'Usulan baik dan layak dilanjutkan dengan perbaikan kecil.',
            'rekomendasi' => 'revisi',
            'persetujuan_komitmen' => '1',
            'konfirmasi_hasil' => 'setuju',
        ])->assertRedirect();

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->admin->id,
            'type' => AppNotification::TYPE_REVIEW_COMPLETED,
        ]);

        // 4. Keputusan ditetapkan Admin -> Dosen pengusul mendapat pemberitahuan
        $this->actingAs($this->admin)->post(route('admin.proposals.decide', $proposal), [
            'tahap' => 'proposal',
            'keputusan' => 'revisi',
            'batas_waktu_revisi' => now()->addDays(5)->toDateString(),
            'catatan_admin' => 'Harap lengkapi metode pengujian.',
        ])->assertRedirect();

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->dosen->id,
            'type' => AppNotification::TYPE_DECISION_MADE,
        ]);
    }

    public function test_period_opened_notifies_only_active_researchers_without_duplicates(): void
    {
        $activeProposal = Proposal::create([
            'kode_usulan' => 'PRP-ACT-1',
            'jenis' => 'penelitian',
            'judul' => 'Kegiatan Aktif Siap Monev',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'total_anggaran' => 10000000,
            'status' => 'diterima',
        ]);

        $otherDosen = User::factory()->create(['role' => 'dosen', 'roles' => ['dosen'], 'prodi_id' => $this->prodi->id, 'status_aktif' => true]);
        Proposal::create([
            'kode_usulan' => 'PRP-DRF-2',
            'jenis' => 'penelitian',
            'judul' => 'Hanya Draf Tidak Aktif',
            'prodi_id' => $this->prodi->id,
            'user_id' => $otherDosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'total_anggaran' => 10000000,
            'status' => 'draft',
        ]);

        // Admin mengaktifkan periode dengan jadwal Monev terbuka hari ini
        $this->actingAs($this->admin)->post(route('admin.settings.periods.store'), [
            'nama_periode' => 'Hibah P3M 2026',
            'tahun_anggaran' => 2026,
            'monev_buka' => now()->subDay()->toDateString(),
            'monev_tutup' => now()->addDays(10)->toDateString(),
            'status_aktif' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->dosen->id,
            'type' => AppNotification::TYPE_PERIOD_OPENED,
        ]);
        $this->assertDatabaseMissing('app_notifications', [
            'user_id' => $otherDosen->id,
            'type' => AppNotification::TYPE_PERIOD_OPENED,
        ]);

        // Jalankan perintah harian -> tidak boleh membuat duplikat
        $this->artisan('p3m:dispatch-reminders')->assertExitCode(0);
        $this->assertEquals(
            1,
            AppNotification::where('user_id', $this->dosen->id)
                ->where('type', AppNotification::TYPE_PERIOD_OPENED)
                ->count()
        );
    }

    public function test_h2_deadline_reminder_command_sends_once_for_review_and_revisions(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PRP-H2-1',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Pengingat Tenggat H-2',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'total_anggaran' => 10000000,
            'status' => 'revisi',
            'batas_waktu_revisi' => now()->addDays(2)->toDateString(),
        ]);

        // Review aktif sisa 2 hari -> harus dikirim pengingat
        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_PROSES,
            'batas_waktu_review' => now()->addDays(2)->toDateString(),
        ]);

        // Review selesai sisa 2 hari -> TIDAK boleh dikirim pengingat
        $otherReviewer = User::factory()->create(['role' => 'reviewer', 'roles' => ['reviewer'], 'prodi_id' => $this->prodi->id, 'status_aktif' => true]);
        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $otherReviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_SELESAI,
            'batas_waktu_review' => now()->addDays(2)->toDateString(),
        ]);

        // Revisi Monev & Laporan Akhir sisa 1 hari -> harus dikirim pengingat
        ProposalMonev::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '50%',
            'publikasi_ilmiah' => 'submitted',
            'pemakalah_ilmiah' => 'mengirim_abstrak',
            'hki' => 'penyiapan_dokumen',
            'teknologi_tepat_guna' => 'desain_alat',
            'produk_purwarupa' => 'prototipe_awal',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Ya',
            'kesesuaian_waktu' => 'Ya',
            'kesesuaian_metode' => 'Ya',
            'kesesuaian_personalia' => 'Ya',
            'kesesuaian_anggaran' => 'Ya',
            'kesesuaian_sarpras' => 'Ya',
            'kesesuaian_target' => 'Ya',
            'status_monev' => 'revisi',
            'batas_waktu_revisi' => now()->addDay()->toDateString(),
        ]);

        ProposalFinalReport::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'status_laporan' => 'revisi',
            'batas_waktu_revisi' => now()->addDays(2)->toDateString(),
        ]);

        $this->artisan('p3m:dispatch-reminders')->assertExitCode(0);

        $this->assertEquals(1, AppNotification::where('user_id', $this->reviewer->id)->where('type', AppNotification::TYPE_REVIEW_REMINDER)->count());
        $this->assertEquals(0, AppNotification::where('user_id', $otherReviewer->id)->where('type', AppNotification::TYPE_REVIEW_REMINDER)->count());
        $this->assertEquals(3, AppNotification::where('user_id', $this->dosen->id)->where('type', AppNotification::TYPE_REVISION_REMINDER)->count());

        // Jalankan kedua kali -> tetap tidak bertambah (anti-duplikasi)
        $this->artisan('p3m:dispatch-reminders')->assertExitCode(0);

        $this->assertEquals(1, AppNotification::where('user_id', $this->reviewer->id)->where('type', AppNotification::TYPE_REVIEW_REMINDER)->count());
        $this->assertEquals(3, AppNotification::where('user_id', $this->dosen->id)->where('type', AppNotification::TYPE_REVISION_REMINDER)->count());
    }

    public function test_notification_center_allows_opening_marking_read_and_blocks_other_user(): void
    {
        $notif = AppNotification::create([
            'user_id' => $this->dosen->id,
            'type' => AppNotification::TYPE_DECISION_MADE,
            'title' => 'Keputusan Proposal Diterima',
            'message' => 'Selamat, usulan Anda diterima.',
            'action_url' => route('dosen.dashboard'),
        ]);

        $otherUser = User::factory()->create(['role' => 'dosen', 'roles' => ['dosen'], 'status_aktif' => true]);

        // Pengguna lain ditolak (403)
        $this->actingAs($otherUser)
            ->get(route('notifications.open', $notif))
            ->assertForbidden();

        // Daftar pemberitahuan tampil & bisa dibuka (otomatis tertandai dibaca)
        $indexRes = $this->actingAs($this->dosen)->get(route('notifications.index'));
        $indexRes->assertOk()->assertSee('Keputusan Proposal Diterima');

        $this->actingAs($this->dosen)
            ->get(route('notifications.open', $notif))
            ->assertRedirect(route('dosen.dashboard'));

        $this->assertNotNull($notif->fresh()->read_at);

        // Tandai semua dibaca
        AppNotification::create([
            'user_id' => $this->dosen->id,
            'type' => AppNotification::TYPE_PERIOD_OPENED,
            'title' => 'Periode Monev Dibuka',
            'message' => 'Silakan isi Monev.',
        ]);

        $this->actingAs($this->dosen)
            ->post(route('notifications.mark-all-read'))
            ->assertRedirect();

        $this->assertEquals(0, $this->dosen->appNotifications()->unread()->count());
    }
}
