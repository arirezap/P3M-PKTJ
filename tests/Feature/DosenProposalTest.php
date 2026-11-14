<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosenProposalTest extends TestCase
{
    use RefreshDatabase;

    protected User $dosen;

    protected User $otherDosen;

    protected Prodi $prodi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode_prodi' => 'TRO',
            'nama_prodi' => 'Teknologi Rekayasa Otomotif',
            'jenjang' => 'D4',
        ]);

        $this->dosen = User::create([
            'name' => 'Dr. Ir. Hendro Wibowo, M.T.',
            'email' => 'dosen@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'nidn_nip' => '0612048001',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);

        $this->otherDosen = User::create([
            'name' => 'Budi Santoso, S.T., M.Sc.',
            'email' => 'budi@pktj.ac.id',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'nidn_nip' => '0615028501',
            'prodi_id' => $this->prodi->id,
            'status_aktif' => true,
        ]);
    }

    public function test_dosen_can_view_create_proposal_page(): void
    {
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));
        $response->assertStatus(200);
        $response->assertSee('Formulir Pendaftaran Proposal Usulan');
        $response->assertSee('Teknologi Rekayasa Otomotif');
    }

    public function test_dosen_can_save_draft_proposal_with_members_and_budgets(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Pengujian Efektivitas Sistem Sensor Rem Cerdas pada Kendaraan Vokasi',
            'abstrak' => 'Ringkasan pengujian sensor otomatis keselamatan transportasi...',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
            'members' => [
                [
                    'nama' => 'Budi Santoso, S.T., M.Sc.',
                    'peran' => 'dosen_anggota',
                    'nidn_nim' => '0615028501',
                    'tugas' => 'Analisis data lapangan',
                ],
                [
                    'nama' => 'Ahmad Taruna',
                    'peran' => 'mahasiswa',
                    'nidn_nim' => '2201001',
                    'tugas' => 'Membantu pengujian alat',
                ],
            ],
            'budgets' => [
                [
                    'kategori_belanja' => 'bahan_habis_pakai',
                    'uraian' => 'Kertas & Sensor Pengujian',
                    'volume' => 2,
                    'satuan' => 'Paket',
                    'harga_satuan' => 1500000,
                ],
                [
                    'kategori_belanja' => 'perjalanan_lapangan',
                    'uraian' => 'Survei Jalur Pantura',
                    'volume' => 1,
                    'satuan' => 'Hari',
                    'harga_satuan' => 2000000,
                ],
            ],
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $proposal = Proposal::first();
        $this->assertNotNull($proposal);
        $this->assertEquals('draft', $proposal->status);
        $this->assertEquals(5000000, $proposal->total_anggaran); // (2*1.5jt) + (1*2jt) = 5jt
        $this->assertCount(2, $proposal->members);
        $this->assertCount(2, $proposal->budgets);

        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_dosen_can_submit_proposal_with_pdf_file(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('proposal_riset.pdf', 1000, 'application/pdf');

        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Inovasi Detektor Titik Buta (Blind Spot) Berbasis Kecerdasan Buatan',
            'abstrak' => 'Studi eksperimental sensor jarak blind spot...',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'diajukan',
            'persetujuan_konfirmasi' => '1',
            'file_proposal' => $file,
            'budgets' => [
                [
                    'kategori_belanja' => 'bahan_habis_pakai',
                    'uraian' => 'Komponen Mikrokontroler',
                    'volume' => 1,
                    'satuan' => 'Paket',
                    'harga_satuan' => 3000000,
                ],
            ],
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $proposal = Proposal::first();
        $this->assertNotNull($proposal);
        $this->assertEquals('diajukan', $proposal->status);
        $this->assertNotNull($proposal->file_proposal);
        Storage::disk('public')->assertExists($proposal->file_proposal);

        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_dosen_can_view_own_proposal_detail_and_tracker(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-001',
            'jenis' => 'penelitian',
            'judul' => 'Riset Sistem Keselamatan Armada',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi',
            'status' => 'verifikasi_administrasi',
            'total_anggaran' => 10000000,
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));
        $response->assertStatus(200);
        $response->assertSee('PR-2026-TRO-001');
        $response->assertSee('Tahapan Alur Seleksi Proposal');
        $response->assertSee('Lolos Berkas Administrasi');
    }

    public function test_dosen_cannot_view_other_dosens_proposal(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-002',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Dosen Lain',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->otherDosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi',
            'status' => 'diajukan',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));
        $response->assertStatus(403);
    }

    public function test_dosen_can_submit_draft_proposal(): void
    {
        Storage::fake('public');
        $filePath = UploadedFile::fake()->create('proposal.pdf', 500, 'application/pdf')->store('proposals', 'public');

        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-003',
            'jenis' => 'penelitian',
            'judul' => 'Draf Usulan yang Mau Dikirim',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi',
            'status' => 'draft',
            'file_proposal' => $filePath,
        ]);

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.submit', $proposal));

        $proposal->refresh();
        $this->assertEquals('diajukan', $proposal->status);
        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_dosen_can_upload_revision_when_status_is_revisi(): void
    {
        Storage::fake('public');

        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-004',
            'jenis' => 'penelitian',
            'judul' => 'Usulan Memerlukan Revisi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan Vokasi',
            'status' => 'revisi',
            'catatan_admin' => 'Perbaiki rincian anggaran honorarium',
        ]);

        $revisionFile = UploadedFile::fake()->create('revisi_proposal.pdf', 600, 'application/pdf');

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.upload-revision', $proposal), [
            'file_revisi' => $revisionFile,
        ]);

        $proposal->refresh();
        $this->assertEquals('sedang_direview', $proposal->status);
        $this->assertNotNull($proposal->file_revisi);
        Storage::disk('public')->assertExists($proposal->file_revisi);

        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_dosen_can_save_and_update_extended_attributes_and_external_members(): void
    {
        Storage::fake('public');

        $partnerFile = UploadedFile::fake()->create('surat_mitra.pdf', 300, 'application/pdf');

        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Pengembangan Sistem Telematika dan Deteksi Blindspot Terpadu',
            'abstrak' => 'Penelitian ini mengembangkan algoritma deteksi dini blind spot...',
            'kata_kunci' => 'telematika, blindspot, keselamatan jalan',
            'bidang_fokus' => 'Keselamatan & Rekayasa Otomotif',
            'lama_kegiatan_tahun' => 2,
            'topik_kegiatan' => 'Deteksi Blindspot Angkutan Umum',
            'lokasi_kegiatan' => 'Koridor Pantura Kota Tegal',
            'bank_nama' => 'Bank Mandiri',
            'bank_rekening' => '137-00-1234567-8',
            'bank_pemilik' => 'Dr. Ir. Hendro Wibowo, M.T.',
            'nama_mitra' => 'Dinas Perhubungan Kota Tegal',
            'kontribusi_mitra' => 'Penyediaan 3 unit bus uji coba',
            'file_mitra' => $partnerFile,
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
            'members' => [
                [
                    'nama' => 'Dr. Bambang Sutrisno, M.Sc.',
                    'peran' => 'dosen_anggota',
                    'kategori_anggota' => 'eksternal',
                    'asal_instansi' => 'Institut Teknologi Bandung',
                    'negara' => 'Indonesia',
                    'nidn_nim' => '0011223344',
                    'tugas' => 'Reviewer algoritma sinyal telematika',
                ],
                [
                    'nama' => 'Taruna Gilang Ramadhan',
                    'peran' => 'mahasiswa',
                    'kategori_anggota' => 'taruna',
                    'asal_instansi' => 'Politeknik Keselamatan Transportasi Jalan',
                    'negara' => 'Indonesia',
                    'nidn_nim' => '2203001',
                    'tugas' => 'Pengambilan data sensor di bus',
                ],
            ],
            'budgets' => [
                [
                    'kategori_belanja' => 'bahan_habis_pakai',
                    'uraian' => 'Modul LiDAR Sensor dan Kabel Uji',
                    'volume' => 3,
                    'satuan' => 'Unit',
                    'harga_satuan' => 2500000,
                ],
            ],
        ];

        // 1. Simpan usulan dengan atribut lengkap
        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $proposal = Proposal::first();
        $this->assertNotNull($proposal);
        $this->assertEquals('telematika, blindspot, keselamatan jalan', $proposal->kata_kunci);
        $this->assertEquals('Keselamatan & Rekayasa Otomotif', $proposal->bidang_fokus);
        $this->assertEquals(2, $proposal->lama_kegiatan_tahun);
        $this->assertEquals('Bank Mandiri', $proposal->bank_nama);
        $this->assertEquals('Dinas Perhubungan Kota Tegal', $proposal->nama_mitra);
        $this->assertNotNull($proposal->file_mitra);
        Storage::disk('public')->assertExists($proposal->file_mitra);

        $this->assertCount(2, $proposal->members);
        $externalMember = $proposal->members()->where('kategori_anggota', 'eksternal')->first();
        $this->assertNotNull($externalMember);
        $this->assertEquals('Institut Teknologi Bandung', $externalMember->asal_instansi);

        // 2. Tampilkan halaman show dan periksa elemen render
        $showResponse = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Keselamatan &amp; Rekayasa Otomotif', false);
        $showResponse->assertSee('Bank Mandiri');
        $showResponse->assertSee('Dinas Perhubungan Kota Tegal');
        $showResponse->assertSee('Institut Teknologi Bandung');

        // 3. Update usulan
        $updatePayload = $payload;
        $updatePayload['judul'] = 'Judul Hasil Pembaruan Sistem Telematika';
        $updatePayload['bank_nama'] = 'Bank BRI';
        $updatePayload['lama_kegiatan_tahun'] = 3;

        $updateResponse = $this->actingAs($this->dosen)->put(route('dosen.proposals.update', $proposal), $updatePayload);
        $updateResponse->assertRedirect(route('dosen.proposals.show', $proposal));

        $proposal->refresh();
        $this->assertEquals('Judul Hasil Pembaruan Sistem Telematika', $proposal->judul);
        $this->assertEquals('Bank BRI', $proposal->bank_nama);
        $this->assertEquals(3, $proposal->lama_kegiatan_tahun);
    }

    public function test_dosen_can_create_proposal_with_complete_8_submenus_data(): void
    {
        Storage::fake('public');

        $pdfFile = UploadedFile::fake()->create('naskah_usulan.pdf', 500, 'application/pdf');
        $mitraFile = UploadedFile::fake()->create('surat_mitra.pdf', 300, 'application/pdf');

        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Pengembangan Sistem Sensor Cerdas Otomasi Rem Bus Vokasi',
            'abstrak' => 'Ringkasan komprehensif pengujian sistem sensor otomatis...',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'kata_kunci' => 'sensor, rem otomatis, vokasi transportasi',
            'bidang_fokus' => 'Keselamatan & Rekayasa Transportasi Jalan',
            'lama_kegiatan_tahun' => 2,
            'topik_kegiatan' => 'Pencegahan blind spot armada angkutan',
            'lokasi_kegiatan' => 'Jalur Uji Coba PKTJ Tegal',
            'bank_nama' => 'Bank BNI',
            'bank_rekening' => '9876543210',
            'bank_pemilik' => 'Dr. Ir. Hendro Wibowo, M.T.',
            'nama_berkas_proposal' => 'Proposal_Sensor_Rem_2026.pdf',
            'file_proposal' => $pdfFile,
            'nama_mitra' => 'PT Trans Transportasi Indonesia',
            'kontribusi_mitra' => 'Penyediaan armada pengujian lapangan',
            'dana_mitra' => 15000000,
            'dana_tambahan' => 5000000,
            'file_mitra' => $mitraFile,
            'action_type' => 'diajukan',
            'persetujuan_konfirmasi' => 1,
            'members' => [
                [
                    'nama' => 'Budi Santoso, S.T., M.Sc.',
                    'peran' => 'dosen_anggota',
                    'kategori_anggota' => 'internal',
                    'nidn_nim' => '0615028501',
                    'tugas' => 'Analisis data telematika',
                ],
                [
                    'nama' => 'Taruna Bintang',
                    'peran' => 'mahasiswa',
                    'kategori_anggota' => 'taruna',
                    'nidn_nim' => '2201099',
                    'tugas' => 'Pengujian instrumen sensor lapangan',
                ],
            ],
            'luaran_target' => [
                ['jenis' => 'Jurnal Nasional', 'keterangan' => 'Artikel terakreditasi Sinta 2'],
                ['jenis' => 'HKI', 'keterangan' => 'Hak Cipta program kontrol rem otomatis'],
            ],
            'budgets' => [
                [
                    'kategori_belanja' => 'bahan_habis_pakai',
                    'tahun_ke' => 1,
                    'uraian' => 'Modul Sensor Jarak & Mikrokontroler',
                    'volume' => 3,
                    'satuan' => 'Unit',
                    'harga_satuan' => 2000000,
                ],
                [
                    'kategori_belanja' => 'perjalanan_lapangan',
                    'tahun_ke' => 2,
                    'uraian' => 'Survei Uji Lapangan Armada',
                    'volume' => 2,
                    'satuan' => 'Hari',
                    'harga_satuan' => 2500000,
                ],
            ],
            'jadwal_kegiatan' => [
                [
                    'nama_kegiatan' => 'Tahap 1: Perakitan Sensor & Pengujian Lab',
                    'tahun' => 1,
                    'tanggal_mulai' => '2026-03-01',
                    'tanggal_selesai' => '2026-06-30',
                ],
                [
                    'nama_kegiatan' => 'Tahap 2: Pengujian Lapangan & Evaluasi Hasil',
                    'tahun' => 2,
                    'tanggal_mulai' => '2026-07-01',
                    'tanggal_selesai' => '2026-11-30',
                ],
            ],
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $proposal = Proposal::where('judul', $payload['judul'])->first();
        $this->assertNotNull($proposal);
        $this->assertEquals('diajukan', $proposal->status);
        $this->assertEquals(11000000, $proposal->total_anggaran); // (3*2jt) + (2*2.5jt) = 11jt
        $this->assertEquals('Proposal_Sensor_Rem_2026.pdf', $proposal->nama_berkas_proposal);
        $this->assertEquals(15000000, $proposal->dana_mitra);
        $this->assertEquals(5000000, $proposal->dana_tambahan);
        $this->assertTrue($proposal->persetujuan_konfirmasi);
        $this->assertCount(2, $proposal->luaran_target);
        $this->assertCount(2, $proposal->jadwal_kegiatan);
        $this->assertCount(2, $proposal->members);
        $this->assertCount(2, $proposal->budgets);

        $response->assertRedirect(route('dosen.proposals.show', $proposal));

        // Verifikasi tampilan detail proposal
        $showResponse = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Artikel terakreditasi Sinta 2');
        $showResponse->assertSee('Tahap 1: Perakitan Sensor');
        $showResponse->assertSee('1. Terkirim');
        $showResponse->assertSee('2. Proses Review');
    }

    public function test_dosen_dashboard_filters_by_tabs(): void
    {
        Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-101',
            'jenis' => 'penelitian',
            'judul' => 'Riset Keselamatan Kendaraan',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Penelitian Terapan',
            'status' => 'draft',
        ]);

        Proposal::create([
            'kode_usulan' => 'PKM-2026-TRO-102',
            'jenis' => 'pengabdian',
            'judul' => 'Pengabdian Sosialisasi Tertib Lalu Lintas',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'skema' => 'Pengabdian Kemitraan Masyarakat',
            'status' => 'diajukan',
        ]);

        // Tab Semua
        $resSemua = $this->actingAs($this->dosen)->get(route('dosen.dashboard', ['tab' => 'semua']));
        $resSemua->assertStatus(200);
        $resSemua->assertSee('Riset Keselamatan Kendaraan');
        $resSemua->assertSee('Pengabdian Sosialisasi Tertib Lalu Lintas');

        // Tab Penelitian
        $resPenelitian = $this->actingAs($this->dosen)->get(route('dosen.dashboard', ['tab' => 'penelitian']));
        $resPenelitian->assertStatus(200);
        $resPenelitian->assertSee('Riset Keselamatan Kendaraan');
        $resPenelitian->assertDontSee('Pengabdian Sosialisasi Tertib Lalu Lintas');

        // Tab Pengabdian
        $resPengabdian = $this->actingAs($this->dosen)->get(route('dosen.dashboard', ['tab' => 'pengabdian']));
        $resPengabdian->assertStatus(200);
        $resPengabdian->assertDontSee('Riset Keselamatan Kendaraan');
        $resPengabdian->assertSee('Pengabdian Sosialisasi Tertib Lalu Lintas');
    }

    public function test_dosen_can_view_all_10_identitas_usulan_fields_in_create_form(): void
    {
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 1');
        $response->assertSee('Identitas Usulan Kegiatan');
        $response->assertSee('a. Jenis Kegiatan');
        $response->assertSee('1) Penelitian');
        $response->assertSee('2) Pengabdian kepada Masyarakat (PKM)');
        $response->assertSee('b. Judul Usulan Kegiatan');
        $response->assertSee('c. Ringkasan Usulan Kegiatan (Maksimal 500 kata)');
        $response->assertSee('d. Kata Kunci');
        $response->assertSee('e. Bidang Fokus Prioritas');
        $response->assertSee('f. Lama Kegiatan (Pilihan dalam Tahun)');
        $response->assertSee('g. Topik Kegiatan');
        $response->assertSee('h. Lokasi Penelitian / Lokus Pelaksanaan');
        $response->assertSee('i. Usulan Biaya (Total Anggaran yang Diajukan)');
        $response->assertSee('j. Dana Rekening Penerima Hibah');
        $response->assertSee('Nama Bank');
        $response->assertSee('Nomor Rekening');
        $response->assertSee('Nama Rekening');
        $response->assertSee('Simpan Draf Usulan');
    }

    public function test_dosen_can_save_draft_from_identitas_usulan_with_proposed_budget(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Uji Sensor LiDAR untuk Peringatan Dini Tabrakan Depan pada Bus Kampus',
            'abstrak' => 'Penelitian ini berfokus pada pengujian performa sensor pendeteksi jarak...',
            'kata_kunci' => 'LiDAR, sensor jarak, keselamatan jalan',
            'bidang_fokus' => 'Keselamatan & Rekayasa Transportasi Jalan',
            'lama_kegiatan_tahun' => 2,
            'topik_kegiatan' => 'Deteksi Objek Blindspot Kendaraan Besar',
            'lokasi_kegiatan' => 'Laboratorium Otomotif PKTJ Margadana',
            'usulan_biaya' => 35000000,
            'bank_nama' => 'Bank BRI',
            'bank_rekening' => '0123-01-098765-50-2',
            'bank_pemilik' => 'Dr. Ir. Hendro Wibowo, M.T.',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('proposals', [
            'judul' => 'Uji Sensor LiDAR untuk Peringatan Dini Tabrakan Depan pada Bus Kampus',
            'jenis' => 'penelitian',
            'status' => 'draft',
            'lama_kegiatan_tahun' => 2,
            'topik_kegiatan' => 'Deteksi Objek Blindspot Kendaraan Besar',
            'lokasi_kegiatan' => 'Laboratorium Otomotif PKTJ Margadana',
            'total_anggaran' => 35000000,
            'bank_nama' => 'Bank BRI',
            'bank_rekening' => '0123-01-098765-50-2',
            'bank_pemilik' => 'Dr. Ir. Hendro Wibowo, M.T.',
        ]);
    }

    public function test_dosen_can_view_all_three_member_categories_in_create_and_edit_form(): void
    {
        // 1. Periksa halaman create
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));
        $response->assertStatus(200);
        $response->assertSee('Sub Menu 2');
        $response->assertSee('Anggota Tim Pengusul');
        $response->assertSee('1) Anggota Dosen Internal PKTJ');
        $response->assertSee('NIDN');
        $response->assertSee('NIP/NIK');
        $response->assertSee('Jabatan Fungsional');
        $response->assertSee('Prodi Homebase');
        $response->assertSee('2) Anggota Dosen Eksternal');
        $response->assertSee('Asal Instansi/Institusi');
        $response->assertSee('Fakultas/Prodi');
        $response->assertSee('Negara');
        $response->assertSee('3) Anggota Taruna / Mahasiswa PKTJ');
        $response->assertSee('Notar');
        $response->assertSee('Angkatan');

        // 2. Periksa halaman edit
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-999',
            'jenis' => 'penelitian',
            'judul' => 'Proposal Eksisting untuk Edit Anggota',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'status' => 'draft',
        ]);

        $responseEdit = $this->actingAs($this->dosen)->get(route('dosen.proposals.edit', $proposal));
        $responseEdit->assertStatus(200);
        $responseEdit->assertSee('Sub Menu 2');
        $responseEdit->assertSee('Anggota Tim Pengusul');
        $responseEdit->assertSee('1) Anggota Dosen Internal PKTJ');
        $responseEdit->assertSee('2) Anggota Dosen Eksternal');
        $responseEdit->assertSee('3) Anggota Taruna / Mahasiswa PKTJ');
    }

    public function test_dosen_can_save_draft_proposal_with_all_three_member_categories_and_detailed_fields(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Analisis Reduksi Emisi Gas Buang Bus Listrik Kampus',
            'abstrak' => 'Penelitian ini mengkaji efisiensi operasional dan emisi armada vokasi...',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
            'members' => [
                // 1) Anggota Dosen Internal PKTJ
                [
                    'kategori_anggota' => 'internal',
                    'peran' => 'dosen_anggota',
                    'nama' => 'Budi Santoso, S.T., M.Sc.',
                    'nidn_nim' => '0615028501',
                    'nip_nik' => '198502152010121002',
                    'jabatan_fungsional' => 'Lektor',
                    'prodi' => 'D4 TRO',
                    'status_anggota' => 'Dosen Internal PKTJ',
                    'asal_instansi' => 'Politeknik Keselamatan Transportasi Jalan',
                    'negara' => 'Indonesia',
                ],
                // 2) Anggota Dosen Eksternal
                [
                    'kategori_anggota' => 'eksternal',
                    'peran' => 'dosen_anggota',
                    'nama' => 'Prof. Dr. Ir. Haryo Danu, M.Eng.',
                    'nip_nik' => '197005121995121001',
                    'asal_instansi' => 'Institut Teknologi Bandung',
                    'fakultas_prodi' => 'Fakultas Teknik Mesin dan Dirgantara',
                    'negara' => 'Indonesia',
                    'status_anggota' => 'Dosen Eksternal',
                ],
                // 3) Anggota Taruna / Mahasiswa PKTJ
                [
                    'kategori_anggota' => 'taruna',
                    'peran' => 'mahasiswa',
                    'nama' => 'Rizky Pratama',
                    'nidn_nim' => '2201088',
                    'prodi' => 'D4 TRO',
                    'angkatan' => 'Angkatan 64',
                    'status_anggota' => 'Taruna PKTJ',
                    'asal_instansi' => 'Politeknik Keselamatan Transportasi Jalan',
                    'negara' => 'Indonesia',
                ],
            ],
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $proposal = Proposal::where('judul', 'Analisis Reduksi Emisi Gas Buang Bus Listrik Kampus')->first();
        $this->assertNotNull($proposal);
        $response->assertRedirect(route('dosen.proposals.show', $proposal));

        // Verifikasi ke database proposal_members
        $this->assertDatabaseHas('proposal_members', [
            'proposal_id' => $proposal->id,
            'kategori_anggota' => 'internal',
            'nama' => 'Budi Santoso, S.T., M.Sc.',
            'nidn_nim' => '0615028501',
            'nip_nik' => '198502152010121002',
            'jabatan_fungsional' => 'Lektor',
            'prodi' => 'D4 TRO',
            'status_anggota' => 'Dosen Internal PKTJ',
        ]);

        $this->assertDatabaseHas('proposal_members', [
            'proposal_id' => $proposal->id,
            'kategori_anggota' => 'eksternal',
            'nama' => 'Prof. Dr. Ir. Haryo Danu, M.Eng.',
            'nip_nik' => '197005121995121001',
            'asal_instansi' => 'Institut Teknologi Bandung',
            'fakultas_prodi' => 'Fakultas Teknik Mesin dan Dirgantara',
            'negara' => 'Indonesia',
        ]);

        $this->assertDatabaseHas('proposal_members', [
            'proposal_id' => $proposal->id,
            'kategori_anggota' => 'taruna',
            'nama' => 'Rizky Pratama',
            'nidn_nim' => '2201088',
            'prodi' => 'D4 TRO',
            'angkatan' => 'Angkatan 64',
            'status_anggota' => 'Taruna PKTJ',
        ]);
    }

    public function test_proposal_detail_displays_three_member_categories_cleanly(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-777',
            'jenis' => 'penelitian',
            'judul' => 'Inovasi Sistem Deteksi Pelanggaran Jalur Khusus Vokasi',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'status' => 'draft',
        ]);

        $proposal->members()->createMany([
            [
                'kategori_anggota' => 'internal',
                'peran' => 'dosen_anggota',
                'nama' => 'Budi Santoso, S.T., M.Sc.',
                'nidn_nim' => '0615028501',
                'nip_nik' => '198502152010121002',
                'jabatan_fungsional' => 'Asisten Ahli',
                'prodi' => 'D4 TRO',
                'status_anggota' => 'Dosen Internal PKTJ',
            ],
            [
                'kategori_anggota' => 'eksternal',
                'peran' => 'dosen_anggota',
                'nama' => 'Dr. Bambang Hermanto',
                'nip_nik' => '197508102000031001',
                'asal_instansi' => 'Universitas Indonesia',
                'fakultas_prodi' => 'FTUI',
                'negara' => 'Indonesia',
                'status_anggota' => 'Dosen Eksternal',
            ],
            [
                'kategori_anggota' => 'taruna',
                'peran' => 'mahasiswa',
                'nama' => 'Taruna Firman Syah',
                'nidn_nim' => '2201099',
                'prodi' => 'D4 TRO',
                'angkatan' => 'Angkatan 64',
                'status_anggota' => 'Taruna PKTJ',
            ],
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 2');
        $response->assertSee('1) Anggota Dosen Internal PKTJ');
        $response->assertSee('Budi Santoso, S.T., M.Sc.');
        $response->assertSee('0615028501');
        $response->assertSee('Asisten Ahli');
        $response->assertSee('2) Anggota Dosen Eksternal');
        $response->assertSee('Dr. Bambang Hermanto');
        $response->assertSee('Universitas Indonesia');
        $response->assertSee('FTUI');
        $response->assertSee('3) Anggota Taruna / Mahasiswa PKTJ');
        $response->assertSee('Taruna Firman Syah');
        $response->assertSee('2201099');
        $response->assertSee('Angkatan 64');
    }

    public function test_dosen_can_view_atribut_usulan_upload_file_proposal_trigger_and_form(): void
    {
        // 1. Periksa halaman create
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));
        $response->assertStatus(200);
        $response->assertSee('Sub Menu 3');
        $response->assertSee('Atribut Usulan');
        $response->assertSee('Upload File Proposal');
        $response->assertSee('Form Upload File Proposal');
        $response->assertSee('Keterangan Nama File');
        $response->assertSee('Pilih File Proposal');

        // 2. Periksa halaman edit
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-888',
            'jenis' => 'penelitian',
            'judul' => 'Uji Atribut Usulan Berkas',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'status' => 'draft',
        ]);

        $responseEdit = $this->actingAs($this->dosen)->get(route('dosen.proposals.edit', $proposal));
        $responseEdit->assertStatus(200);
        $responseEdit->assertSee('Sub Menu 3');
        $responseEdit->assertSee('Atribut Usulan');
        $responseEdit->assertSee('Upload File Proposal');
        $responseEdit->assertSee('Form Upload File Proposal');
        $responseEdit->assertSee('Keterangan Nama File');
    }

    public function test_dosen_can_save_draft_from_atribut_usulan_with_proposal_file(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('Naskah_Proposal_Sensor_Rem_2026.pdf', 1500, 'application/pdf');

        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Pengembangan Sensor Peringatan Dini Rem Otomotif Vokasi',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
            'nama_berkas_proposal' => 'Proposal_Sensor_Rem_Vokasi_2026.pdf',
            'file_proposal' => $file,
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $proposal = Proposal::where('judul', 'Pengembangan Sensor Peringatan Dini Rem Otomotif Vokasi')->first();
        $this->assertNotNull($proposal);
        $this->assertEquals('draft', $proposal->status);
        $this->assertEquals('Proposal_Sensor_Rem_Vokasi_2026.pdf', $proposal->nama_berkas_proposal);
        $this->assertNotNull($proposal->file_proposal);
        Storage::disk('public')->assertExists($proposal->file_proposal);

        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_dosen_can_update_proposal_file_and_keterangan_in_edit_form(): void
    {
        Storage::fake('public');

        $oldFile = UploadedFile::fake()->create('Old_Proposal.pdf', 1000, 'application/pdf');
        $oldPath = $oldFile->store('proposals', 'public');

        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-555',
            'jenis' => 'penelitian',
            'judul' => 'Proposal Sistem Kemudi Cerdas',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'status' => 'draft',
            'file_proposal' => $oldPath,
            'nama_berkas_proposal' => 'Old_Proposal.pdf',
        ]);

        $newFile = UploadedFile::fake()->create('New_Proposal_Revision.pdf', 2000, 'application/pdf');

        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Proposal Sistem Kemudi Cerdas Diperbarui',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
            'nama_berkas_proposal' => 'Proposal_Kemudi_Cerdas_Final.pdf',
            'file_proposal' => $newFile,
        ];

        $response = $this->actingAs($this->dosen)->put(route('dosen.proposals.update', $proposal), $payload);

        $proposal->refresh();
        $this->assertEquals('Proposal_Kemudi_Cerdas_Final.pdf', $proposal->nama_berkas_proposal);
        $this->assertNotEquals($oldPath, $proposal->file_proposal);
        Storage::disk('public')->assertExists($proposal->file_proposal);
        Storage::disk('public')->assertMissing($oldPath);

        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_proposal_detail_renders_atribut_usulan_file_info_cleanly(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('Proposal_Uji_Lokus_2026.pdf', 800, 'application/pdf');
        $filePath = $file->store('proposals', 'public');

        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-333',
            'jenis' => 'penelitian',
            'judul' => 'Uji Lokus Armada Bus Vokasi',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'status' => 'draft',
            'file_proposal' => $filePath,
            'nama_berkas_proposal' => 'Proposal_Uji_Lokus_2026.pdf',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 3');
        $response->assertSee('Atribut Usulan (Berkas Proposal)');
        $response->assertSee('Proposal_Uji_Lokus_2026.pdf');
        $response->assertSee('Unduh Naskah Proposal (PDF)');
    }

    public function test_dosen_can_view_luaran_target_with_default_scheme_outputs(): void
    {
        // 1. Periksa halaman create
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));
        $response->assertStatus(200);
        $response->assertSee('Sub Menu 4');
        $response->assertSee('Luaran & Target', false);
        $response->assertSee('a. No');
        $response->assertSee('b. Jenis Luaran');
        $response->assertSee('Jurnal Nasional');
        $response->assertSee('Jurnal Internasional');
        $response->assertSee('HKI');
        $response->assertSee('Produk/Jasa');
        $response->assertSee('Wajib Skema');
        $response->assertSee('Tambah Luaran');

        // 2. Periksa halaman edit
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-444',
            'jenis' => 'penelitian',
            'judul' => 'Uji Luaran Target',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'status' => 'draft',
        ]);

        $responseEdit = $this->actingAs($this->dosen)->get(route('dosen.proposals.edit', $proposal));
        $responseEdit->assertStatus(200);
        $responseEdit->assertSee('Sub Menu 4');
        $responseEdit->assertSee('Luaran & Target', false);
        $responseEdit->assertSee('a. No');
        $responseEdit->assertSee('b. Jenis Luaran');
    }

    public function test_dosen_can_add_custom_luaran_from_four_standard_types(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Riset Rancang Bangun Sensor Kemudi Otonom Vokasi',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
            'luaran_target' => [
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Artikel terakreditasi Sinta 2',
                    'kategori_status' => 'wajib',
                ],
                [
                    'jenis' => 'HKI',
                    'keterangan' => 'Hak Cipta Perangkat Lunak Sensor',
                    'kategori_status' => 'wajib',
                ],
                [
                    'jenis' => 'Jurnal Internasional',
                    'keterangan' => 'Jurnal internasional bereputasi Scopus Q3',
                    'kategori_status' => 'tambahan',
                ],
                [
                    'jenis' => 'Produk/Jasa',
                    'keterangan' => 'Purwarupa modul sensor teruji di lapangan',
                    'kategori_status' => 'tambahan',
                ],
            ],
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $proposal = Proposal::where('judul', 'Riset Rancang Bangun Sensor Kemudi Otonom Vokasi')->first();
        $this->assertNotNull($proposal);
        $this->assertCount(4, $proposal->luaran_target);
        $this->assertEquals('Jurnal Nasional', $proposal->luaran_target[0]['jenis']);
        $this->assertEquals('HKI', $proposal->luaran_target[1]['jenis']);
        $this->assertEquals('Jurnal Internasional', $proposal->luaran_target[2]['jenis']);
        $this->assertEquals('Produk/Jasa', $proposal->luaran_target[3]['jenis']);

        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_proposal_detail_renders_sub_menu_4_luaran_target_table(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-222',
            'jenis' => 'penelitian',
            'judul' => 'Inovasi Lampu Peringatan Zebra Cross Pintar',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'status' => 'draft',
            'luaran_target' => [
                [
                    'jenis' => 'Jurnal Nasional',
                    'keterangan' => 'Publikasi Sinta 2 Jurnal Transportasi Darat',
                    'kategori_status' => 'wajib',
                ],
                [
                    'jenis' => 'Produk/Jasa',
                    'keterangan' => 'Purwarupa Lampu Cerdas Zebra Cross TRL 6',
                    'kategori_status' => 'tambahan',
                ],
            ],
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 4');
        $response->assertSee('Luaran & Target yang Direncanakan', false);
        $response->assertSee('a. No');
        $response->assertSee('b. Jenis Luaran');
        $response->assertSee('Jurnal Nasional');
        $response->assertSee('Publikasi Sinta 2 Jurnal Transportasi Darat');
        $response->assertSee('Produk/Jasa');
        $response->assertSee('Purwarupa Lampu Cerdas Zebra Cross TRL 6');
    }

    public function test_dosen_can_view_sub_menu_5_rencana_anggaran_table_and_modal_inputs(): void
    {
        // 1. Periksa halaman create proposal
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));
        $response->assertStatus(200);
        $response->assertSee('Sub Menu 5');
        $response->assertSee('5. Rencana Anggaran');
        $response->assertSee('Tambah Rencana Anggaran');
        $response->assertSee('Jenis Pembelanjaan');
        $response->assertSee('Tahun Ke-');
        $response->assertSee('Nama Item');
        $response->assertSee('Detail Item');
        $response->assertSee('Biaya Satuan');
        $response->assertSee('Total');
        $response->assertSee('Form Input Rencana Anggaran');
        $response->assertSee('Urutan Tahun Anggaran Berlaku');
        $response->assertSee('Jenis Anggaran / Pembelanjaan');
        $response->assertSee('Penggunaan');

        // 2. Periksa halaman edit proposal
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-555',
            'jenis' => 'penelitian',
            'judul' => 'Uji Sub Menu 5 Rencana Anggaran',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'status' => 'draft',
        ]);

        $responseEdit = $this->actingAs($this->dosen)->get(route('dosen.proposals.edit', $proposal));
        $responseEdit->assertStatus(200);
        $responseEdit->assertSee('Sub Menu 5');
        $responseEdit->assertSee('5. Rencana Anggaran');
        $responseEdit->assertSee('Tambah Rencana Anggaran');
        $responseEdit->assertSee('Jenis Pembelanjaan');
        $responseEdit->assertSee('Detail Item');
    }

    public function test_dosen_can_create_proposal_with_detailed_rab_four_categories_and_totals(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Riset Perancangan Sistem Monitoring Kecepatan Bus Vokasi',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi',
            'tahun_anggaran' => 2026,
            'lama_kegiatan_tahun' => 2,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
            'budgets' => [
                [
                    'kategori_belanja' => 'honorarium',
                    'tahun_ke' => 1,
                    'penggunaan' => 'Honorarium tim teknisi instrumentasi sensor',
                    'uraian' => 'Honor Teknisi Pengujian',
                    'detail_item' => '2 Orang x 20 Jam',
                    'volume' => 2,
                    'satuan' => 'Orang-Bulan',
                    'harga_satuan' => 1500000,
                    'total_harga' => 3000000,
                ],
                [
                    'kategori_belanja' => 'bahan_habis_pakai',
                    'tahun_ke' => 1,
                    'penggunaan' => 'Komponen elektronika sensor kecepatan GPS',
                    'uraian' => 'Modul Mikrokontroler & Antena GPS',
                    'detail_item' => '5 Unit Modul',
                    'volume' => 5,
                    'satuan' => 'Unit',
                    'harga_satuan' => 600000,
                    'total_harga' => 3000000,
                ],
                [
                    'kategori_belanja' => 'perjalanan_lapangan',
                    'tahun_ke' => 2,
                    'penggunaan' => 'Uji jalan raya trayek Tegal - Semarang',
                    'uraian' => 'Biaya Transportasi & Uji Jalan Armada',
                    'detail_item' => '3 Hari Operasional',
                    'volume' => 3,
                    'satuan' => 'Hari',
                    'harga_satuan' => 1000000,
                    'total_harga' => 3000000,
                ],
                [
                    'kategori_belanja' => 'sewa_alat',
                    'tahun_ke' => 2,
                    'penggunaan' => 'Peralatan kalibrasi data logger laboratorium',
                    'uraian' => 'Sewa Peralatan Kalibrasi Speedometer',
                    'detail_item' => '1 Paket 2 Hari',
                    'volume' => 1,
                    'satuan' => 'Paket',
                    'harga_satuan' => 2500000,
                    'total_harga' => 2500000,
                ],
            ],
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $proposal = Proposal::where('judul', 'Riset Perancangan Sistem Monitoring Kecepatan Bus Vokasi')->first();
        $this->assertNotNull($proposal);
        $this->assertEquals(11500000, $proposal->total_anggaran); // 3jt + 3jt + 3jt + 2.5jt = 11.5jt
        $this->assertCount(4, $proposal->budgets);

        // Verifikasi item honorarium
        $honor = $proposal->budgets->where('kategori_belanja', 'honorarium')->first();
        $this->assertNotNull($honor);
        $this->assertEquals(1, $honor->tahun_ke);
        $this->assertEquals('Honor Teknisi Pengujian', $honor->uraian);
        $this->assertEquals('Honorarium tim teknisi instrumentasi sensor', $honor->penggunaan);
        $this->assertEquals('2 Orang x 20 Jam', $honor->detail_item);
        $this->assertEquals(3000000, $honor->total_harga);

        // Verifikasi item sewa alat tahun ke-2
        $sewa = $proposal->budgets->where('kategori_belanja', 'sewa_alat')->first();
        $this->assertNotNull($sewa);
        $this->assertEquals(2, $sewa->tahun_ke);
        $this->assertEquals('Sewa Peralatan Kalibrasi Speedometer', $sewa->uraian);
        $this->assertEquals('Peralatan kalibrasi data logger laboratorium', $sewa->penggunaan);
        $this->assertEquals(2500000, $sewa->total_harga);

        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_proposal_detail_renders_sub_menu_5_rencana_anggaran_table(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-333',
            'jenis' => 'penelitian',
            'judul' => 'Riset Algoritma Pengereman Otomatis Ramah Vokasi',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'total_anggaran' => 7500000,
            'status' => 'draft',
        ]);

        $proposal->budgets()->create([
            'kategori_belanja' => 'honorarium',
            'tahun_ke' => 1,
            'uraian' => 'Honorarium Analis Data',
            'penggunaan' => 'Pengolahan data telemetri pengereman',
            'detail_item' => '1 Orang x 1 Bulan',
            'volume' => 1,
            'satuan' => 'Bulan',
            'harga_satuan' => 3500000,
            'total_harga' => 3500000,
        ]);

        $proposal->budgets()->create([
            'kategori_belanja' => 'bahan_habis_pakai',
            'tahun_ke' => 1,
            'uraian' => 'Kanvas Rem & Fluida Hidrolik Uji',
            'penggunaan' => 'Bahan pengujian gesekan pengereman',
            'detail_item' => '4 Set Kanvas Rem',
            'volume' => 4,
            'satuan' => 'Set',
            'harga_satuan' => 1000000,
            'total_harga' => 4000000,
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 5: Rencana Anggaran (RAB)');
        $response->assertSee('Jenis Pembelanjaan');
        $response->assertSee('Tahun Ke-');
        $response->assertSee('Nama Item & Penggunaan', false);
        $response->assertSee('Detail Item');
        $response->assertSee('Biaya Satuan');
        $response->assertSee('Total');
        $response->assertSee('Honorarium');
        $response->assertSee('Honorarium Analis Data');
        $response->assertSee('Pengolahan data telemetri pengereman');
        $response->assertSee('Bahan Habis Pakai');
        $response->assertSee('Kanvas Rem & Fluida Hidrolik Uji');
        $response->assertSee('1. Honorarium');
        $response->assertSee('2. Bahan Habis Pakai');
        $response->assertSee('3. Biaya Perjalanan');
        $response->assertSee('4. Biaya Sewa');
    }

    public function test_dosen_can_view_sub_menu_6_jadwal_kegiatan_form_and_modal(): void
    {
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 6');
        $response->assertSee('6. Jadwal Kegiatan');
        $response->assertSee('Tambah Jadwal Kegiatan');
        $response->assertSee('Form Input Jadwal Kegiatan');
        $response->assertSee('1. Urutan Tahun / Tahun ke berapa');
        $response->assertSee('2. Nama Kegiatan');
        $response->assertSee('3. Tanggal Mulai');
        $response->assertSee('4. Tanggal Selesai');
        $response->assertSee('Simpan ke Jadwal Kegiatan');
    }

    public function test_dosen_can_save_proposal_with_valid_jadwal_kegiatan(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Riset Evaluasi Jalur Logistik Pantura Berbasis IoT Vokasi',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
            'jadwal_kegiatan' => [
                [
                    'tahun' => 1,
                    'nama_kegiatan' => 'Tahap 1: Pengambilan Data Lapangan dan Observasi Sensor',
                    'tanggal_mulai' => '2026-03-01',
                    'tanggal_selesai' => '2026-05-31',
                ],
                [
                    'tahun' => 1,
                    'nama_kegiatan' => 'Tahap 2: Pengujian Laboratorium dan Analisis Hasil',
                    'tanggal_mulai' => '2026-06-01',
                    'tanggal_selesai' => '2026-08-31',
                ],
            ],
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $proposal = Proposal::where('judul', 'Riset Evaluasi Jalur Logistik Pantura Berbasis IoT Vokasi')->first();
        $this->assertNotNull($proposal);
        $this->assertIsArray($proposal->jadwal_kegiatan);
        $this->assertCount(2, $proposal->jadwal_kegiatan);
        $this->assertEquals(1, $proposal->jadwal_kegiatan[0]['tahun']);
        $this->assertEquals('Tahap 1: Pengambilan Data Lapangan dan Observasi Sensor', $proposal->jadwal_kegiatan[0]['nama_kegiatan']);
        $this->assertEquals('2026-03-01', $proposal->jadwal_kegiatan[0]['tanggal_mulai']);
        $this->assertEquals('2026-05-31', $proposal->jadwal_kegiatan[0]['tanggal_selesai']);

        $response->assertRedirect(route('dosen.proposals.show', $proposal));
    }

    public function test_dosen_cannot_save_proposal_with_invalid_jadwal_dates(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Riset Sistem Deteksi Kelelahan Pengemudi Angkutan Vokasi',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Terapan Vokasi Keselamatan Transportasi',
            'tahun_anggaran' => 2026,
            'sumber_dana' => 'DIPA PKTJ',
            'action_type' => 'draft',
            'jadwal_kegiatan' => [
                [
                    'tahun' => 1,
                    'nama_kegiatan' => 'Pengujian Lapangan Sensor Kelelahan',
                    'tanggal_mulai' => '2026-08-01',
                    'tanggal_selesai' => '2026-07-01', // Invalid: tanggal selesai lebih awal dari tanggal mulai
                ],
            ],
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $response->assertSessionHasErrors(['jadwal_kegiatan.0.tanggal_selesai']);
        $this->assertDatabaseMissing('proposals', [
            'judul' => 'Riset Sistem Deteksi Kelelahan Pengemudi Angkutan Vokasi',
        ]);
    }

    public function test_proposal_detail_renders_sub_menu_6_jadwal_kegiatan_table(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-888',
            'jenis' => 'penelitian',
            'judul' => 'Riset Performa Rem Otomatis Kendaraan Angkutan Barang Vokasi',
            'skema' => 'Penelitian Terapan Vokasi',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'total_anggaran' => 10000000,
            'status' => 'draft',
            'jadwal_kegiatan' => [
                [
                    'tahun' => 1,
                    'nama_kegiatan' => 'Persiapan Alat dan Pengukuran Dimensi Sensor',
                    'tanggal_mulai' => '2026-02-01',
                    'tanggal_selesai' => '2026-03-31',
                ],
                [
                    'tahun' => 2,
                    'nama_kegiatan' => 'Pengujian Dinamis di Fasilitas Proving Ground PKTJ',
                    'tanggal_mulai' => '2026-04-01',
                    'tanggal_selesai' => '2026-06-30',
                ],
            ],
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 6');
        $response->assertSee('Jadwal Pelaksanaan Kegiatan');
        $response->assertSee('Nama Kegiatan');
        $response->assertSee('Urutan Tahun');
        $response->assertSee('Tanggal Mulai');
        $response->assertSee('Tanggal Selesai');
        $response->assertSee('Persiapan Alat dan Pengukuran Dimensi Sensor');
        $response->assertSee('Tahun ke-1');
        $response->assertSee('01/02/2026');
        $response->assertSee('31/03/2026');
        $response->assertSee('Pengujian Dinamis di Fasilitas Proving Ground PKTJ');
        $response->assertSee('Tahun ke-2');
        $response->assertSee('01/04/2026');
        $response->assertSee('30/06/2026');
    }

    public function test_dosen_can_view_sub_menu_7_kelengkapan_lain_fields_and_toggle(): void
    {
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 7');
        $response->assertSee('Kelengkapan Lain');
        $response->assertSee('Ketentuan Kewajiban Mitra pada Skema Usulan');
        $response->assertSee('Tidak Mewajibkan Mitra (Skema Mandiri)');
        $response->assertSee('Wajib Menyertakan Mitra');
        $response->assertSee('Nama Mitra Kerjasama');
        $response->assertSee('Bentuk Kontribusi Partisipasi Mitra');
        $response->assertSee('Dana Mitra (Dari Luar Rp)');
        $response->assertSee('Dana Tambahan (Pendamping Rp)');
        $response->assertSee('Dokumen Pendukung / Surat Kesediaan Mitra');
    }

    public function test_dosen_can_save_draft_proposal_with_optional_mitra(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Pengembangan Sistem Telemetri Kendaraan Uji PKTJ',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'action_type' => 'draft',
            'mitra_wajib' => '0',
            'nama_mitra' => 'PT Kendaraan Listrik Mandiri',
            'kontribusi_mitra' => 'Penyediaan unit uji coba',
            'dana_mitra' => 15000000,
            'dana_tambahan' => 5000000,
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('proposals', [
            'judul' => 'Pengembangan Sistem Telemetri Kendaraan Uji PKTJ',
            'status' => 'draft',
            'mitra_wajib' => false,
            'nama_mitra' => 'PT Kendaraan Listrik Mandiri',
            'dana_mitra' => 15000000,
            'dana_tambahan' => 5000000,
        ]);
    }

    public function test_dosen_can_save_draft_when_mitra_wajib_is_true_even_with_incomplete_mitra_fields(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Draf Riset Kemitraan Menunggu Konfirmasi Mitra',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Kerjasama Industri Otomotif',
            'tahun_anggaran' => 2026,
            'action_type' => 'draft',
            'mitra_wajib' => '1',
            // Tanpa nama_mitra, dana_mitra, dan file_mitra
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('proposals', [
            'judul' => 'Draf Riset Kemitraan Menunggu Konfirmasi Mitra',
            'status' => 'draft',
            'mitra_wajib' => true,
        ]);
    }

    public function test_dosen_cannot_submit_when_mitra_wajib_is_true_and_mitra_fields_missing(): void
    {
        Storage::fake('public');

        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Pengujian Standar Rem Cerdas dengan Kemitraan',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Kerjasama Industri Otomotif',
            'tahun_anggaran' => 2026,
            'action_type' => 'diajukan',
            'persetujuan_konfirmasi' => '1',
            'mitra_wajib' => '1',
            'file_proposal' => UploadedFile::fake()->create('proposal.pdf', 500, 'application/pdf'),
            // Tanpa nama_mitra, dana_mitra, dan file_mitra
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $response->assertSessionHasErrors(['nama_mitra', 'dana_mitra', 'file_mitra']);
    }

    public function test_dosen_can_submit_proposal_when_mitra_wajib_is_true_and_all_mitra_data_provided(): void
    {
        Storage::fake('public');

        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Pengujian Standar Rem Cerdas Berbasis Kemitraan Industri',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Kerjasama Industri Otomotif',
            'tahun_anggaran' => 2026,
            'action_type' => 'diajukan',
            'persetujuan_konfirmasi' => '1',
            'mitra_wajib' => '1',
            'nama_mitra' => 'PT Industri Transportasi Vokasi',
            'kontribusi_mitra' => 'Bantuan teknis dan penyediaan peralatan sensor',
            'dana_mitra' => 20000000,
            'dana_tambahan' => 5000000,
            'file_mitra' => UploadedFile::fake()->create('kesediaan_mitra.pdf', 300, 'application/pdf'),
            'file_proposal' => UploadedFile::fake()->create('proposal_lengkap.pdf', 800, 'application/pdf'),
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('proposals', [
            'judul' => 'Pengujian Standar Rem Cerdas Berbasis Kemitraan Industri',
            'status' => 'diajukan',
            'mitra_wajib' => true,
            'nama_mitra' => 'PT Industri Transportasi Vokasi',
            'dana_mitra' => 20000000,
            'dana_tambahan' => 5000000,
        ]);
    }

    public function test_proposal_detail_renders_sub_menu_7_kelengkapan_lain_section(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-099',
            'jenis' => 'penelitian',
            'judul' => 'Riset Bersama Karoseri Keselamatan Bus Antarkota',
            'skema' => 'Penelitian Kerjasama Industri Otomotif',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'total_anggaran' => 50000000,
            'status' => 'draft',
            'mitra_wajib' => true,
            'nama_mitra' => 'PT Karoseri Otomotif Unggul',
            'kontribusi_mitra' => 'Penyediaan sasis bus dan pengujian roll-over',
            'dana_mitra' => 25000000,
            'dana_tambahan' => 10000000,
            'file_mitra' => 'proposals_mitra/sample_mitra.pdf',
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 7');
        $response->assertSee('Kelengkapan Lain (Mitra & Dokumen Pendukung)', false);
        $response->assertSee('Skema Wajib Mitra');
        $response->assertSee('PT Karoseri Otomotif Unggul');
        $response->assertSee('Penyediaan sasis bus dan pengujian roll-over');
        $response->assertSee('Rp 25.000.000');
        $response->assertSee('Rp 10.000.000');
        $response->assertSee('Unduh Surat Kesediaan Mitra (PDF)');
    }

    public function test_dosen_can_view_sub_menu_8_konfirmasi_section_and_rekapitulasi(): void
    {
        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.create'));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 8');
        $response->assertSee('8. Konfirmasi');
        $response->assertSee('Isian terakhir pada pengusulan proposal adalah Konfirmasi.');
        $response->assertSee('Rekapitulasi Pra-Pengiriman Usulan Kegiatan');
        $response->assertSee('Pernyataan Persetujuan &amp; Konfirmasi Pengusulan', false);
        $response->assertSee('Setuju (Menyetujui Ketentuan Pengusulan P3M PKTJ)');
        $response->assertSee('Tidak Setuju (Belum Dapat Menyetujui Ketentuan)');
        $response->assertSee('Simpan sebagai Draf Usulan');
        $response->assertSee('Kirimkan Usulan ke P3M PKTJ');
    }

    public function test_dosen_can_save_draft_when_selecting_tidak_setuju(): void
    {
        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Draf Usulan Belum Menyetujui Klausul P3M',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'action_type' => 'draft',
            'persetujuan_konfirmasi' => '0',
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('proposals', [
            'judul' => 'Draf Usulan Belum Menyetujui Klausul P3M',
            'status' => 'draft',
            'persetujuan_konfirmasi' => false,
        ]);
    }

    public function test_dosen_cannot_submit_proposal_when_selecting_tidak_setuju(): void
    {
        Storage::fake('public');

        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Pengajuan Final Tanpa Persetujuan',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'action_type' => 'diajukan',
            'file_proposal' => UploadedFile::fake()->create('proposal.pdf', 500, 'application/pdf'),
            'persetujuan_konfirmasi' => '0',
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $response->assertSessionHasErrors(['persetujuan_konfirmasi']);
    }

    public function test_dosen_can_submit_proposal_when_selecting_setuju(): void
    {
        Storage::fake('public');

        $payload = [
            'jenis' => 'penelitian',
            'judul' => 'Pengajuan Final Berhasil dengan Persetujuan Penuh',
            'prodi_id' => $this->prodi->id,
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'tahun_anggaran' => 2026,
            'action_type' => 'diajukan',
            'file_proposal' => UploadedFile::fake()->create('proposal_final.pdf', 800, 'application/pdf'),
            'persetujuan_konfirmasi' => '1',
        ];

        $response = $this->actingAs($this->dosen)->post(route('dosen.proposals.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('proposals', [
            'judul' => 'Pengajuan Final Berhasil dengan Persetujuan Penuh',
            'status' => 'diajukan',
            'persetujuan_konfirmasi' => true,
        ]);
    }

    public function test_proposal_detail_renders_sub_menu_8_konfirmasi_status(): void
    {
        $proposal = Proposal::create([
            'kode_usulan' => 'PR-2026-TRO-100',
            'jenis' => 'penelitian',
            'judul' => 'Riset Sistem Keselamatan Transportasi Cerdas Vokasi',
            'skema' => 'Penelitian Dosen Pemula (PDP)',
            'prodi_id' => $this->prodi->id,
            'user_id' => $this->dosen->id,
            'tahun_anggaran' => 2026,
            'total_anggaran' => 20000000,
            'status' => 'diajukan',
            'persetujuan_konfirmasi' => true,
        ]);

        $response = $this->actingAs($this->dosen)->get(route('dosen.proposals.show', $proposal));

        $response->assertStatus(200);
        $response->assertSee('Sub Menu 8');
        $response->assertSee('Konfirmasi &amp; Status Pengusulan', false);
        $response->assertSee('Telah Disetujui Pengusul');
        $response->assertSee('Terkirim ke P3M PKTJ (Menunggu Verifikasi)');
    }
}
