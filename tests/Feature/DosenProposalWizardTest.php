<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenProposalWizardTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodi;

    private User $dosen;

    private User $coAuthor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'D4 TRO',
            'nama_prodi' => 'Teknologi Rekayasa Otomotif',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Ir. Hendro Wibowo, M.T.',
            'email' => 'hendro.wizard@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'nidn_nip' => '0612048001',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->coAuthor = User::create([
            'name' => 'Sri Rahayu, S.T., M.T.',
            'email' => 'sri.rahayu@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'roles' => ['peneliti'],
            'nidn_nip' => '0621058802',
            'prodi_id' => $this->prodi->id,
            'keahlian' => 'Teknik Kendaraan',
            'status_aktif' => true,
        ]);
    }

    public function test_create_form_renders_5_steps_dosen_directory_and_checkbox_confirmation(): void
    {
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));

        $response->assertOk();
        $response->assertSee('1. Identitas Usulan & Skema Kegiatan');
        $response->assertSee('2. Anggota Tim Pengusul');
        $response->assertSee('3. Berkas Proposal & Luaran Target');
        $response->assertSee('4. Rencana Anggaran (RAB) & Jadwal Kegiatan');
        $response->assertSee('5. Mitra, Ringkasan & Kirim Proposal');
        $response->assertSee('Sri Rahayu, S.T., M.T.');
        $response->assertSee('0621058802');
        $response->assertSee('Pernyataan Pertanggungjawaban Pengusul');
        $response->assertSee('Simpan Draf');
        $response->assertSee('Kirim Proposal');
        $response->assertDontSee('Tidak Setuju (Belum Dapat Menyetujui Ketentuan)');
    }

    public function test_dosen_can_save_draft_from_any_step_with_minimal_fields(): void
    {
        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'jenis' => 'penelitian',
            'judul' => 'Draf Minimalis Langkah Satu',
            'action_type' => 'draft',
        ]);

        $proposal = Proposal::where('judul', 'Draf Minimalis Langkah Satu')->first();
        $this->assertNotNull($proposal);
        $this->assertSame('draft', $proposal->status);
        $this->assertFalse((bool) $proposal->persetujuan_konfirmasi);
        $this->assertSame($this->prodi->id, $proposal->prodi_id);
        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_dosen_can_update_draft_without_pdf_or_checkbox(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-090',
            'jenis' => 'penelitian',
            'judul' => 'Draf Awal',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'status' => 'draft',
        ]);

        $editPage = $this->actingAs($this->dosen)->get(route('dosen.proposals.edit', $proposal));
        $editPage->assertOk();
        $editPage->assertSee('Ubah Usulan Proposal: PR-2026-TRO-090');

        $updateRes = $this->actingAs($this->dosen)->put(route('dosen.proposals.update', $proposal), [
            'jenis' => 'penelitian',
            'judul' => 'Draf Diperbarui Tanpa Blokir',
            'action_type' => 'draft',
        ]);

        $updateRes->assertRedirect(route('dosen.proposals.show', $proposal));
        $proposal->refresh();
        $this->assertSame('Draf Diperbarui Tanpa Blokir', $proposal->judul);
        $this->assertSame('draft', $proposal->status);
    }

    public function test_submitting_proposal_requires_checkbox_and_calculates_rab_server_side(): void
    {
        Storage::fake('public');

        $failRes = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'jenis' => 'penelitian',
            'judul' => 'Kirim Tanpa Centang',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'action_type' => 'diajukan',
            'file_proposal' => UploadedFile::fake()->create('naskah.pdf', 500, 'application/pdf'),
        ]);

        $failRes->assertSessionHasErrors(['persetujuan_konfirmasi']);

        $okRes = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), [
            'jenis' => 'penelitian',
            'judul' => 'Proposal Lengkap Terkirim',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'action_type' => 'diajukan',
            'file_proposal' => UploadedFile::fake()->create('naskah.pdf', 500, 'application/pdf'),
            'persetujuan_konfirmasi' => '1',
            'budgets' => [
                [
                    'kategori_belanja' => 'bahan_habis_pakai',
                    'tahun_ke' => 1,
                    'uraian' => 'Sensor Uji',
                    'volume' => 4,
                    'satuan' => 'Unit',
                    'harga_satuan' => 1500000,
                    'total_harga' => 1, // sengaja dimanipulasi untuk memastikan server hitung ulang
                ],
            ],
        ]);

        $proposal = Proposal::where('judul', 'Proposal Lengkap Terkirim')->first();
        $this->assertNotNull($proposal);
        $this->assertSame('diajukan', $proposal->status);
        $this->assertTrue((bool) $proposal->persetujuan_konfirmasi);
        $this->assertEquals(6000000.00, (float) $proposal->total_anggaran);
        $okRes->assertRedirect(route('dosen.proposals.show', $proposal));
    }
}
