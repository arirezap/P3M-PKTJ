<?php

namespace Database\Seeders;

use App\Models\Prodi;
use App\Models\Research;
use App\Models\User;
use App\Support\LecturerCanonicalizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Research2025Seeder extends Seeder
{
    /**
     * Jalankan seeder data master penelitian multi-tahun (2025-2027) dari berkas Excel sah P3M PKTJ.
     */
    public function run(): void
    {
        $masterJsonPath = database_path('seeders/research_master_data.json');
        $fallbackJsonPath = database_path('seeders/research_2025_data.json');

        if (! File::exists($masterJsonPath) && ! File::exists($fallbackJsonPath)) {
            $this->command?->error('Berkas data penelitian master tidak ditemukan.');

            return;
        }

        $items = File::exists($masterJsonPath)
            ? json_decode(File::get($masterJsonPath), true)
            : json_decode(File::get($fallbackJsonPath), true);

        if (empty($items)) {
            $this->command?->error('Data penelitian master kosong.');

            return;
        }

        // Peta data pendukung (abstrak dan nama file laporan) dari dataset awal 2025
        $abstrakMap = [];
        $berkasMap = [];
        if (File::exists($fallbackJsonPath)) {
            $orig2025 = json_decode(File::get($fallbackJsonPath), true);
            foreach ($orig2025 as $o) {
                $norm = $this->normalizeString($o['judul']);
                $abstrakMap[$norm] = $o['abstrak'] ?? null;
                $berkasMap[$norm] = $o['berkas_laporan'] ?? null;
            }
        }

        $prodis = Prodi::all()->keyBy('kode_prodi');

        // 1. Bersihkan data penelitian master atau 2025 sebelumnya
        Research::where('tahun', 2025)->delete();
        Research::whereNotNull('kode_penelitian')->delete();

        // 2. Masukkan 56 data penelitian riil dari master Excel P3M PKTJ
        $defaultPasswordHash = Hash::make('password');
        $importedCount = 0;

        foreach ($items as $idx => $item) {
            $rawKetua = trim($item['ketua_peneliti'] ?? ($item['ketua'] ?? 'Tim Peneliti PKTJ'));
            $canonical = LecturerCanonicalizer::resolve($rawKetua);

            $ketua = $canonical ? $canonical['name'] : $rawKetua;
            $email = $canonical ? $canonical['email'] : Str::slug($ketua, '.').'@pktj.ac.id';
            $prodiCode = $canonical ? $canonical['prodi'] : ($item['prodi_code'] ?? 'RSTJ');
            $prodi = $prodis->get($prodiCode) ?? $prodis->first();

            $user = User::where('email', $email)->first();
            if (! $user) {
                $user = User::create([
                    'name' => $ketua,
                    'email' => $email,
                    'password' => $defaultPasswordHash,
                    'role' => 'dosen',
                    'roles' => ['dosen'],
                    'prodi_id' => $prodi?->id,
                    'nidn_nip' => $canonical['nidn'] ?? '06'.str_pad((string) (100000 + $idx + 1), 8, '0', STR_PAD_LEFT),
                    'keahlian' => $canonical['keahlian'] ?? 'Keselamatan Transportasi Jalan & Rekayasa Vokasi',
                    'status_aktif' => true,
                ]);
            }

            $normTitle = $this->normalizeString($item['judul']);
            $abstrak = $item['abstrak'] ?? ($abstrakMap[$normTitle] ?? ('Kegiatan penelitian terapan vokasi program studi '.$prodiCode.' bidang keselamatan transportasi jalan PKTJ.'));
            $berkas = $item['berkas_laporan'] ?? ($berkasMap[$normTitle] ?? ('Laporan Penelitian '.$ketua.'.pdf'));
            $statusVal = strtolower((string) ($item['status'] ?? '')) === 'selesai' ? 'Selesai' : 'Berjalan';

            Research::create([
                'kode_penelitian' => $item['kode_penelitian'] ?? null,
                'judul' => $item['judul'],
                'abstrak' => $abstrak,
                'prodi_id' => $prodi?->id,
                'user_id' => $user->id,
                'ketua_peneliti' => $ketua,
                'anggota' => $item['anggota'] ?: null,
                'tahun' => (string) ($item['tahun'] ?? 2025),
                'skema' => $item['skema'] ?? 'Penelitian Terapan Vokasi',
                'sumber_dana' => $item['sumber_dana'] ?? 'PT / Mandiri',
                'anggaran' => (float) ($item['anggaran'] ?? 0),
                'berkas_laporan' => $berkas,
                'target_luaran' => $item['target_luaran'] ?? null,
                'relevansi_prodi' => $item['relevansi_prodi'] ?? null,
                'status' => $statusVal,
            ]);

            $importedCount++;
        }

        $this->command?->info("Berhasil mengimpor {$importedCount} data penelitian master riil P3M PKTJ.");
    }

    /**
     * Helper normalisasi string untuk pencocokan judul.
     */
    private function normalizeString(?string $str): string
    {
        if (! $str) {
            return '';
        }

        return strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', $str)));
    }
}
