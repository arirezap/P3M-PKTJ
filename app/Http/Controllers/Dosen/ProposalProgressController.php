<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\ProposalReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProposalProgressController extends Controller
{
    /**
     * Tampilkan daftar usulan proposal dan pemantauan progres 5 tahap.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $tab = $request->query('tab', 'semua');

        // Query dasar usulan milik pengusul
        $baseQuery = Proposal::where('user_id', $user->id);

        // Hitung statistik untuk masing-masing dari 5 tahapan progres
        $tabCounts = [
            'semua' => (clone $baseQuery)->count(),
            'terkirim' => (clone $baseQuery)->whereIn('status', ['draft', 'diajukan', 'verifikasi_administrasi'])->count(),
            'proses_review' => (clone $baseQuery)->where('status', 'sedang_direview')->count(),
            'revisi' => (clone $baseQuery)->where('status', 'revisi')->count(),
            'diterima_ditolak' => (clone $baseQuery)->whereIn('status', ['diterima', 'ditolak'])->count(),
            'selesai' => (clone $baseQuery)->whereIn('status', ['pelaksanaan', 'laporan_akhir', 'archive'])->count(),
        ];

        // Terapkan filter tab aktif
        $proposalsQuery = (clone $baseQuery)->with(['prodi', 'reviews.reviewer'])->latest();

        match ($tab) {
            'terkirim' => $proposalsQuery->whereIn('status', ['draft', 'diajukan', 'verifikasi_administrasi']),
            'proses_review' => $proposalsQuery->where('status', 'sedang_direview'),
            'revisi' => $proposalsQuery->where('status', 'revisi'),
            'diterima_ditolak' => $proposalsQuery->whereIn('status', ['diterima', 'ditolak']),
            'selesai' => $proposalsQuery->whereIn('status', ['pelaksanaan', 'laporan_akhir', 'archive']),
            default => null,
        };

        $proposals = $proposalsQuery->paginate(10)->withQueryString();

        // Pemenuhan peran ganda: Periksa apakah dosen juga terdaftar sebagai reviewer
        $isReviewer = $user->isReviewer();
        $pendingReviewCount = 0;
        $totalReviewCount = 0;

        if ($isReviewer) {
            $pendingReviewCount = ProposalReview::where('reviewer_id', $user->id)
                ->where('status_review', 'menunggu')
                ->count();
            $totalReviewCount = ProposalReview::where('reviewer_id', $user->id)->count();
        }

        return view('dosen.proposals.progress.index', compact(
            'proposals',
            'tab',
            'tabCounts',
            'isReviewer',
            'pendingReviewCount',
            'totalReviewCount',
            'user'
        ));
    }

    /**
     * Tampilkan detail pelacakan progres 5 tahap proposal tertentu.
     */
    public function show(Proposal $proposal): View
    {
        $this->authorizeAccess($proposal);

        $proposal->load(['prodi', 'members', 'budgets', 'reviews.reviewer', 'collaboration']);

        // Tentukan tahap aktif 1 s.d 5
        $currentStage = match ($proposal->status) {
            'draft', 'diajukan', 'verifikasi_administrasi' => 1,
            'sedang_direview' => 2,
            'revisi' => 3,
            'diterima', 'ditolak' => 4,
            'pelaksanaan', 'laporan_akhir', 'archive' => 5,
            default => 1,
        };

        $latestReview = $proposal->reviews()->latest()->first();

        // Data peran ganda
        $user = Auth::user();
        $isReviewer = $user->isReviewer();
        $pendingReviewCount = $isReviewer
            ? ProposalReview::where('reviewer_id', $user->id)->where('status_review', 'menunggu')->count()
            : 0;

        return view('dosen.proposals.progress.show', compact(
            'proposal',
            'currentStage',
            'latestReview',
            'isReviewer',
            'pendingReviewCount'
        ));
    }

    /**
     * Unggah berkas revisi naskah proposal PDF dan kirimkan kembali ke tahap review.
     */
    public function uploadRevision(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if ($proposal->status !== 'revisi') {
            return back()->with('error', 'Usulan tidak dalam status revisi.');
        }

        $request->validate([
            'file_revisi' => 'required|file|mimes:pdf|max:10240',
            'catatan_pengusul' => 'nullable|string|max:1000',
        ], [
            'file_revisi.required' => 'Wajib memilih berkas revisi naskah proposal format PDF.',
            'file_revisi.mimes' => 'Berkas perbaikan wajib berformat PDF (.pdf).',
            'file_revisi.max' => 'Ukuran berkas perbaikan maksimal 10 MB.',
        ]);

        if ($proposal->file_revisi && Storage::disk('public')->exists($proposal->file_revisi)) {
            Storage::disk('public')->delete($proposal->file_revisi);
        }

        $filePath = $request->file('file_revisi')->store('proposals_revisi', 'public');

        $catatanTambahan = '';
        if ($request->filled('catatan_pengusul')) {
            $catatanTambahan = "\n[Catatan Dosen Pengusul]: ".trim($request->input('catatan_pengusul'));
        }

        $proposal->update([
            'file_revisi' => $filePath,
            'status' => 'sedang_direview',
            'catatan_admin' => $proposal->catatan_admin ? ($proposal->catatan_admin.$catatanTambahan) : $catatanTambahan,
        ]);

        return redirect()->route('dosen.proposals.progress.show', $proposal)->with('success', 'Naskah perbaikan proposal berhasil diunggah. Usulan kini telah kembali masuk ke Tahap 2 (Proses Review) untuk dinilai oleh tim penilai.');
    }

    /**
     * Pastikan proposal dimiliki oleh dosen yang sedang login.
     */
    private function authorizeAccess(Proposal $proposal): void
    {
        if ($proposal->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk memantau usulan pengusul lain.');
        }
    }
}
