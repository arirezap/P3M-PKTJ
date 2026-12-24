<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Services\InAppNotificationService;
use App\Services\ReviewerAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProposalReviewController extends Controller
{
    /**
     * Tampilkan formulir lembar penilaian usulan untuk reviewer yang ditugaskan.
     */
    public function show(ProposalReview $review): View
    {
        if ($review->reviewer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menilai usulan ini.');
        }

        // Inisialisasi batas waktu review default jika belum ada (H+7)
        if (! $review->batas_waktu_review) {
            $review->update([
                'batas_waktu_review' => now()->addDays(7)->toDateString(),
            ]);
        }

        $review->load([
            'proposal.prodi',
            'proposal.ketua',
            'proposal.members',
            'proposal.budgets',
            'proposal.monev',
            'proposal.finalReport',
        ]);

        $rubric = $review->resolveRubricForStage(ProposalReview::STAGE_PROPOSAL);
        $isRubricLocked = $review->hasLockedRubricSnapshot(ProposalReview::STAGE_PROPOSAL);
        $scoreScale = ProposalReview::SCORE_SCALE;
        $savedScores = $review->stageDetailScores(ProposalReview::STAGE_PROPOSAL);

        return view('reviewer.reviews.show', compact('review', 'rubric', 'isRubricLocked', 'scoreScale', 'savedScores'));
    }

    /**
     * Setujui penugasan telaah usulan pada tahap Permintaan (PDF Hal. 16 & 18).
     */
    public function agreeReview(Request $request, ProposalReview $review): RedirectResponse
    {
        if ($review->reviewer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menyetujui penugasan ini.');
        }

        if ($review->isRejected()) {
            return redirect()->route('reviewer.reviews.show', $review)
                ->with('error', 'Penugasan ini telah Anda tolak sebelumnya sehingga tidak dapat disetujui.');
        }

        $request->validate([
            'persetujuan_komitmen' => ['required'],
        ], [
            'persetujuan_komitmen.required' => 'Anda wajib mencentang persetujuan kesediaan menelaah usulan secara objektif.',
        ]);

        $review->update([
            'disetujui_review_at' => now(),
            'persetujuan_komitmen' => true,
            'batas_waktu_review' => $review->batas_waktu_review ?? now()->addDays(7)->toDateString(),
        ]);

        $targetRoute = match ($review->tahap_review) {
            ProposalReview::STAGE_MONEV => 'reviewer.reviews.monev.show',
            ProposalReview::STAGE_FINAL_REPORT => 'reviewer.reviews.final-report.show',
            default => 'reviewer.reviews.show',
        };

        return redirect()->route($targetRoute, $review)
            ->with('success', "Penugasan tahap {$review->stageLabel()} untuk usulan {$review->proposal->kode_usulan} telah disetujui. Silakan lengkapi lembar penilaian.");
    }

    /**
     * Tolak penugasan penilaian (hanya saat status Menunggu Konfirmasi) dengan alasan wajib.
     */
    public function rejectReview(Request $request, ProposalReview $review, ReviewerAssignmentService $assignmentService): RedirectResponse
    {
        if ($review->reviewer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menolak penugasan ini.');
        }

        if (! $review->canBeRejected()) {
            return redirect()->route('reviewer.reviews.show', $review)
                ->with('error', 'Penugasan hanya dapat ditolak saat status masih Menunggu Konfirmasi (sebelum Anda menyetujui kesediaan menilai).');
        }

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan penugasan wajib diisi.',
            'alasan_penolakan.min' => 'Alasan penolakan minimal berisi 10 karakter agar jelas bagi Admin P3M.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        try {
            $assignmentService->reject($review, $validated['alasan_penolakan']);
        } catch (ValidationException $e) {
            $firstMessage = collect($e->errors())->flatten()->first() ?? 'Penolakan penugasan tidak dapat diproses.';

            return redirect()->route('reviewer.reviews.show', $review)
                ->with('error', $firstMessage)
                ->withErrors($e->errors());
        }

        $kodeUsulan = $review->proposal?->kode_usulan ?? '-';

        return redirect()->route('reviewer.dashboard')
            ->with('success', "Penugasan tahap {$review->stageLabel()} untuk usulan {$kodeUsulan} telah ditolak dan dikembalikan ke antrean Admin P3M.");
    }

    /**
     * Simpan hasil evaluasi rubrik penilaian baku (skala 1-7), catatan revisi, dan rekomendasi reviewer.
     */
    public function update(Request $request, ProposalReview $review): RedirectResponse
    {
        if ($review->reviewer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menilai usulan ini.');
        }

        if ($review->isRejected()) {
            return redirect()->route('reviewer.reviews.show', $review)
                ->with('error', 'Penugasan ini telah ditolak sehingga tidak dapat dinilai.');
        }

        if (! $review->isAccepted()) {
            return redirect()->route('reviewer.reviews.show', $review)
                ->with('error', 'Silakan setujui kesediaan menilai pada bagian Konfirmasi Kesediaan terlebih dahulu sebelum mengisi atau mengirim penilaian.');
        }

        $proposal = $review->proposal;
        $rubric = $review->resolveRubricForStage(ProposalReview::STAGE_PROPOSAL);
        $isDraft = $request->input('action_type') === 'draft';

        // Validasi Rubrik Skor Baku 6 Tingkat: 1, 2, 3, 5, 6, 7 (Skor 4 ditiadakan)
        $rules = [
            'action_type' => ['nullable', 'in:draft,selesai'],
            'rekomendasi' => $isDraft
                ? ['nullable', 'in:diterima,revisi,diterima_dengan_revisi,ditolak']
                : ['required', 'in:diterima,revisi,diterima_dengan_revisi,ditolak'],
            'catatan_reviewer' => $isDraft
                ? ['nullable', 'string']
                : ['required', 'string', 'min:10'],
            'file_catatan_revisi' => ['nullable', 'file', 'mimes:doc,docx,pdf', 'max:10240'],
            'persetujuan_komitmen' => $isDraft ? ['nullable'] : ['required'],
            'konfirmasi_hasil' => ['nullable', 'in:setuju,tidak_setuju'],
        ];

        foreach ($rubric as $item) {
            $rules[$item['key']] = $isDraft
                ? ['nullable', 'in:1,2,3,5,6,7']
                : ['required', 'in:1,2,3,5,6,7'];
        }

        $validated = $request->validate($rules, [
            'in' => 'Skor penilaian wajib menggunakan skala mutu baku: 1, 2, 3, 5, 6, atau 7 (skor 4 ditiadakan).',
            'rekomendasi.required' => 'Pilih rekomendasi hasil telaah usulan.',
            'catatan_reviewer.required' => 'Komentar Penilai (catatan evaluasi) wajib diisi.',
            'catatan_reviewer.min' => 'Komentar Penilai minimal berisi 10 karakter untuk panduan pengusul.',
            'persetujuan_komitmen.required' => 'Anda wajib mencentang pernyataan integritas dan konfirmasi penyelesaian telaah.',
            'konfirmasi_hasil.in' => 'Pilihan konfirmasi tidak valid.',
        ]);

        if (! $isDraft && (($validated['konfirmasi_hasil'] ?? 'setuju') === 'tidak_setuju')) {
            return back()->withInput()->withErrors([
                'konfirmasi_hasil' => 'Anda wajib memilih konfirmasi "Setuju" untuk menyelesaikan penyerahan telaah usulan.',
            ]);
        }

        $existingDetail = is_array($review->detail_nilai) ? $review->detail_nilai : [];
        $nonProposalDetail = collect($existingDetail)
            ->filter(fn ($val, $key) => ! (is_string($key) && str_starts_with($key, 'kriteria_')))
            ->all();

        $skorItems = [];
        foreach ($rubric as $item) {
            $key = $item['key'];
            if (isset($validated[$key]) && $validated[$key] !== null && $validated[$key] !== '') {
                $skorItems[$key] = (int) $validated[$key];
            }
        }

        $totalSkor = ProposalReview::calculateWeightedScore($rubric, $skorItems);

        // Unggah Berkas Tabel Catatan Revisi jika ada
        $fileRevisiPath = $review->file_catatan_revisi;
        if ($request->hasFile('file_catatan_revisi')) {
            if ($fileRevisiPath && Storage::disk('public')->exists($fileRevisiPath)) {
                Storage::disk('public')->delete($fileRevisiPath);
            }
            $fileRevisiPath = $request->file('file_catatan_revisi')->store('review_revisi_docs', 'public');
        }

        $rekomendasi = $validated['rekomendasi'] ?? $review->rekomendasi;
        if ($rekomendasi === 'diterima_dengan_revisi') {
            $rekomendasi = 'revisi';
        }

        if ($isDraft) {
            $draftDetail = ProposalReview::clearRubricSnapshot(
                array_merge($nonProposalDetail, $skorItems),
                ProposalReview::STAGE_PROPOSAL
            );

            $review->update([
                'detail_nilai' => $draftDetail,
                'total_skor' => $totalSkor,
                'catatan_reviewer' => $validated['catatan_reviewer'] ?? $review->catatan_reviewer,
                'file_catatan_revisi' => $fileRevisiPath,
                'rekomendasi' => $rekomendasi,
                'status_review' => ProposalReview::STATUS_PROSES,
                'persetujuan_komitmen' => $request->boolean('persetujuan_komitmen', (bool) $review->persetujuan_komitmen),
                'konfirmasi_hasil' => 'tidak_setuju',
                'disetujui_review_at' => $review->disetujui_review_at ?? now(),
            ]);

            return redirect()->route('reviewer.reviews.show', $review)
                ->with('success', "Draf penilaian usulan {$proposal->kode_usulan} berhasil disimpan. Klik Kirim Penilaian jika telaah sudah final.");
        }

        $finalDetail = ProposalReview::attachRubricSnapshot(
            array_merge($nonProposalDetail, $skorItems),
            ProposalReview::STAGE_PROPOSAL,
            $rubric
        );

        $review->update([
            'detail_nilai' => $finalDetail,
            'total_skor' => $totalSkor,
            'catatan_reviewer' => $validated['catatan_reviewer'],
            'file_catatan_revisi' => $fileRevisiPath,
            'rekomendasi' => $rekomendasi,
            'status_review' => ProposalReview::STATUS_SELESAI,
            'persetujuan_komitmen' => true,
            'konfirmasi_hasil' => $validated['konfirmasi_hasil'] ?? 'setuju',
            'disetujui_review_at' => $review->disetujui_review_at ?? now(),
            'tanggal_review' => now(),
        ]);

        app(InAppNotificationService::class)->notifyAdminsReviewCompleted($review);

        return redirect()->route('reviewer.reviews.show', $review)
            ->with('success', "Penilaian usulan {$proposal->kode_usulan} berhasil disimpan dan diteruskan ke antrean keputusan Admin P3M.");
    }

    /**
     * Tampilkan formulir evaluasi instrumen Monev oleh reviewer (PDF Hal. 17 & 19).
     */
    public function monevShow(ProposalReview $review): View|RedirectResponse
    {
        if ($review->reviewer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menilai monev usulan ini.');
        }

        if ($review->isRejected()) {
            return redirect()->route('reviewer.reviews.show', $review)
                ->with('error', 'Penugasan ini telah ditolak sehingga penilaian Monev tidak tersedia.');
        }

        $proposal = $review->proposal->load(['monev', 'prodi', 'ketua']);
        $monev = $proposal->monev;

        if (! $monev) {
            abort(404, 'Instrumen Monev belum diisi oleh pengusul.');
        }

        $rubric = $review->resolveRubricForStage(ProposalReview::STAGE_MONEV);
        $isRubricLocked = $review->hasLockedRubricSnapshot(ProposalReview::STAGE_MONEV);
        $scoreScale = ProposalReview::SCORE_SCALE;
        $savedScores = $review->stageDetailScores(ProposalReview::STAGE_MONEV);
        $mcSchema = ProposalMonev::multipleChoiceSchema($proposal->jenis);
        $essaySchema = ProposalMonev::essaySchema($proposal->jenis);

        return view('reviewer.reviews.monev', compact('review', 'proposal', 'monev', 'rubric', 'isRubricLocked', 'scoreScale', 'savedScores', 'mcSchema', 'essaySchema'));
    }

    /**
     * Simpan hasil evaluasi 7 komponen Monev (skala 1-7) dan masukan reviewer.
     */
    public function monevUpdate(Request $request, ProposalReview $review): RedirectResponse
    {
        if ($review->reviewer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menilai monev usulan ini.');
        }

        if ($review->isRejected()) {
            return redirect()->route('reviewer.reviews.show', $review)
                ->with('error', 'Penugasan ini telah ditolak sehingga penilaian Monev tidak dapat dikirim.');
        }

        if (! $review->isAccepted()) {
            return redirect()->route('reviewer.reviews.monev.show', $review)
                ->with('error', 'Silakan setujui kesediaan menilai pada bagian Konfirmasi Kesediaan terlebih dahulu sebelum mengisi atau mengirim penilaian.');
        }

        $proposal = $review->proposal;
        $monev = $proposal->monev;

        if (! $monev) {
            abort(404, 'Instrumen Monev belum diisi oleh pengusul.');
        }

        $rubric = $review->resolveRubricForStage(ProposalReview::STAGE_MONEV);
        $isDraft = $request->input('action_type') === 'draft';

        $rules = [
            'action_type' => ['nullable', 'in:draft,selesai'],
            'catatan_reviewer' => $isDraft ? ['nullable', 'string'] : ['required', 'string', 'min:10'],
            'konfirmasi_hasil' => ['nullable', 'in:setuju,tidak_setuju'],
        ];

        foreach ($rubric as $item) {
            $rules[$item['key']] = $isDraft
                ? ['nullable', 'in:1,2,3,5,6,7']
                : ['required', 'in:1,2,3,5,6,7'];
        }

        $validated = $request->validate($rules, [
            'in' => 'Skor penilaian Monev wajib menggunakan skala baku: 1, 2, 3, 5, 6, atau 7 (skor 4 ditiadakan).',
            'catatan_reviewer.required' => 'Komentar Penilai (catatan evaluasi Monev) wajib diisi.',
            'catatan_reviewer.min' => 'Komentar Penilai Monev minimal berisi 10 karakter.',
        ]);

        $konfirmasiHasil = $isDraft ? 'tidak_setuju' : ($validated['konfirmasi_hasil'] ?? 'setuju');
        $isCompleted = (! $isDraft && $konfirmasiHasil === 'setuju');

        $skorItems = [];
        foreach ($rubric as $item) {
            $key = $item['key'];
            if (isset($validated[$key]) && $validated[$key] !== null && $validated[$key] !== '') {
                $skorItems[$key] = (int) $validated[$key];
            }
        }

        $totalSkorMonev = ProposalReview::calculateWeightedScore($rubric, $skorItems);

        $detailNilai = is_array($review->detail_nilai) ? $review->detail_nilai : [];
        $detailNilai['monev'] = $skorItems;
        $detailNilai = $isCompleted
            ? ProposalReview::attachRubricSnapshot($detailNilai, ProposalReview::STAGE_MONEV, $rubric)
            : ProposalReview::clearRubricSnapshot($detailNilai, ProposalReview::STAGE_MONEV);

        if ($review->tahap_review === ProposalReview::STAGE_MONEV) {
            $review->update([
                'detail_nilai' => $detailNilai,
                'total_skor' => $totalSkorMonev,
                'catatan_reviewer' => $validated['catatan_reviewer'] ?? $review->catatan_reviewer,
                'status_review' => $isCompleted ? ProposalReview::STATUS_SELESAI : ProposalReview::STATUS_PROSES,
                'disetujui_review_at' => $review->disetujui_review_at ?? now(),
                'persetujuan_komitmen' => $isCompleted ? true : $request->boolean('persetujuan_komitmen', (bool) $review->persetujuan_komitmen),
                'konfirmasi_hasil' => $konfirmasiHasil,
                'tanggal_review' => $isCompleted ? now() : $review->tanggal_review,
            ]);
        } else {
            $review->update(['detail_nilai' => $detailNilai]);
        }

        $allMonevReviewsDone = $isCompleted && $proposal->isStageAwaitingDecision(ProposalReview::STAGE_MONEV);

        $monev->update([
            'total_skor_monev' => $totalSkorMonev,
            'catatan_reviewer' => $validated['catatan_reviewer'] ?? $monev->catatan_reviewer,
            'konfirmasi_hasil' => $konfirmasiHasil,
            'status_monev' => $allMonevReviewsDone ? 'menunggu_keputusan' : 'proses_penilaian',
        ]);

        if ($isDraft) {
            return redirect()->route('reviewer.reviews.monev.show', $review)
                ->with('success', "Draf evaluasi Monev untuk usulan {$proposal->kode_usulan} berhasil disimpan.");
        }

        if (! $isCompleted) {
            return redirect()->route('reviewer.reviews.show', $review)
                ->with('success', "Draf evaluasi Monev untuk usulan {$proposal->kode_usulan} disimpan pada tahap Proses Penilaian.");
        }

        app(InAppNotificationService::class)->notifyAdminsReviewCompleted($review);

        return redirect()->route('reviewer.reviews.show', $review)
            ->with('success', "Penilaian instrumen Monev untuk usulan {$proposal->kode_usulan} berhasil disimpan.");
    }

    /**
     * Tampilkan formulir evaluasi Laporan Akhir oleh reviewer (PDF Hal. 17 & 19).
     */
    public function finalReportShow(ProposalReview $review): View|RedirectResponse
    {
        if ($review->reviewer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menilai laporan akhir usulan ini.');
        }

        if ($review->isRejected()) {
            return redirect()->route('reviewer.reviews.show', $review)
                ->with('error', 'Penugasan ini telah ditolak sehingga penilaian Laporan Akhir tidak tersedia.');
        }

        $proposal = $review->proposal->load(['finalReport', 'prodi', 'ketua', 'budgets']);
        $finalReport = $proposal->finalReport;

        if (! $finalReport) {
            abort(404, 'Dokumen Laporan Akhir belum diunggah oleh pengusul.');
        }

        $rubric = $review->resolveRubricForStage(ProposalReview::STAGE_FINAL_REPORT);
        $isRubricLocked = $review->hasLockedRubricSnapshot(ProposalReview::STAGE_FINAL_REPORT);
        $scoreScale = ProposalReview::SCORE_SCALE;
        $savedScores = $review->stageDetailScores(ProposalReview::STAGE_FINAL_REPORT);

        return view('reviewer.reviews.final-report', compact('review', 'proposal', 'finalReport', 'rubric', 'isRubricLocked', 'scoreScale', 'savedScores'));
    }

    /**
     * Simpan hasil evaluasi 4 kriteria Laporan Akhir (skala 1-7) dan rekomendasi kelulusan.
     */
    public function finalReportUpdate(Request $request, ProposalReview $review): RedirectResponse
    {
        if ($review->reviewer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menilai laporan akhir usulan ini.');
        }

        if ($review->isRejected()) {
            return redirect()->route('reviewer.reviews.show', $review)
                ->with('error', 'Penugasan ini telah ditolak sehingga penilaian Laporan Akhir tidak dapat dikirim.');
        }

        if (! $review->isAccepted()) {
            return redirect()->route('reviewer.reviews.final-report.show', $review)
                ->with('error', 'Silakan setujui kesediaan menilai pada bagian Konfirmasi Kesediaan terlebih dahulu sebelum mengisi atau mengirim penilaian.');
        }

        $proposal = $review->proposal;
        $finalReport = $proposal->finalReport;

        if (! $finalReport) {
            abort(404, 'Dokumen Laporan Akhir belum diunggah oleh pengusul.');
        }

        $rubric = $review->resolveRubricForStage(ProposalReview::STAGE_FINAL_REPORT);
        $isDraft = $request->input('action_type') === 'draft';

        $rules = [
            'action_type' => ['nullable', 'in:draft,selesai'],
            'rekomendasi' => $isDraft ? ['nullable', 'in:revisi,diterima'] : ['required', 'in:revisi,diterima'],
            'file_catatan_revisi' => ['nullable', 'file', 'mimes:doc,docx,pdf', 'max:10240'],
            'catatan_reviewer' => $isDraft ? ['nullable', 'string'] : ['required', 'string', 'min:10'],
            'konfirmasi_hasil' => ['nullable', 'in:setuju,tidak_setuju'],
        ];

        foreach ($rubric as $item) {
            $rules[$item['key']] = $isDraft
                ? ['nullable', 'in:1,2,3,5,6,7']
                : ['required', 'in:1,2,3,5,6,7'];
        }

        $validated = $request->validate($rules, [
            'in' => 'Skor penilaian Laporan Akhir wajib menggunakan skala baku: 1, 2, 3, 5, 6, atau 7 (skor 4 ditiadakan).',
            'rekomendasi.required' => 'Pilih rekomendasi kelulusan Laporan Akhir (Revisi / Diterima).',
            'catatan_reviewer.required' => 'Komentar Penilai (catatan evaluasi Laporan Akhir) wajib diisi.',
            'catatan_reviewer.min' => 'Komentar Penilai Laporan Akhir minimal berisi 10 karakter.',
        ]);

        if (! $isDraft && (($validated['konfirmasi_hasil'] ?? 'setuju') === 'tidak_setuju')) {
            return back()->withInput()->withErrors([
                'konfirmasi_hasil' => 'Anda wajib memilih konfirmasi "Setuju" untuk menyelesaikan penyerahan evaluasi Laporan Akhir.',
            ]);
        }

        // Unggah Berkas Catatan Revisi Laporan Akhir jika ada
        $fileRevisiPath = $finalReport->file_catatan_revisi;
        if ($request->hasFile('file_catatan_revisi')) {
            if ($fileRevisiPath && Storage::disk('public')->exists($fileRevisiPath)) {
                Storage::disk('public')->delete($fileRevisiPath);
            }
            $fileRevisiPath = $request->file('file_catatan_revisi')->store('review_laporan_revisi_docs', 'public');
        }

        $skorItems = [];
        foreach ($rubric as $item) {
            $key = $item['key'];
            if (isset($validated[$key]) && $validated[$key] !== null && $validated[$key] !== '') {
                $skorItems[$key] = (int) $validated[$key];
            }
        }

        $totalSkorLaporan = ProposalReview::calculateWeightedScore($rubric, $skorItems);

        $detailNilai = is_array($review->detail_nilai) ? $review->detail_nilai : [];
        $detailNilai['laporan_akhir'] = $skorItems;
        $detailNilai = $isDraft
            ? ProposalReview::clearRubricSnapshot($detailNilai, ProposalReview::STAGE_FINAL_REPORT)
            : ProposalReview::attachRubricSnapshot($detailNilai, ProposalReview::STAGE_FINAL_REPORT, $rubric);

        if ($isDraft) {
            $finalReport->update([
                'total_skor_laporan' => $totalSkorLaporan,
                'catatan_reviewer' => $validated['catatan_reviewer'] ?? $finalReport->catatan_reviewer,
                'file_catatan_revisi' => $fileRevisiPath,
                'konfirmasi_hasil' => 'tidak_setuju',
                'status_laporan' => 'proses_review',
            ]);

            if ($review->tahap_review === ProposalReview::STAGE_FINAL_REPORT) {
                $review->update([
                    'detail_nilai' => $detailNilai,
                    'total_skor' => $totalSkorLaporan,
                    'catatan_reviewer' => $validated['catatan_reviewer'] ?? $review->catatan_reviewer,
                    'rekomendasi' => $validated['rekomendasi'] ?? $review->rekomendasi,
                    'status_review' => ProposalReview::STATUS_PROSES,
                    'disetujui_review_at' => $review->disetujui_review_at ?? now(),
                    'persetujuan_komitmen' => $request->boolean('persetujuan_komitmen', (bool) $review->persetujuan_komitmen),
                    'konfirmasi_hasil' => 'tidak_setuju',
                ]);
            } else {
                $review->update(['detail_nilai' => $detailNilai]);
            }

            return redirect()->route('reviewer.reviews.final-report.show', $review)
                ->with('success', "Draf penilaian Laporan Akhir untuk usulan {$proposal->kode_usulan} berhasil disimpan.");
        }

        if ($review->tahap_review === ProposalReview::STAGE_FINAL_REPORT) {
            $review->update([
                'detail_nilai' => $detailNilai,
                'total_skor' => $totalSkorLaporan,
                'catatan_reviewer' => $validated['catatan_reviewer'],
                'file_catatan_revisi' => $fileRevisiPath,
                'rekomendasi' => $validated['rekomendasi'],
                'status_review' => ProposalReview::STATUS_SELESAI,
                'disetujui_review_at' => $review->disetujui_review_at ?? now(),
                'persetujuan_komitmen' => true,
                'konfirmasi_hasil' => $validated['konfirmasi_hasil'] ?? 'setuju',
                'tanggal_review' => now(),
            ]);
        } else {
            $review->update(['detail_nilai' => $detailNilai]);
        }

        $allFinalReportReviewsDone = $proposal->isStageAwaitingDecision(ProposalReview::STAGE_FINAL_REPORT);

        $finalReport->update([
            'total_skor_laporan' => $totalSkorLaporan,
            'catatan_reviewer' => $validated['catatan_reviewer'],
            'file_catatan_revisi' => $fileRevisiPath,
            'konfirmasi_hasil' => $validated['konfirmasi_hasil'] ?? 'setuju',
            'status_laporan' => $allFinalReportReviewsDone ? 'menunggu_keputusan' : 'dalam_review',
        ]);

        app(InAppNotificationService::class)->notifyAdminsReviewCompleted($review);

        return redirect()->route('reviewer.reviews.show', $review)
            ->with('success', "Penilaian Laporan Akhir untuk usulan {$proposal->kode_usulan} berhasil disimpan dan diteruskan ke antrean keputusan Admin P3M.");
    }
}
