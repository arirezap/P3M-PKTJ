<?php

namespace App\Support;

class LecturerCanonicalizer
{
    /**
     * @var array<string, array>
     */
    protected static ?array $roster = null;

    /**
     * @var array<string, string>
     */
    protected static ?array $aliasMap = null;

    /**
     * Inisialisasi data daftar kanonikal dosen PKTJ.
     */
    protected static function init(): void
    {
        if (static::$roster !== null) {
            return;
        }

        $jsonPath = database_path('seeders/lecturer_roster.json');
        if (! file_exists($jsonPath)) {
            static::$roster = [];
            static::$aliasMap = [];

            return;
        }

        $items = json_decode(file_get_contents($jsonPath), true) ?: [];
        static::$roster = [];
        static::$aliasMap = [];

        foreach ($items as $item) {
            $canonicalName = $item['name'];
            static::$roster[$canonicalName] = $item;

            // Daftarkan nama kanonikal ternormalisasi
            $normCanonical = static::normalize($canonicalName);
            static::$aliasMap[$normCanonical] = $canonicalName;

            // Daftarkan seluruh alias
            if (! empty($item['aliases'])) {
                foreach ($item['aliases'] as $alias) {
                    $normAlias = static::normalize($alias);
                    static::$aliasMap[$normAlias] = $canonicalName;
                }
            }
        }
    }

    /**
     * Normalisasi string nama: hapus gelar, tanda baca, dan spasi berlebih.
     */
    public static function normalize(string $name): string
    {
        $titles = [
            'dr\.', 'ir\.', 'prof\.', 'm\.sc', 'm\.t', 'm\.pd', 'm\.eng', 'm\.kom', 'm\.si',
            's\.\s*t\.', 's\.\s*pd\.?', 's\.si\.', 's\.sit', 's\.si\.t', 's\.st', 'st', 'mt',
            'a\.td', 's\.h', 'm\.h', 's\.sos', 'm\.m', 'm\.cs', 's\.kom',
        ];

        $n = mb_strtolower($name, 'UTF-8');
        foreach ($titles as $t) {
            $n = preg_replace('/\b'.$t.'\.?/ui', ' ', $n);
        }

        $n = preg_replace('/[,.\-_;]/u', ' ', $n);
        $n = preg_replace('/\s+/u', ' ', $n);

        return trim($n);
    }

    /**
     * Cari entitas dosen kanonikal berdasarkan variasi nama atau alias.
     */
    public static function resolve(?string $name): ?array
    {
        if (! $name) {
            return null;
        }

        static::init();

        $norm = static::normalize($name);

        if (isset(static::$aliasMap[$norm])) {
            $canonName = static::$aliasMap[$norm];

            return static::$roster[$canonName] ?? null;
        }

        // Coba pencarian partial jika nama mengandung pola
        foreach (static::$aliasMap as $aliasNorm => $canonName) {
            if ($aliasNorm !== '' && (str_contains($norm, $aliasNorm) || str_contains($aliasNorm, $norm))) {
                return static::$roster[$canonName] ?? null;
            }
        }

        return null;
    }

    /**
     * Dapatkan seluruh data dosen kanonikal PKTJ (49 dosen).
     */
    public static function all(): array
    {
        static::init();

        return array_values(static::$roster);
    }
}
