<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUnifiedWorkspaceTest extends TestCase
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

        $this->admin = User::create([
            'name' => 'Admin P3M Terpadu',
            'email' => 'admin.terpadu@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Peneliti Terpadu, M.T.',
            'email' => 'dosen.terpadu@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->reviewer = User::create([
            'name' => 'Prof. Penilai Terpadu, M.Sc.',
            'email' => 'reviewer.terpadu@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'reviewer',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    public function test_admin_unified_workspace_shows_both_fields_and_filters_by_field_and_file_type(): void
    {
        $lit = Proposal::create([
            'kode_usulan' => 'LIT-UNI-001',
            'jenis' => 'penelitian',
            'judul' => 'Riset Jalan Berkeselamatan Terpadu',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 15000000,
            'status' => 'diajukan',
            'file_proposal' => 'proposals/lit_uni.pdf',
        ]);

        $pkm = Proposal::create([
            'kode_usulan' => 'PKM-UNI-001',
            'jenis' => 'pengabdian',
            'judul' => 'Pendampingan Mitra Bengkel Terpadu',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 10000000,
            'status' => 'pelaksanaan',
            'file_proposal' => 'proposals/pkm_uni.pdf',
        ]);

        ProposalMonev::create([
            'proposal_id' => $pkm->id,
            'user_id' => $this->dosen->id,
            'capaian_penelitian' => '50%',
            'publikasi_ilmiah' => 'draft',
            'pemakalah_ilmiah' => 'belum',
            'hki' => 'belum',
            'teknologi_tepat_guna' => 'desain_alat',
            'produk_purwarupa' => 'prototipe_awal',
            'buku_ajar' => 'draf_naskah',
            'kegiatan_terlaksana' => 'Pelatihan di bengkel mitra.',
            'kesesuaian_waktu' => 'Sesuai jadwal.',
            'kesesuaian_metode' => 'Sesuai metode.',
            'kesesuaian_personalia' => 'Tim lengkap.',
            'kesesuaian_anggaran' => 'Serapan 50%.',
            'kesesuaian_sarpras' => 'Sarpras siap.',
            'kesesuaian_target' => 'Target tercapai.',
            'status_monev' => 'terkirim',
            'tanggal_monev' => now(),
        ]);

        // 1. Semua Bidang menampilkan keduanya + sidebar tunggal
        $resAll = $this->actingAs($this->admin)->get(route('admin.proposals.index'));
        $resAll->assertOk();
        $resAll->assertSee('Pengelolaan Usulan & Penugasan', false);
        $resAll->assertSee('Semua Bidang');
        $resAll->assertSee($lit->kode_usulan);
        $resAll->assertSee($pkm->kode_usulan);
        $resAll->assertDontSee('Usulan Penelitian');
        $resAll->assertDontSee('Usulan Pengabdian');

        // 2. Pengalih Bidang Penelitian
        $resLit = $this->actingAs($this->admin)->get(route('admin.proposals.index', ['jenis' => 'penelitian']));
        $resLit->assertOk();
        $resLit->assertSee($lit->kode_usulan);
        $resLit->assertDontSee($pkm->kode_usulan);

        // 3. Pengalih Bidang Pengabdian + Filter Berkas Monev
        $resPkmMonev = $this->actingAs($this->admin)->get(route('admin.proposals.index', [
            'jenis' => 'pengabdian',
            'berkas' => 'monev',
        ]));
        $resPkmMonev->assertOk();
        $resPkmMonev->assertSee($pkm->kode_usulan);
        $resPkmMonev->assertDontSee($lit->kode_usulan);
    }

    public function test_unassigned_tab_shows_waiting_age_and_reviewer_rejection_history(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'LIT-REJ-001',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Dengan Riwayat Penolakan Penilai',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 14000000,
            'status' => 'diajukan',
            'file_proposal' => 'proposals/lit_rej.pdf',
        ]);
        $proposal->created_at = now()->subDays(5);
        $proposal->save();

        ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $this->reviewer->id,
            'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            'status_review' => ProposalReview::STATUS_DITOLAK,
            'alasan_penolakan' => 'Memiliki hubungan riset bersama dengan ketua pengusul.',
            'ditolak_review_at' => now()->subDay(),
        ]);

        $res = $this->actingAs($this->admin)->get(route('admin.proposals.index', ['tab' => 'belum_ditugaskan']));
        $res->assertOk();
        $res->assertSee($proposal->kode_usulan);
        $res->assertSee('Menunggu 5 hari di antrean');
        $res->assertSee('Riwayat Penolakan Penilai');
        $res->assertSee($this->reviewer->name);
        $res->assertSee('Memiliki hubungan riset bersama dengan ketua pengusul.');
    }

    public function test_admin_can_assign_archive_restore_and_print_from_unified_workspace_routes(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PKM-FULL-001',
            'jenis' => 'pengabdian',
            'judul' => 'Pendampingan Bengkel Angkutan Kota',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan',
            'sumber_dana' => 'DIPA PKTJ',
            'total_anggaran' => 9000000,
            'status' => 'diajukan',
        ]);

        ProposalFinalReport::create([
            'proposal_id' => $proposal->id,
            'user_id' => $this->dosen->id,
            'total_realisasi_anggaran' => 9000000,
            'status_laporan' => 'diterima',
            'tanggal_penyerahan' => now(),
        ]);

        // 1. Tugaskan penilai via admin.proposals.assign-reviewer
        $this->actingAs($this->admin)
            ->post(route('admin.proposals.assign-reviewer', $proposal), [
                'reviewer_id' => $this->reviewer->id,
                'tahap_review' => ProposalReview::STAGE_PROPOSAL,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals('sedang_direview', $proposal->fresh()->status);

        // 2. Arsipkan via admin.proposals.archive
        $this->actingAs($this->admin)
            ->post(route('admin.proposals.archive', $proposal))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals('archive', $proposal->fresh()->status);

        // 3. Cetak rekapitulasi via admin.proposals.print
        $resPrint = $this->actingAs($this->admin)
            ->get(route('admin.proposals.print', $proposal));
        $resPrint->assertOk();
        $resPrint->assertSee($proposal->kode_usulan);

        // 4. Pulihkan dari arsip via admin.proposals.restore
        $this->actingAs($this->admin)
            ->post(route('admin.proposals.restore', $proposal))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals('pelaksanaan', $proposal->fresh()->status);
    }
}
