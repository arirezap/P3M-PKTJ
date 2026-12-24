<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class GrantPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_periode',
        'tahun_anggaran',
        'proposal_buka',
        'proposal_tutup',
        'monev_buka',
        'monev_tutup',
        'laporan_buka',
        'laporan_tutup',
        'pengumuman',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tahun_anggaran' => 'integer',
            'proposal_buka' => 'date',
            'proposal_tutup' => 'date',
            'monev_buka' => 'date',
            'monev_tutup' => 'date',
            'laporan_buka' => 'date',
            'laporan_tutup' => 'date',
            'status_aktif' => 'boolean',
        ];
    }

    /**
     * Ambil periode hibah aktif saat ini (bila sudah dikonfigurasi Admin).
     */
    public static function currentActive(): ?self
    {
        if (! Schema::hasTable('grant_periods')) {
            return null;
        }

        return self::query()
            ->where('status_aktif', true)
            ->orderByDesc('tahun_anggaran')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Periksa status jendela jadwal suatu tahap ('proposal' | 'monev' | 'laporan').
     * Jika belum ada periode aktif sama sekali, tahap dianggap terbuka agar kompatibel.
     *
     * @return array{has_period: bool, period_name: ?string, open: bool, status: string, status_label: string, open_date: ?string, close_date: ?string, message: string}
     */
    public static function stageWindow(string $stage, ?Carbon $today = null): array
    {
        $period = self::currentActive();
        $stageName = match ($stage) {
            'monev' => 'Monev',
            'laporan' => 'Laporan Akhir',
            default => 'Proposal',
        };

        if (! $period) {
            return [
                'has_period' => false,
                'period_name' => null,
                'open' => true,
                'status' => 'open',
                'status_label' => 'Terbuka',
                'open_date' => null,
                'close_date' => null,
                'message' => "Pengajuan {$stageName} terbuka.",
            ];
        }

        [$openAttr, $closeAttr] = match ($stage) {
            'monev' => ['monev_buka', 'monev_tutup'],
            'laporan' => ['laporan_buka', 'laporan_tutup'],
            default => ['proposal_buka', 'proposal_tutup'],
        };

        /** @var Carbon|null $openDate */
        $openDate = $period->{$openAttr};
        /** @var Carbon|null $closeDate */
        $closeDate = $period->{$closeAttr};

        $openFormatted = $openDate?->translatedFormat('d M Y');
        $closeFormatted = $closeDate?->translatedFormat('d M Y');

        if (! $openDate && ! $closeDate) {
            return [
                'has_period' => true,
                'period_name' => $period->nama_periode,
                'open' => false,
                'status' => 'unscheduled',
                'status_label' => 'Belum Dijadwalkan',
                'open_date' => null,
                'close_date' => null,
                'message' => "Jadwal pengiriman {$stageName} pada {$period->nama_periode} belum dibuka oleh Admin P3M.",
            ];
        }

        $now = ($today ?? Carbon::today())->startOfDay();

        if ($openDate && $now->lt($openDate->copy()->startOfDay())) {
            return [
                'has_period' => true,
                'period_name' => $period->nama_periode,
                'open' => false,
                'status' => 'upcoming',
                'status_label' => 'Belum Dibuka',
                'open_date' => $openFormatted,
                'close_date' => $closeFormatted,
                'message' => "Pengiriman {$stageName} pada {$period->nama_periode} baru dibuka mulai {$openFormatted}"
                    .($closeFormatted ? " s.d. {$closeFormatted}." : '.'),
            ];
        }

        if ($closeDate && $now->gt($closeDate->copy()->startOfDay())) {
            return [
                'has_period' => true,
                'period_name' => $period->nama_periode,
                'open' => false,
                'status' => 'closed',
                'status_label' => 'Ditutup',
                'open_date' => $openFormatted,
                'close_date' => $closeFormatted,
                'message' => "Periode pengiriman {$stageName} pada {$period->nama_periode} telah ditutup pada {$closeFormatted}.",
            ];
        }

        return [
            'has_period' => true,
            'period_name' => $period->nama_periode,
            'open' => true,
            'status' => 'open',
            'status_label' => 'Dibuka',
            'open_date' => $openFormatted,
            'close_date' => $closeFormatted,
            'message' => "Pengiriman {$stageName} dibuka"
                .($openFormatted ? " {$openFormatted}" : '')
                .($closeFormatted ? " s.d. {$closeFormatted}." : '.'),
        ];
    }
}
