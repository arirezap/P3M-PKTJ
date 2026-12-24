<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\GrantPeriod;
use App\Models\Proposal;
use App\Models\ProposalReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman Beranda Peneliti: ringkasan kinerja, pengingat tugas mendesak,
     * dan daftar usulan terbaru.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $selectedTab = $request->query('tab', 'semua');
        if (! in_array($selectedTab, ['semua', 'penelitian', 'pengabdian'], true)) {
            $selectedTab = 'semua';
        }

        $allProposals = Proposal::where('user_id', $user->id)
            ->with(['prodi', 'monev', 'finalReport'])
            ->latest('updated_at')
            ->get();

        $tabCounts = [
            'semua' => $allProposals->count(),
            'penelitian' => $allProposals->where('jenis', 'penelitian')->count(),
            'pengabdian' => $allProposals->where('jenis', 'pengabdian')->count(),
        ];

        $proposals = match ($selectedTab) {
            'penelitian' => $allProposals->where('jenis', 'penelitian')->take(6),
            'pengabdian' => $allProposals->where('jenis', 'pengabdian')->take(6),
            default => $allProposals->take(6),
        };

        $stats = [
            'total_usulan' => $allProposals->count(),
            'draft' => $allProposals->where('status', 'draft')->count(),
            'diajukan' => $allProposals->whereIn('status', ['diajukan', 'verifikasi_administrasi', 'sedang_direview', 'revisi'])->count(),
            'diterima' => $allProposals->whereIn('status', ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'])->count(),
        ];

        $urgentTasks = [
            'revisi_proposal' => $allProposals->where('status', 'revisi')->count(),
            'perlu_monev' => $allProposals
                ->filter(fn (Proposal $p) => in_array($p->status, FinalReportController::ELIGIBLE_STATUSES, true)
                    && (! $p->monev || $p->monev->status_monev === 'draft'))
                ->count(),
            'perlu_laporan' => $allProposals
                ->filter(fn (Proposal $p) => in_array($p->status, FinalReportController::ELIGIBLE_STATUSES, true)
                    && (! $p->finalReport || in_array($p->finalReport->status_laporan, ['draft', 'revisi'], true)))
                ->count(),
            'total_tindak_lanjut' => $allProposals->filter(fn (Proposal $p) => $p->needsResearcherAction())->count(),
        ];

        $pendingReviewerCount = 0;
        if ($user->isReviewer()) {
            $pendingReviewerCount = ProposalReview::where('reviewer_id', $user->id)
                ->where('status_review', ProposalReview::STATUS_MENUNGGU)
                ->count();
        }

        $activePeriod = GrantPeriod::currentActive();
        $proposalWindow = GrantPeriod::stageWindow('proposal');
        $monevWindow = GrantPeriod::stageWindow('monev');
        $laporanWindow = GrantPeriod::stageWindow('laporan');

        return view('dosen.dashboard', compact(
            'user',
            'proposals',
            'stats',
            'selectedTab',
            'tabCounts',
            'urgentTasks',
            'pendingReviewerCount',
            'activePeriod',
            'proposalWindow',
            'monevWindow',
            'laporanWindow'
        ));
    }
}
