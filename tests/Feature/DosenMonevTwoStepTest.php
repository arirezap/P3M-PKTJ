<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalMonev;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenMonevTwoStepTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodi;

    private User $dosen;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4 RSTJ',
            'nama_prodi' => 'Rekayasa Sistem Transportasi Jalan',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Siti Peneliti PKTJ',
            'email' => 'siti.monev@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    private function createProposal(string $jenis = 'penelitian'): Proposal
    {
        static $seq = 1;
        $seq++;

        return Proposal::create([
            'kode_usulan' => ($jenis === 'pengabdian' ? 'PKM' : 'PR').'-2026-RSTJ-'.str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
            'jenis' => $jenis,
            'judul' => 'Kegiatan '.$jenis.' Keselamatan Transportasi '.$seq,
            'abstrak' => 'Ringkasan kegiatan '.$jenis,
            'kata_kunci' => 'keselamatan, jalan',
            'bidang_fokus' => 'Keselamatan Jalan',
            'topik_kegiatan' => 'Audit Jalan',
            'lokasi_kegiatan' => 'Kota Tegal',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => $jenis === 'pengabdian' ? 'PKM Terapan Berbasis Mitra' : 'Penelitian Terapan Vokasi',
            'total_anggaran' => 15000000,
            'status' => 'diterima',
        ]);
    }

    public function test_monev_form_renders_2_steps_uniformly_for_penelitian_and_pengabdian(): void
    {
        $riset = $this->createProposal('penelitian');
        $pkm = $this->createProposal('pengabdian');

        $resRiset = $this->actingAs($this->dosen)->get(route('dosen.monev.create', $riset));
        $resRiset->assertOk();
        $resRiset->assertSee('1. Verifikasi Identitas & Instrumen Monev');
        $resRiset->assertSee('2. Ringkasan & Kirim Monev');
        $resRiset->assertSee('Capaian Penelitian');
        $resRiset->assertSee('Kesesuaian Anggaran / Biaya Kegiatan');
        $resRiset->assertDontSee('Kesesuaiaan');
        $resRiset->assertDontSee('Tidak Setuju');

        $resPkm = $this->actingAs($this->dosen)->get(route('dosen.monev.create', $pkm));
        $resPkm->assertOk();
        $resPkm->assertSee('Instrumen Pemantauan dan Evaluasi (Monev) Pengabdian kepada Masyarakat');
        $resPkm->assertSee('Capaian Pengabdian kepada Masyarakat');
        $resPkm->assertSee('Uraikan kegiatan pengabdian masyarakat yang sudah dilaksanakan sampai dengan saat ini');
        $resPkm->assertDontSee('Tidak Setuju');
    }

    public function test_dosen_can_save_partial_monev_draft_without_checkbox_or_all_fields(): void
    {
        $pkm = $this->createProposal('pengabdian');

        $res = $this->actingAs($this->dosen)->post(route('dosen.monev.store', $pkm), [
            'action_type' => 'draft',
            'capaian_penelitian' => '25%',
            'kegiatan_terlaksana' => 'Baru tahap koordinasi awal dengan mitra desa.',
            'lokasi_kegiatan' => 'Desa Slawi Kulon',
        ]);

        $res->assertRedirect(route('dosen.monev.create', $pkm));
        $this->assertDatabaseHas('proposal_monevs', [
            'proposal_id' => $pkm->id,
            'capaian_penelitian' => '25%',
            'status_monev' => 'draft',
        ]);

        $pkm->refresh();
        $this->assertSame('diterima', $pkm->status);
        $this->assertSame('Desa Slawi Kulon', $pkm->lokasi_kegiatan);
    }

    public function test_submitting_monev_requires_checkbox_and_redirects_to_workspace_monev_tab(): void
    {
        $pkm = $this->createProposal('pengabdian');

        $payload = [
            'action_type' => 'terkirim',
            'capaian_penelitian' => '75%',
            'publikasi_ilmiah' => 'Submitted',
            'pemakalah_ilmiah' => 'Terdaftar',
            'hki' => 'Draf Dokumen',
            'teknologi_tepat_guna' => 'Uji Coba Lapangan',
            'produk_purwarupa' => 'Purwarupa Uji',
            'buku_ajar' => 'Draf Bahan Ajar',
            'kegiatan_terlaksana' => 'Pelatihan keselamatan jalan bagi masyarakat selesai 75%.',
            'kesesuaian_waktu' => 'Sesuai jadwal pelaksanaan.',
            'kesesuaian_metode' => 'Metode partisipatif sesuai rencana.',
            'kesesuaian_personalia' => 'Seluruh tim dan taruna hadir.',
            'kesesuaian_anggaran' => 'Serapan biaya 75% sesuai RAB.',
            'kesesuaian_sarpras' => 'Sarana mitra memadai.',
            'kesesuaian_target' => 'Target luaran berjalan sesuai rencana.',
        ];

        $this->actingAs($this->dosen)
            ->post(route('dosen.monev.store', $pkm), $payload)
            ->assertSessionHasErrors(['pernyataan_integritas']);

        $payload['pernyataan_integritas'] = '1';

        $okRes = $this->actingAs($this->dosen)->post(route('dosen.monev.store', $pkm), $payload);
        $okRes->assertRedirect(route('dosen.proposals.show', ['proposal' => $pkm, 'tab' => 'monev']));

        $this->assertDatabaseHas('proposal_monevs', [
            'proposal_id' => $pkm->id,
            'status_monev' => 'terkirim',
        ]);

        $pkm->refresh();
        $this->assertSame('pelaksanaan', $pkm->status);

        $monev = ProposalMonev::where('proposal_id', $pkm->id)->first();
        $this->assertNotNull($monev);
    }
}
