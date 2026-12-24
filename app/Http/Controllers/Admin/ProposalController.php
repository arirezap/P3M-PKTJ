<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Services\AdminProposalWorkspaceService;
use App\Services\ReviewerAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProposalController extends Controller
{
    public function __construct(protected AdminProposalWorkspaceService $workspaceService) {}

    /**
     * Menampilkan meja kerja terpadu Pengelolaan Usulan & Penugasan Admin (Semua / Penelitian / Pengabdian).
     */
    public function index(Request $request): View
    {
        $data = $this->workspaceService->buildWorkspaceData($request);
        $data['routeScope'] = 'proposals';

        return view('admin.proposals.workspace', $data);
    }

    /**
     * Verifikasi status administrasi dan siklus tahapan usulan.
     */
    public function updateStatus(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->updateStatus($request, $proposal);
    }

    /**
     * Penugasan reviewer bertahap anti-konflik kepentingan untuk usulan Penelitian maupun Pengabdian.
     */
    public function assignReviewer(Request $request, Proposal $proposal, ReviewerAssignmentService $assignmentService): RedirectResponse
    {
        return $this->workspaceService->assignReviewer($request, $proposal, $assignmentService);
    }

    /**
     * Menetapkan keputusan akhir Admin pada tahap Proposal, Monev, atau Laporan Akhir.
     */
    public function decide(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->decide($request, $proposal);
    }

    /**
     * Memindahkan kegiatan yang telah tuntas ke status Arsip Selesai.
     */
    public function archive(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->archive($request, $proposal);
    }

    /**
     * Memulihkan kegiatan dari status Arsip kembali ke tahap Pelaksanaan.
     */
    public function restore(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->restore($request, $proposal);
    }

    /**
     * Cetak lembar rekapitulasi capaian dan arsip kegiatan.
     */
    public function print(Proposal $proposal): View
    {
        $proposal = $this->workspaceService->loadProposalForPrint($proposal);

        return view('admin.proposals.print', compact('proposal'));
    }
}
