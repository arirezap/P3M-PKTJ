<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\ProposalReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan Beranda Penilai (ringkasan statistik, pengingat tenggat, dan antrean penugasan).
     */
    public function index(Request $request): View
    {
        return view('reviewer.dashboard', $this->buildAssignmentData($request));
    }

    /**
     * Tampilkan Daftar Penugasan Terpadu dengan filter Bidang, Tahap, Status, dan pencarian.
     */
    public function assignments(Request $request): View
    {
        return view('reviewer.assignments.index', $this->buildAssignmentData($request));
    }

    /**
     * Tampilkan Riwayat Review (penilaian Selesai maupun penugasan yang Ditolak).
     */
    public function history(Request $request): View
    {
        $user = Auth::user();
        $tab = (string) $request->query('tab', 'semua');
        if (! in_array($tab, ['semua', 'penelitian', 'pengabdian'], true)) {
            $tab = 'semua';
        }

        $tahap = (string) $request->query('tahap', 'semua');
        if (! in_array($tahap, ['semua', ProposalReview::STAGE_PROPOSAL, ProposalReview::STAGE_MONEV, ProposalReview::STAGE_FINAL_REPORT], true)) {
            $tahap = 'semua';
        }

        $hasil = (string) $request->query('hasil', 'semua');
        if (! in_array($hasil, ['semua', 'selesai', 'ditolak'], true)) {
            $hasil = 'semua';
        }

        $search = trim((string) $request->query('search', ''));

        $allHistory = ProposalReview::with(['proposal.prodi', 'proposal.ketua'])
            ->where('reviewer_id', $user->id)
            ->whereIn('status_review', [ProposalReview::STATUS_SELESAI, ProposalReview::STATUS_DITOLAK])
            ->latest('updated_at')
            ->get();

        $summary = [
            'total' => $allHistory->count(),
            'selesai' => $allHistory->where('status_review', ProposalReview::STATUS_SELESAI)->count(),
            'ditolak' => $allHistory->where('status_review', ProposalReview::STATUS_DITOLAK)->count(),
            'rata_rata_skor' => round((float) ($allHistory->where('status_review', ProposalReview::STATUS_SELESAI)->whereNotNull('total_skor')->avg('total_skor') ?? 0), 2),
        ];

        $reviews = $allHistory->filter(function (ProposalReview $r) use ($tab, $tahap, $hasil, $search): bool {
            if ($tab !== 'semua' && $r->proposal?->jenis !== $tab) {
                return false;
            }
            if ($tahap !== 'semua' && ($r->tahap_review ?: ProposalReview::STAGE_PROPOSAL) !== $tahap) {
                return false;
            }
            if ($hasil !== 'semua' && $r->status_review !== $hasil) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(($r->proposal?->judul ?? '').' '.($r->proposal?->kode_usulan ?? '').' '.($r->proposal?->ketua?->name ?? ''));
                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        return view('reviewer.history.index', compact(
            'reviews',
            'summary',
            'tab',
            'tahap',
            'hasil',
            'search'
        ));
    }

    /**
     * Siapkan data statistik, daftar terfilter, dan pengingat tenggat untuk Beranda & Daftar Penugasan.
     *
     * @return array<string, mixed>
     */
    private function buildAssignmentData(Request $request): array
    {
        $user = Auth::user();
        $tab = (string) $request->query('tab', 'semua');
        if (! in_array($tab, ['semua', 'penelitian', 'pengabdian'], true)) {
            $tab = 'semua';
        }

        $tahap = (string) $request->query('tahap', 'semua');
        if (! in_array($tahap, ['semua', ProposalReview::STAGE_PROPOSAL, ProposalReview::STAGE_MONEV, ProposalReview::STAGE_FINAL_REPORT], true)) {
            $tahap = 'semua';
        }

        $status = (string) $request->query('status', 'aktif');
        if (! in_array($status, ['aktif', 'menunggu', 'proses', 'selesai', 'ditolak'], true)) {
            $status = 'aktif';
        }

        $search = trim((string) $request->query('search', ''));

        $allReviews = ProposalReview::with([
            'proposal.prodi',
            'proposal.ketua',
            'proposal.monev',
            'proposal.finalReport',
        ])
            ->where('reviewer_id', $user->id)
            ->latest()
            ->get();

        $activeReviews = $allReviews->reject(fn (ProposalReview $r) => $r->isRejected())->values();

        $menungguCount = $activeReviews
            ->filter(fn (ProposalReview $r) => $r->status_review === ProposalReview::STATUS_MENUNGGU && $r->disetujui_review_at === null)
            ->count();

        $sedangDinilaiCount = $activeReviews
            ->filter(fn (ProposalReview $r) => $r->status_review !== ProposalReview::STATUS_SELESAI && $r->disetujui_review_at !== null)
            ->count();

        $selesaiCount = $activeReviews
            ->where('status_review', ProposalReview::STATUS_SELESAI)
            ->count();

        $ditolakCount = $allReviews
            ->filter(fn (ProposalReview $r) => $r->isRejected())
            ->count();

        $mendekatiTenggat = $activeReviews
            ->filter(function (ProposalReview $r) {
                if ($r->status_review === ProposalReview::STATUS_SELESAI || ! $r->batas_waktu_review) {
                    return false;
                }

                return $r->batas_waktu_review->lessThanOrEqualTo(now()->addDays(3)->endOfDay());
            })
            ->sortBy('batas_waktu_review')
            ->values();

        $stats = [
            'total_penugasan' => $activeReviews->count(),
            'menunggu' => $menungguCount,
            'sedang_dinilai' => $sedangDinilaiCount,
            'selesai' => $selesaiCount,
            'ditolak' => $ditolakCount,
            'mendekati_tenggat' => $mendekatiTenggat->count(),
        ];

        $filtered = $allReviews->filter(function (ProposalReview $r) use ($tab, $tahap, $status, $search) {
            if (! $r->proposal) {
                return false;
            }

            // Status filter (bawaan 'aktif' menyembunyikan penugasan ditolak)
            if ($status === 'ditolak') {
                if (! $r->isRejected()) {
                    return false;
                }
            } else {
                if ($r->isRejected()) {
                    return false;
                }

                if ($status === 'menunggu' && ! ($r->status_review === ProposalReview::STATUS_MENUNGGU && $r->disetujui_review_at === null)) {
                    return false;
                }

                if ($status === 'proses' && ! ($r->status_review !== ProposalReview::STATUS_SELESAI && $r->disetujui_review_at !== null)) {
                    return false;
                }

                if ($status === 'selesai' && $r->status_review !== ProposalReview::STATUS_SELESAI) {
                    return false;
                }
            }

            // Filter Bidang
            if ($tab !== 'semua' && $r->proposal->jenis !== $tab) {
                return false;
            }

            // Filter Tahap
            $reviewStage = $r->tahap_review ?: ProposalReview::STAGE_PROPOSAL;
            if ($tahap !== 'semua' && $reviewStage !== $tahap) {
                return false;
            }

            // Pencarian Kode, Judul, atau Ketua
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(implode(' ', [
                    $r->proposal->kode_usulan,
                    $r->proposal->judul,
                    $r->proposal->ketua?->name ?? '',
                ]));

                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        return [
            'user' => $user,
            'reviews' => $filtered,
            'stats' => $stats,
            'upcomingDeadlines' => $mendekatiTenggat->take(3),
            'tab' => $tab,
            'tahap' => $tahap,
            'status' => $status,
            'search' => $search,
        ];
    }
}
