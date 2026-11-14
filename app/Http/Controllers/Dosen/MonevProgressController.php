<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\ProposalReview;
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
        'proses_penilaian' => ['proses_penilaian', 'dalam_penilaian', 'revisi'],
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
     * Menampilkan daftar progres pengajuan Monev (1. Progres Monev) milik dosen.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $tahap = $request->query('tahap', 'semua');
        $jenis = $request->query('jenis', 'semua');
        $search = trim((string) $request->query('search', ''));

        $submittedBaseQuery = Proposal::with(['prodi', 'monev', 'reviews.reviewer.prodi'])
            ->where('user_id', $user->id)
            ->whereHas('monev', function ($q) {
                $q->where('status_monev', '!=', 'draft');
            });

        $allSubmitted = (clone $submittedBaseQuery)->latest('updated_at')->get();

        $draftMonevCount = Proposal::where('user_id', $user->id)
            ->whereHas('monev', function ($q) {
                $q->where('status_monev', 'draft');
            })
            ->count();

        $stageCounts = [
            'semua' => $allSubmitted->count(),
            'terkirim' => $allSubmitted->filter(fn ($p) => self::resolveStage($p->monev?->status_monev) === 1)->count(),
            'proses_penilaian' => $allSubmitted->filter(fn ($p) => self::resolveStage($p->monev?->status_monev) === 2)->count(),
            'selesai' => $allSubmitted->filter(fn ($p) => self::resolveStage($p->monev?->status_monev) === 3)->count(),
        ];

        $query = clone $submittedBaseQuery;

        if (array_key_exists($tahap, self::STAGE_STATUSES)) {
            $targetStatuses = self::STAGE_STATUSES[$tahap];
            $query->whereHas('monev', function ($q) use ($targetStatuses) {
                $q->whereIn('status_monev', $targetStatuses);
            });
        }

        if (in_array($jenis, ['penelitian', 'pengabdian'], true)) {
            $query->where('jenis', $jenis);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kode_usulan', 'like', "%{$search}%");
            });
        }

        $proposals = $query->latest('updated_at')->paginate(10)->withQueryString();

        // Konteks peran ganda PKTJ: dosen dapat berperan sebagai pengusul maupun penilai Monev
        $isReviewer = $user->isReviewer();
        $pendingMonevReviewCount = 0;
        $totalMonevReviewCount = 0;

        if ($isReviewer) {
            $assignedWithMonev = ProposalReview::where('reviewer_id', $user->id)
                ->whereHas('proposal.monev', function ($q) {
                    $q->where('status_monev', '!=', 'draft');
                })
                ->with('proposal.monev')
                ->get();

            $totalMonevReviewCount = $assignedWithMonev->count();
            $pendingMonevReviewCount = $assignedWithMonev
                ->filter(fn ($rev) => self::resolveStage($rev->proposal?->monev?->status_monev) < 3)
                ->count();
        }

        return view('dosen.monev.progress.index', compact(
            'proposals',
            'tahap',
            'jenis',
            'search',
            'stageCounts',
            'draftMonevCount',
            'isReviewer',
            'pendingMonevReviewCount',
            'totalMonevReviewCount'
        ));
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
