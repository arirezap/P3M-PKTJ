<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MonevProgressController extends Controller
{
    /**
     * Daftar status Monev yang dikelompokkan berdasarkan 3 tahap Progres Monev.
     *
     * @var array<string, array<int, string>>
     */
    public const STAGE_STATUSES = [
        'terkirim' => ['terkirim', 'diajukan'],
        'proses_penilaian' => ['proses_penilaian', 'dalam_penilaian', 'menunggu_keputusan', 'revisi'],
        'selesai' => ['dinilai', 'selesai'],
    ];

    /**
     * Memetakan nilai status_monev ke nomor tahap Progres Monev (1, 2, atau 3).
     */
    public static function resolveStage(?string $statusMonev): int
    {
        if (in_array($statusMonev, self::STAGE_STATUSES['selesai'], true)) {
            return 3;
        }

        if (in_array($statusMonev, self::STAGE_STATUSES['proses_penilaian'], true)) {
            return 2;
        }

        return 1;
    }

    /**
     * Mengambil label tahapan manusiawi untuk status Monev.
     */
    public static function stageLabel(?string $statusMonev): string
    {
        return match (self::resolveStage($statusMonev)) {
            3 => '3.) Selesai',
            2 => '2.) Proses Penilaian',
            default => '1.) Terkirim',
        };
    }

    /**
     * Alihkan rute daftar progres Monev lama secara aman ke halaman terpadu Usulan & Kegiatan Saya.
     */
    public function index(Request $request): RedirectResponse
    {
        $jenis = $request->query('jenis');
        $tahap = $request->query('tahap');
        $search = $request->query('search');

        return redirect()->route('dosen.activities.index', array_filter([
            'tab' => in_array($jenis, ['penelitian', 'pengabdian'], true) ? $jenis : null,
            'fase' => 'monev',
            'tahap' => ($tahap && $tahap !== 'semua') ? $tahap : null,
            'search' => $search ?: null,
        ]));
    }

    /**
     * Menampilkan detail pantauan 3 tahap Progres Monev untuk satu usulan.
     */
    public function show(Proposal $proposal): View|RedirectResponse
    {
        if ($proposal->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk memantau progres Monev usulan ini.');
        }

        $proposal->load(['prodi', 'ketua', 'monev', 'reviews.reviewer.prodi']);
        $monev = $proposal->monev;

        if (! $monev || $monev->status_monev === 'draft') {
            return redirect()
                ->route('dosen.monev.create', $proposal)
                ->with('warning', 'Laporan Monev usulan ini masih tersimpan sebagai draf atau belum diisi. Selesaikan konfirmasi pengisian terlebih dahulu agar masuk ke pantauan Progres Monev.');
        }

        $currentStage = self::resolveStage($monev->status_monev);
        $isCompleted = ($currentStage === 3);

        // Nilai dan catatan penilai hanya diteruskan ketika proses penilaian telah mencapai tahap Selesai
        $visibleSkor = $isCompleted ? $monev->total_skor_monev : null;
        $visibleCatatan = $isCompleted ? $monev->catatan_reviewer : null;

        $isReviewer = Auth::user()->isReviewer();

        return view('dosen.monev.progress.show', compact(
            'proposal',
            'monev',
            'currentStage',
            'isCompleted',
            'visibleSkor',
            'visibleCatatan',
            'isReviewer'
        ));
    }
}
