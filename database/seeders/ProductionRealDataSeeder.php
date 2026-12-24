<?php

namespace Database\Seeders;

use App\Models\GrantScheme;
use App\Models\Prodi;
use App\Models\ReviewRubricCriterion;
use App\Models\User;
use App\Support\LecturerCanonicalizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductionRealDataSeeder extends Seeder
{
    /**
     * Daftar 6 email akun contoh fiktif yang tidak ikut dimasukkan ke data produksi.
     *
     * @var list<string>
     */
    public const DUMMY_EMAILS = [
        'dosen@pktj.ac.id',
        'reviewer@pktj.ac.id',
        'budi.santoso@pktj.ac.id',
        'siti.rahmawati@pktj.ac.id',
        'agus.setiawan@pktj.ac.id',
        'wahyu.nugroho@pktj.ac.id',
    ];

    /**
     * Isi data master dan data asli hasil impor Excel P3M PKTJ tanpa 1 pun data dummy.
     */
    public function run(): void
    {
        // 1. 3 Program Studi PKTJ (D4 RSTJ, D4 TRO, D3 TO)
        $this->call(ProdiSeeder::class);

        $prodis = Prodi::all()->keyBy('kode_prodi');
        $defaultPassword = Hash::make('pktj@2026');

        // 2. Akun Administrator P3M
        User::updateOrCreate(
            ['email' => 'admin@pktj.ac.id'],
            [
                'name' => 'Administrator P3M PKTJ',
                'password' => $defaultPassword,
                'role' => 'admin',
                'roles' => ['admin'],
                'nidn_nip' => '198801152012121002',
                'prodi_id' => null,
                'no_telp' => '081234567890',
                'keahlian' => 'Manajemen Riset & Tata Kelola Hibah Akademik',
                'status_aktif' => true,
            ]
        );

        // 3. 43 Akun Dosen Asli PKTJ dari daftar kanonikal (tanpa 6 akun fiktif)
        foreach (LecturerCanonicalizer::all() as $idx => $dosen) {
            if (in_array($dosen['email'], self::DUMMY_EMAILS, true)) {
                continue;
            }

            $prodi = $prodis->get($dosen['prodi']) ?? $prodis->first();

            User::firstOrCreate(
                ['email' => $dosen['email']],
                [
                    'name' => $dosen['name'],
                    'password' => $defaultPassword,
                    'role' => 'dosen',
                    'roles' => ['dosen'],
                    'nidn_nip' => $dosen['nidn'] ?? '06'.str_pad((string) (100000 + $idx + 1), 8, '0', STR_PAD_LEFT),
                    'nip_nik' => $dosen['nip'] ?? null,
                    'prodi_id' => $prodi?->id,
                    'keahlian' => $dosen['keahlian'] ?? 'Keselamatan Transportasi Jalan & Rekayasa Vokasi',
                    'status_aktif' => true,
                ]
            );
        }

        // 4. Data Asli Hasil Impor Excel (56 Riset, 184 Luaran Riset, 74 PkM, 33 Luaran PkM)
        $this->call([
            Research2025Seeder::class,
            Output2025Seeder::class,
            Pkm2025Seeder::class,
        ]);

        // 5. Data Master Skema Hibah & Rubrik Penilaian Baku
        GrantScheme::seedDefaultsIfEmpty();
        ReviewRubricCriterion::seedDefaultsIfEmpty();
    }
}
