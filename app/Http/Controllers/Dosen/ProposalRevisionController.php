<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\ProposalReview;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProposalRevisionController extends Controller
{
    /**
     * Alihkan rute daftar revisi proposal lama secara aman ke halaman terpadu Usulan & Kegiatan Saya.
     */
    public function index(Request $request): RedirectResponse
    {
        $tab = (string) $request->query('tab', 'perlu_revisi');
        $fase = $tab === 'riwayat' ? 'proposal' : 'revisi';

        return redirect()->route('dosen.activities.index', array_filter([
            'fase' => $fase,
            'search' => $request->query('search'),
        ]));
    }

    /**
     * Formulir mandiri pengunggahan naskah revisi proposal spesifik.
     */
    public function show(Proposal $proposal): View|RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if ($proposal->status !== 'revisi') {
            return redirect()->route('dosen.proposals.revisi.index')
                ->with('info', 'Usulan '.$proposal->kode_usulan.' saat ini tidak sedang berstatus revisi.');
        }

        $proposal->load(['prodi', 'reviews.reviewer']);
        $latestReview = $proposal->reviews->sortByDesc('created_at')->first();

        $now = Carbon::now();
        $deadline = $latestReview?->batas_waktu_review
            ? Carbon::parse($latestReview->batas_waktu_review)->endOfDay()
            : $proposal->updated_at->copy()->addDays(7)->endOfDay();

        $diffHours = $now->diffInHours($deadline, false);
        $sisaHari = (int) ceil($diffHours / 24);
        $isExpired = $diffHours < 0;

        return view('dosen.proposals.revisi.show', compact(
            'proposal',
            'latestReview',
            'deadline',
            'sisaHari',
            'isExpired'
        ));
    }

    /**
     * Simpan berkas revisi proposal format PDF dan alihkan status usulan.
     */
    public function store(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if ($proposal->status !== 'revisi') {
            return redirect()->route('dosen.proposals.revisi.index')
                ->with('error', 'Usulan tidak dalam status revisi.');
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

        return redirect()->route('dosen.proposals.revisi.index')
            ->with('success', 'Naskah revisi proposal '.$proposal->kode_usulan.' berhasil diunggah dan disimpan dalam batas waktu. Usulan kini masuk kembali ke tahap penilaian reviewer.');
    }

    /**
     * Otorisasi kepemilikan usulan oleh dosen login.
     */
    private function authorizeAccess(Proposal $proposal): void
    {
        if ($proposal->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang mengunggah revisi usulan pengusul lain.');
        }
    }
}
