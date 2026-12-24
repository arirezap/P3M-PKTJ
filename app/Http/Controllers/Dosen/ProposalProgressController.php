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
     * Alihkan rute daftar progres proposal lama secara aman ke halaman terpadu Usulan & Kegiatan Saya.
     */
    public function index(Request $request): RedirectResponse
    {
        $tab = (string) $request->query('tab', 'semua');

        $fase = match ($tab) {
            'revisi' => 'revisi',
            'selesai' => 'selesai',
            default => 'proposal',
        };

        return redirect()->route('dosen.activities.index', array_filter([
            'fase' => $fase,
            'search' => $request->query('search'),
        ]));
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
            'batas_waktu_revisi' => null,
            'catatan_admin' => $proposal->catatan_admin ? ($proposal->catatan_admin.$catatanTambahan) : $catatanTambahan,
        ]);

        $proposal->reopenStageReviewsForRevision(ProposalReview::STAGE_PROPOSAL);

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
