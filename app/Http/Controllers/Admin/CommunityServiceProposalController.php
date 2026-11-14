<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityServiceProposalController extends Controller
{
    /**
     * Menampilkan daftar usulan pengabdian kepada masyarakat (PkM), penugasan reviewer,
     * serta pemantauan seluruh progres kegiatan dari submission hingga archive.
     */
    public function index(Request $request): View
    {
        $query = Proposal::with(['prodi', 'ketua', 'reviews.reviewer', 'monev', 'finalReport'])
            ->pengabdian()
            ->latest('id');

        // 4 Menu/Tab Utama Sesuai Dokumen Acuan PDF Halaman 3-4
        $selectedTab = $request->query('tab', 'masuk');
        if ($selectedTab === 'belum_ditugaskan') {
            $query->whereIn('status', ['diajukan', 'verifikasi_administrasi'])
                ->whereDoesntHave('reviews')
                ->reorder()
                ->oldest('created_at');
        } elseif ($selectedTab === 'sedang_ditugaskan') {
            $query->where(function ($q) {
                $q->where('status', 'sedang_direview')
                    ->orWhere(function ($sub) {
                        $sub->whereIn('status', ['verifikasi_administrasi', 'revisi'])
                            ->whereHas('reviews');
                    })
                    ->orWhere(function ($sub) {
                        $sub->where('status', 'pelaksanaan')
                            ->whereHas('monev', function ($m) {
                                $m->whereIn('status_monev', ProposalMonev::PENDING_ASSESSMENT_STATUSES);
                            });
                    })
                    ->orWhereHas('finalReport', function ($f) {
                        $f->whereIn('status_laporan', ['diajukan', 'dalam_review', 'revisi']);
                    });
            });
        } elseif ($selectedTab === 'arsip') {
            $query->where('status', 'archive');
        }

        // Filter Tahapan / Status Siklus
        $selectedStatus = $request->query('status', 'semua');
        if ($selectedStatus !== 'semua' && ! empty($selectedStatus)) {
            if ($selectedStatus === 'butuh_reviewer') {
                $query->whereIn('status', ['diajukan', 'verifikasi_administrasi'])
                    ->whereDoesntHave('reviews');
            } elseif ($selectedStatus === 'aktif') {
                $query->whereNotIn('status', ['draft', 'ditolak', 'archive']);
            } else {
                $query->where('status', $selectedStatus);
            }
        }

        // Filter Program Studi (3 Program Studi PKTJ: D4 RSTJ, D4 TRO, D3 TO)
        $selectedProdi = $request->query('prodi', 'semua');
        if ($selectedProdi !== 'semua' && ! empty($selectedProdi)) {
            $query->whereHas('prodi', function ($q) use ($selectedProdi) {
                if (is_numeric($selectedProdi)) {
                    $q->where('id', $selectedProdi);
                } else {
                    $q->where('kode_prodi', strtoupper($selectedProdi));
                }
            });
        }

        // Filter Kelengkapan 3 Jenis Berkas (Proposal, Monev, Laporan Kegiatan)
        $selectedBerkas = $request->query('berkas', 'semua');
        if ($selectedBerkas === 'proposal') {
            $query->whereNotNull('file_proposal');
        } elseif ($selectedBerkas === 'monev') {
            $query->whereHas('monev');
        } elseif ($selectedBerkas === 'laporan') {
            $query->whereHas('finalReport', function ($f) {
                $f->where('status_laporan', '!=', 'draft');
            });
        }

        // Filter Tahun Anggaran
        $selectedYear = $request->query('tahun', 'semua');
        if ($selectedYear !== 'semua' && ! empty($selectedYear)) {
            $query->where('tahun_anggaran', $selectedYear);
        }

        // Pencarian Kata Kunci Judul / Kode Usulan / Nama Pengusul
        $searchQuery = trim($request->query('search', ''));
        if (! empty($searchQuery)) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('judul', 'like', "%{$searchQuery}%")
                    ->orWhere('kode_usulan', 'like', "%{$searchQuery}%")
                    ->orWhereHas('ketua', function ($userQuery) use ($searchQuery) {
                        $userQuery->where('name', 'like', "%{$searchQuery}%");
                    });
            });
        }

        $proposals = $query->paginate(12)->withQueryString();

        // 3 Program Studi PKTJ
        $prodis = Prodi::where('status_aktif', true)->orderBy('id')->get();

        // Daftar Reviewer Aktif untuk Penugasan PkM
        $reviewers = User::activeReviewers()
            ->with('prodi')
            ->orderBy('name')
            ->get();

        // Statistik Pipeline Siklus Hidup PkM (Submission hingga Archive)
        $stats = [
            'total' => Proposal::pengabdian()->count(),
            'submission' => Proposal::pengabdian()->where('status', 'diajukan')->count(),
            'verifikasi' => Proposal::pengabdian()->where('status', 'verifikasi_administrasi')->count(),
            'review' => Proposal::pengabdian()->where('status', 'sedang_direview')->count(),
            'revisi' => Proposal::pengabdian()->where('status', 'revisi')->count(),
            'diterima' => Proposal::pengabdian()->where('status', 'diterima')->count(),
            'pelaksanaan' => Proposal::pengabdian()->where('status', 'pelaksanaan')->count(),
            'archive' => Proposal::pengabdian()->where('status', 'archive')->count(),
            'ditolak' => Proposal::pengabdian()->where('status', 'ditolak')->count(),
            'butuh_reviewer' => Proposal::pengabdian()
                ->whereIn('status', ['diajukan', 'verifikasi_administrasi'])
                ->whereDoesntHave('reviews')
                ->count(),
        ];

        $availableYears = Proposal::pengabdian()
            ->select('tahun_anggaran')
            ->distinct()
            ->orderByDesc('tahun_anggaran')
            ->pluck('tahun_anggaran');

        $tabCounts = [
            'masuk' => Proposal::pengabdian()->count(),
            'belum_ditugaskan' => Proposal::pengabdian()
                ->whereIn('status', ['diajukan', 'verifikasi_administrasi'])
                ->whereDoesntHave('reviews')
                ->count(),
            'sedang_ditugaskan' => Proposal::pengabdian()
                ->where(function ($q) {
                    $q->where('status', 'sedang_direview')
                        ->orWhere(function ($sub) {
                            $sub->whereIn('status', ['verifikasi_administrasi', 'revisi'])
                                ->whereHas('reviews');
                        })
                        ->orWhere(function ($sub) {
                            $sub->where('status', 'pelaksanaan')
                                ->whereHas('monev', function ($m) {
                                    $m->whereIn('status_monev', ProposalMonev::PENDING_ASSESSMENT_STATUSES);
                                });
                        })
                        ->orWhereHas('finalReport', function ($f) {
                            $f->whereIn('status_laporan', ['diajukan', 'dalam_review', 'revisi']);
                        });
                })->count(),
            'arsip' => Proposal::pengabdian()->where('status', 'archive')->count(),
        ];

        return view('admin.pengabdian.index', compact(
            'proposals',
            'prodis',
            'reviewers',
            'stats',
            'tabCounts',
            'selectedTab',
            'selectedStatus',
            'selectedProdi',
            'selectedBerkas',
            'selectedYear',
            'searchQuery',
            'availableYears'
        ));
    }

    /**
     * Menugaskan reviewer untuk usulan proposal pengabdian kepada masyarakat.
     */
    public function assignReviewer(Request $request, Proposal $proposal): RedirectResponse
    {
        if ($proposal->jenis !== 'pengabdian') {
            return back()->with('error', 'Proposal ini bukan merupakan usulan bidang pengabdian kepada masyarakat.');
        }

        $validated = $request->validate([
            'reviewer_id' => ['required', 'exists:users,id'],
            'batas_waktu_review' => ['nullable', 'date', 'after_or_equal:today'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'reviewer_id.required' => 'Silakan pilih penilai (reviewer) yang akan ditugaskan.',
            'reviewer_id.exists' => 'Reviewer yang dipilih tidak valid dalam sistem.',
            'batas_waktu_review.date' => 'Format batas waktu penilaian tidak valid.',
            'batas_waktu_review.after_or_equal' => 'Batas waktu penilaian minimal hari ini atau setelahnya.',
        ]);

        // Cek penugasan ganda reviewer yang sama (kecuali saat Monev baru terkirim menunggu aktivasi penilaian)
        $proposal->loadMissing('monev');
        $hasSubmittedMonev = $proposal->monev
            && in_array($proposal->monev->status_monev, ['terkirim', 'diajukan'], true);

        $existing = ProposalReview::where('proposal_id', $proposal->id)
            ->where('reviewer_id', $validated['reviewer_id'])
            ->first();

        if ($existing && ! $hasSubmittedMonev) {
            return back()->with('error', 'Reviewer tersebut telah ditugaskan pada usulan PkM ini.');
        }

        if (! $existing) {
            ProposalReview::create([
                'proposal_id' => $proposal->id,
                'reviewer_id' => $validated['reviewer_id'],
                'status_review' => 'menunggu',
                'batas_waktu_review' => $validated['batas_waktu_review'] ?? now()->addDays(14)->toDateString(),
            ]);
        } elseif (! empty($validated['batas_waktu_review'])) {
            $existing->update([
                'batas_waktu_review' => $validated['batas_waktu_review'],
            ]);
        }

        $proposal->monev?->startAssessmentIfSubmitted();

        // Update status proposal menjadi sedang_direview jika masih tahap diajukan / verifikasi
        $updateData = [];
        if (in_array($proposal->status, ['diajukan', 'verifikasi_administrasi'])) {
            $updateData['status'] = 'sedang_direview';
        }
        if (! empty($validated['catatan_admin'])) {
            $updateData['catatan_admin'] = $validated['catatan_admin'];
        }

        if (! empty($updateData)) {
            $proposal->update($updateData);
        }

        return back()->with('success', "Reviewer berhasil ditugaskan untuk usulan PkM {$proposal->kode_usulan}.");
    }

    /**
     * Memperbarui status tahapan siklus usulan pengabdian.
     */
    public function updateStatus(Request $request, Proposal $proposal): RedirectResponse
    {
        if ($proposal->jenis !== 'pengabdian') {
            return back()->with('error', 'Proposal ini bukan merupakan usulan bidang pengabdian kepada masyarakat.');
        }

        $validated = $request->validate([
            'status' => [
                'required',
                'in:diajukan,verifikasi_administrasi,sedang_direview,revisi,diterima,ditolak,pelaksanaan,archive',
            ],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status tahapan wajib dipilih.',
            'status.in' => 'Status tahapan yang dipilih tidak valid.',
        ]);

        $proposal->update($validated);

        if (in_array($validated['status'], ['diterima', 'archive'])) {
            $proposal->syncWithCommunityService();
            $proposal->syncWithCommunityServiceOutputs();
            $proposal->syncWithCollaboration();
        }

        return back()->with('success', "Status usulan PkM {$proposal->kode_usulan} berhasil diperbarui.");
    }

    /**
     * Memindahkan kegiatan pengabdian masyarakat yang telah tuntas ke status Archive (Arsip).
     */
    public function archive(Request $request, Proposal $proposal): RedirectResponse
    {
        if ($proposal->jenis !== 'pengabdian') {
            return back()->with('error', 'Proposal ini bukan merupakan usulan bidang pengabdian kepada masyarakat.');
        }

        $proposal->update([
            'status' => 'archive',
            'catatan_admin' => $request->input('catatan_admin', 'Kegiatan PkM telah selesai dan diarsipkan.'),
        ]);

        $proposal->syncWithCommunityService();
        $proposal->syncWithCommunityServiceOutputs();
        $proposal->syncWithCollaboration();

        return back()->with('success', "Kegiatan PkM {$proposal->kode_usulan} berhasil diarsipkan (Archive).");
    }

    /**
     * Memulihkan kegiatan pengabdian masyarakat dari status Archive (Arsip) kembali ke tahap Pelaksanaan.
     */
    public function restore(Request $request, Proposal $proposal): RedirectResponse
    {
        if ($proposal->jenis !== 'pengabdian') {
            return back()->with('error', 'Proposal ini bukan merupakan usulan bidang pengabdian kepada masyarakat.');
        }

        $proposal->update([
            'status' => 'pelaksanaan',
            'catatan_admin' => $request->input('catatan_admin', 'Status arsip dibuka kembali oleh admin untuk penyesuaian administratif.'),
        ]);

        $proposal->syncWithCommunityService();
        $proposal->syncWithCommunityServiceOutputs();
        $proposal->syncWithCollaboration();

        return back()->with('success', "Kegiatan PkM {$proposal->kode_usulan} berhasil dipulihkan dari arsip ke tahap pelaksanaan.");
    }

    /**
     * Cetak lembar rekapitulasi capaian dan arsip kegiatan PkM (Printable Sheet).
     */
    public function print(Proposal $proposal): View
    {
        if ($proposal->jenis !== 'pengabdian') {
            abort(404);
        }

        $proposal->load([
            'prodi',
            'ketua.prodi',
            'members',
            'budgets',
            'reviews.reviewer.prodi',
            'monev',
            'finalReport',
        ]);

        return view('admin.proposals.print', compact('proposal'));
    }
}
