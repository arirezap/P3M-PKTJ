<?php

namespace Database\Seeders;

use App\Models\Prodi;
use App\Models\User;
use App\Support\LecturerCanonicalizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prodis = Prodi::all()->keyBy('kode_prodi');

        // 1. Akun Admin P3M
        User::updateOrCreate(
            ['email' => 'admin@pktj.ac.id'],
            [
                'name' => 'Administrator P3M PKTJ',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'roles' => ['admin'],
                'nidn_nip' => '198801152012121002',
                'prodi_id' => null,
                'no_telp' => '081234567890',
                'keahlian' => 'Manajemen Riset & Tata Kelola Hibah Akademik',
                'status_aktif' => true,
            ]
        );

        $defaultPassword = Hash::make('password');

        // 2. Daftar 49 Dosen & Peneliti Kanonikal PKTJ (Bebas Duplikasi & Typo)
        foreach (LecturerCanonicalizer::all() as $idx => $dosen) {
            $prodi = $prodis->get($dosen['prodi']) ?? $prodis->first();

            $userData = [
                'name' => $dosen['name'],
                'password' => $defaultPassword,
                'role' => $dosen['role'] ?? 'dosen',
                'roles' => $dosen['roles'] ?? ['dosen'],
                'nidn_nip' => $dosen['nidn'] ?? '06'.str_pad((string) (100000 + $idx + 1), 8, '0', STR_PAD_LEFT),
                'prodi_id' => $prodi?->id,
                'keahlian' => $dosen['keahlian'] ?? 'Keselamatan Transportasi Jalan & Rekayasa Vokasi',
                'status_aktif' => true,
                'google_scholar' => 'https://scholar.google.com',
            ];

            // Atribut spesifik dosen inti
            if ($dosen['email'] === 'dosen@pktj.ac.id') {
                $userData['no_telp'] = '081298765432';
                $userData['sinta_id'] = '6012345';
                $userData['scopus_id'] = '57219876543';
            } elseif ($dosen['email'] === 'reviewer@pktj.ac.id') {
                $userData['no_telp'] = '081345678901';
                $userData['sinta_id'] = '5987654';
                $userData['scopus_id'] = '57198765432';
            } elseif ($dosen['email'] === 'budi.santoso@pktj.ac.id') {
                $userData['no_telp'] = '081356789012';
                $userData['sinta_id'] = '6123456';
                $userData['scopus_id'] = '57221234567';
            } elseif ($dosen['email'] === 'siti.rahmawati@pktj.ac.id') {
                $userData['no_telp'] = '081367890123';
                $userData['sinta_id'] = '6234567';
                $userData['scopus_id'] = '57232345678';
            } elseif ($dosen['email'] === 'agus.setiawan@pktj.ac.id') {
                $userData['no_telp'] = '081378901234';
                $userData['sinta_id'] = '6345678';
                $userData['scopus_id'] = '57243456789';
            } elseif ($dosen['email'] === 'wahyu.nugroho@pktj.ac.id') {
                $userData['no_telp'] = '081389012345';
                $userData['sinta_id'] = '6456789';
                $userData['scopus_id'] = '57254567890';
            }

            User::updateOrCreate(
                ['email' => $dosen['email']],
                $userData
            );
        }
    }
}
