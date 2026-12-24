<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Services\AdminProposalWorkspaceService;
use App\Services\ReviewerAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearchProposalController extends Controller
{
    public function __construct(protected AdminProposalWorkspaceService $workspaceService) {}

    /**
     * Menampilkan meja kerja terpadu dengan bidang bawaan Penelitian.
     */
    public function index(Request $request): View
    {
        $data = $this->workspaceService->buildWorkspaceData($request, 'penelitian');
        $data['routeScope'] = 'penelitian';

        return view('admin.proposals.workspace', $data);
    }

    /**
     * Menugaskan reviewer untuk usulan proposal penelitian.
     */
    public function assignReviewer(Request $request, Proposal $proposal, ReviewerAssignmentService $assignmentService): RedirectResponse
    {
        return $this->workspaceService->assignReviewer($request, $proposal, $assignmentService, 'penelitian');
    }

    /**
     * Menetapkan keputusan akhir Admin pada tahap Proposal, Monev, atau Laporan Akhir.
     */
    public function decide(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->decide($request, $proposal, 'penelitian');
    }

    /**
     * Memperbarui status tahapan siklus usulan penelitian.
     */
    public function updateStatus(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->updateStatus($request, $proposal, 'penelitian');
    }

    /**
     * Memindahkan kegiatan penelitian yang telah tuntas ke status Arsip.
     */
    public function archive(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->archive($request, $proposal, 'penelitian');
    }

    /**
     * Memulihkan kegiatan penelitian dari status Arsip kembali ke tahap Pelaksanaan.
     */
    public function restore(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->restore($request, $proposal, 'penelitian');
    }

    /**
     * Cetak lembar rekapitulasi capaian dan arsip kegiatan.
     */
    public function print(Proposal $proposal): View
    {
        $proposal = $this->workspaceService->loadProposalForPrint($proposal, 'penelitian');

        return view('admin.proposals.print', compact('proposal'));
    }
}
