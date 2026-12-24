<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Services\AdminProposalWorkspaceService;
use App\Services\ReviewerAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityServiceProposalController extends Controller
{
    public function __construct(protected AdminProposalWorkspaceService $workspaceService) {}

    /**
     * Menampilkan meja kerja terpadu dengan bidang bawaan Pengabdian kepada Masyarakat.
     */
    public function index(Request $request): View
    {
        $data = $this->workspaceService->buildWorkspaceData($request, 'pengabdian');
        $data['routeScope'] = 'pengabdian';

        return view('admin.proposals.workspace', $data);
    }

    /**
     * Menugaskan reviewer untuk usulan proposal pengabdian kepada masyarakat.
     */
    public function assignReviewer(Request $request, Proposal $proposal, ReviewerAssignmentService $assignmentService): RedirectResponse
    {
        return $this->workspaceService->assignReviewer($request, $proposal, $assignmentService, 'pengabdian');
    }

    /**
     * Menetapkan keputusan akhir Admin pada tahap Proposal, Monev, atau Laporan Akhir.
     */
    public function decide(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->decide($request, $proposal, 'pengabdian');
    }

    /**
     * Memperbarui status tahapan siklus usulan pengabdian.
     */
    public function updateStatus(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->updateStatus($request, $proposal, 'pengabdian');
    }

    /**
     * Memindahkan kegiatan pengabdian masyarakat yang telah tuntas ke status Arsip.
     */
    public function archive(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->archive($request, $proposal, 'pengabdian');
    }

    /**
     * Memulihkan kegiatan pengabdian masyarakat dari status Arsip kembali ke tahap Pelaksanaan.
     */
    public function restore(Request $request, Proposal $proposal): RedirectResponse
    {
        return $this->workspaceService->restore($request, $proposal, 'pengabdian');
    }

    /**
     * Cetak lembar rekapitulasi capaian dan arsip kegiatan PkM.
     */
    public function print(Proposal $proposal): View
    {
        $proposal = $this->workspaceService->loadProposalForPrint($proposal, 'pengabdian');

        return view('admin.proposals.print', compact('proposal'));
    }
}
