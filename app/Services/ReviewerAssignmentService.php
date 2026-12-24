<?php

namespace App\Services;

use App\Models\Proposal;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReviewerAssignmentService
{
    /**
     * Menugaskan Penilai pada tahap tertentu dengan proteksi konflik kepentingan
     * serta transisi status tahap secara otomatis.
     *
     * @throws ValidationException
     */
    public function assign(
        Proposal $proposal,
        User $reviewer,
        ?string $stage = null,
        ?string $deadline = null,
        ?string $catatanAdmin = null
    ): ProposalReview {
        $proposal->loadMissing(['members', 'monev', 'finalReport']);

        if (! $reviewer->status_aktif || ! $reviewer->isReviewer()) {
            throw ValidationException::withMessages([
                'reviewer_id' => 'Akun yang dipilih bukan Penilai aktif pada sistem.',
            ]);
        }

        if ($proposal->hasReviewerConflict($reviewer)) {
            throw ValidationException::withMessages([
                'reviewer_id' => 'Dosen tersebut tercatat sebagai Ketua atau Anggota Tim pada usulan ini sehingga tidak dapat ditugaskan sebagai Penilai.',
            ]);
        }

        $resolvedStage = $stage ?: $proposal->resolveDefaultReviewStage();
        if (! array_key_exists($resolvedStage, ProposalReview::STAGES)) {
            throw ValidationException::withMessages([
                'tahap_review' => 'Tahap penugasan penilaian yang dipilih tidak valid.',
            ]);
        }

        $availableStages = $proposal->availableReviewStages();
        if (! in_array($resolvedStage, $availableStages, true)) {
            $message = match ($resolvedStage) {
                ProposalReview::STAGE_MONEV => 'Tahap Monev belum tersedia karena peneliti belum mengirim laporan kemajuan.',
                ProposalReview::STAGE_FINAL_REPORT => 'Tahap Laporan Akhir belum tersedia karena peneliti belum mengirim laporan akhir.',
                default => 'Tahap penugasan yang dipilih belum tersedia untuk usulan ini.',
            };

            throw ValidationException::withMessages([
                'tahap_review' => $message,
            ]);
        }

        $existingActive = ProposalReview::where('proposal_id', $proposal->id)
            ->where('reviewer_id', $reviewer->id)
            ->where('tahap_review', $resolvedStage)
            ->active()
            ->first();

        if ($existingActive) {
            $stageLabel = ProposalReview::STAGES[$resolvedStage] ?? 'Proposal';

            throw ValidationException::withMessages([
                'reviewer_id' => "Penilai tersebut sudah ditugaskan aktif pada tahap {$stageLabel} untuk usulan ini.",
            ]);
        }

        $review = ProposalReview::create([
            'proposal_id' => $proposal->id,
            'reviewer_id' => $reviewer->id,
            'tahap_review' => $resolvedStage,
            'status_review' => ProposalReview::STATUS_MENUNGGU,
            'persetujuan_komitmen' => false,
            'batas_waktu_review' => $deadline ?: now()->addDays(14)->toDateString(),
        ]);

        // Sinkronkan status usulan / berkas sesuai tahap penugasan
        $proposalUpdates = [];
        if (
            $resolvedStage === ProposalReview::STAGE_PROPOSAL
            && in_array($proposal->status, ['draft', 'diajukan', 'verifikasi_administrasi'], true)
        ) {
            $proposalUpdates['status'] = 'sedang_direview';
        }

        if (! empty($catatanAdmin)) {
            $proposalUpdates['catatan_admin'] = $catatanAdmin;
        }

        if (! empty($proposalUpdates)) {
            $proposal->update($proposalUpdates);
        }

        if ($resolvedStage === ProposalReview::STAGE_MONEV) {
            $proposal->monev?->startAssessmentIfSubmitted();
        }

        if (
            $resolvedStage === ProposalReview::STAGE_FINAL_REPORT
            && $proposal->finalReport
            && in_array($proposal->finalReport->status_laporan, ['terkirim', 'diajukan'], true)
        ) {
            $proposal->finalReport->update(['status_laporan' => 'dalam_review']);
        }

        app(InAppNotificationService::class)->notifyReviewerAssigned($review);

        return $review;
    }

    /**
     * Menugaskan 1 atau 2 Penilai sekaligus dalam satu transaksi pada tahap tertentu.
     *
     * @param  array<int, int|string|null>  $reviewerIds
     * @return list<ProposalReview>
     *
     * @throws ValidationException
     */
    public function assignMultiple(
        Proposal $proposal,
        array $reviewerIds,
        ?string $stage = null,
        ?string $deadline = null,
        ?string $catatanAdmin = null
    ): array {
        $uniqueIds = collect($reviewerIds)
            ->filter(fn ($id) => $id !== null && $id !== '')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($uniqueIds->isEmpty()) {
            throw ValidationException::withMessages([
                'reviewer_id' => 'Pilih minimal satu Penilai untuk ditugaskan.',
            ]);
        }

        if ($uniqueIds->count() > 2) {
            throw ValidationException::withMessages([
                'reviewer_id_2' => 'Maksimal dua Penilai dapat ditugaskan sekaligus pada satu tahap.',
            ]);
        }

        return DB::transaction(function () use ($proposal, $uniqueIds, $stage, $deadline, $catatanAdmin) {
            $created = [];
            foreach ($uniqueIds as $id) {
                $reviewer = User::findOrFail($id);
                $created[] = $this->assign($proposal, $reviewer, $stage, $deadline, $catatanAdmin);
            }

            return $created;
        });
    }

    /**
     * Memproses penolakan penugasan oleh Penilai (hanya saat status Menunggu Konfirmasi)
     * dan mengembalikan usulan ke antrean Belum Ditugaskan bila tidak ada Penilai aktif lain.
     *
     * @throws ValidationException
     */
    public function reject(ProposalReview $review, string $reason): ProposalReview
    {
        if (! $review->canBeRejected()) {
            throw ValidationException::withMessages([
                'alasan_penolakan' => 'Penugasan ini tidak dapat ditolak karena sudah disetujui, selesai dinilai, atau telah ditolak sebelumnya.',
            ]);
        }

        $review->update([
            'status_review' => ProposalReview::STATUS_DITOLAK,
            'alasan_penolakan' => trim($reason),
            'ditolak_review_at' => now(),
            'persetujuan_komitmen' => false,
        ]);

        $proposal = $review->proposal()->with(['monev', 'finalReport'])->first();
        if (! $proposal) {
            return $review;
        }

        $stage = $review->tahap_review ?: ProposalReview::STAGE_PROPOSAL;
        $hasOtherActiveInStage = ProposalReview::where('proposal_id', $proposal->id)
            ->where('tahap_review', $stage)
            ->active()
            ->exists();

        if (! $hasOtherActiveInStage) {
            if ($stage === ProposalReview::STAGE_PROPOSAL && $proposal->status === 'sedang_direview') {
                $proposal->update(['status' => 'diajukan']);
            } elseif ($stage === ProposalReview::STAGE_MONEV && $proposal->monev?->status_monev === 'proses_penilaian') {
                $proposal->monev->update(['status_monev' => 'terkirim']);
            } elseif (
                $stage === ProposalReview::STAGE_FINAL_REPORT
                && $proposal->finalReport
                && in_array($proposal->finalReport->status_laporan, ['dalam_review', 'proses_review'], true)
            ) {
                $proposal->finalReport->update(['status_laporan' => 'terkirim']);
            }
        }

        return $review->fresh();
    }
}
