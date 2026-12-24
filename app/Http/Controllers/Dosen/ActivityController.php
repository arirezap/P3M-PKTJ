<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ActivityController extends Controller
{
    /**
     * Daftar label filter fase untuk halaman terpadu Usulan & Kegiatan Saya.
     *
     * @var array<string, string>
     */
    public const PHASE_OPTIONS = [
        'semua' => 'Semua Fase',
        'draft' => 'Draf Usulan',
        'proposal' => 'Seleksi Proposal',
        'revisi' => 'Perlu Revisi',
        'monev' => 'Tahap Monev',
        'laporan' => 'Laporan Kegiatan',
        'selesai' => 'Selesai / Arsip',
    ];

    /**
     * Tampilkan daftar terpadu seluruh Usulan & Kegiatan Peneliti
     * dengan filter Bidang, Fase, Tahun Anggaran, dan Pencarian.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $selectedTab = (string) ($request->query('tab') ?? $request->query('jenis') ?? 'semua');
        if (! in_array($selectedTab, ['semua', 'penelitian', 'pengabdian'], true)) {
            $selectedTab = 'semua';
        }

        $selectedPhase = (string) $request->query('fase', 'semua');
        if (! array_key_exists($selectedPhase, self::PHASE_OPTIONS)) {
            $selectedPhase = 'semua';
        }

        $selectedYear = (string) $request->query('tahun', 'semua');
        $selectedMonevTahap = (string) $request->query('tahap', 'semua');
        $searchQuery = trim((string) ($request->query('search') ?? $request->query('q') ?? ''));

        $baseQuery = Proposal::where('user_id', $user->id);

        $tabCounts = [
            'semua' => (clone $baseQuery)->count(),
            'penelitian' => (clone $baseQuery)->where('jenis', 'penelitian')->count(),
            'pengabdian' => (clone $baseQuery)->where('jenis', 'pengabdian')->count(),
        ];

        $availableYears = (clone $baseQuery)
            ->select('tahun_anggaran')
            ->whereNotNull('tahun_anggaran')
            ->distinct()
            ->orderByDesc('tahun_anggaran')
            ->pluck('tahun_anggaran');

        $allUserProposals = (clone $baseQuery)
            ->with(['monev', 'finalReport'])
            ->get();

        $urgentSummary = [
            'revisi_proposal' => $allUserProposals->where('status', 'revisi')->count(),
            'perlu_monev' => $allUserProposals
                ->filter(fn (Proposal $p) => in_array($p->status, FinalReportController::ELIGIBLE_STATUSES, true)
                    && (! $p->monev || $p->monev->status_monev === 'draft'))
                ->count(),
            'draft_monev' => $allUserProposals
                ->filter(fn (Proposal $p) => $p->monev && $p->monev->status_monev === 'draft')
                ->count(),
            'perlu_laporan' => $allUserProposals
                ->filter(fn (Proposal $p) => in_array($p->status, FinalReportController::ELIGIBLE_STATUSES, true)
                    && (! $p->finalReport || in_array($p->finalReport->status_laporan, ['draft', 'revisi'], true)))
                ->count(),
            'revisi_laporan' => $allUserProposals
                ->filter(fn (Proposal $p) => $p->finalReport && $p->finalReport->status_laporan === 'revisi')
                ->count(),
            'total_tindak_lanjut' => $allUserProposals->filter(fn (Proposal $p) => $p->needsResearcherAction())->count(),
        ];

        $query = Proposal::where('user_id', $user->id)
            ->with(['prodi', 'monev', 'finalReport', 'activeReviews.reviewer'])
            ->latest('updated_at');

        if ($selectedTab !== 'semua') {
            $query->where('jenis', $selectedTab);
        }

        if ($selectedPhase === 'draft') {
            $query->where('status', 'draft');
        } elseif ($selectedPhase === 'proposal') {
            $query->whereIn('status', ['diajukan', 'verifikasi_administrasi', 'sedang_direview', 'revisi', 'ditolak']);
        } elseif ($selectedPhase === 'revisi') {
            $query->where(function ($q) {
                $q->where('status', 'revisi')
                    ->orWhereHas('finalReport', fn ($f) => $f->where('status_laporan', 'revisi'));
            });
        } elseif ($selectedPhase === 'monev') {
            if (array_key_exists($selectedMonevTahap, MonevProgressController::STAGE_STATUSES)) {
                $targetStatuses = MonevProgressController::STAGE_STATUSES[$selectedMonevTahap];
                $query->whereHas('monev', fn ($m) => $m->whereIn('status_monev', $targetStatuses));
            } else {
                $query->whereIn('status', FinalReportController::ELIGIBLE_STATUSES);
            }
        } elseif ($selectedPhase === 'laporan') {
            $query->whereIn('status', FinalReportController::ELIGIBLE_STATUSES);
        } elseif ($selectedPhase === 'selesai') {
            $query->where(function ($q) {
                $q->where('status', 'archive')
                    ->orWhereHas('finalReport', fn ($f) => $f->where('status_laporan', 'diterima'));
            });
        }

        if ($selectedYear !== 'semua' && $selectedYear !== '') {
            $query->where('tahun_anggaran', (int) $selectedYear);
        }

        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('judul', 'like', "%{$searchQuery}%")
                    ->orWhere('kode_usulan', 'like', "%{$searchQuery}%")
                    ->orWhere('skema', 'like', "%{$searchQuery}%");
            });
        }

        $proposals = $query->paginate(10)->withQueryString();

        $isReviewer = $user->isReviewer();
        $pendingReviewerCount = 0;
        if ($isReviewer) {
            $pendingReviewerCount = ProposalReview::where('reviewer_id', $user->id)
                ->where(function ($q) {
                    $q->where('status_review', ProposalReview::STATUS_MENUNGGU)
                        ->orWhereHas('proposal.monev', fn ($m) => $m->whereIn('status_monev', ProposalMonev::PENDING_ASSESSMENT_STATUSES));
                })
                ->count();
        }

        return view('dosen.activities.index', [
            'user' => $user,
            'proposals' => $proposals,
            'selectedTab' => $selectedTab,
            'selectedPhase' => $selectedPhase,
            'selectedYear' => $selectedYear,
            'selectedMonevTahap' => $selectedMonevTahap,
            'searchQuery' => $searchQuery,
            'tabCounts' => $tabCounts,
            'availableYears' => $availableYears,
            'phaseOptions' => self::PHASE_OPTIONS,
            'urgentSummary' => $urgentSummary,
            'isReviewer' => $isReviewer,
            'pendingReviewerCount' => $pendingReviewerCount,
        ]);
    }
}
