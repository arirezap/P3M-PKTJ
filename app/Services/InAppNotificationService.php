<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\GrantPeriod;
use App\Models\Proposal;
use App\Models\ProposalFinalReport;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class InAppNotificationService
{
    /**
     * Kirim satu pemberitahuan dalam aplikasi (dengan proteksi anti-duplikasi opsional).
     */
    public function send(
        User|int $user,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null,
        ?string $dedupKey = null
    ): ?AppNotification {
        if (! Schema::hasTable('app_notifications')) {
            return null;
        }

        $userId = $user instanceof User ? $user->id : $user;

        if ($dedupKey !== null) {
            $alreadyExists = AppNotification::where('user_id', $userId)
                ->where('dedup_key', $dedupKey)
                ->exists();

            if ($alreadyExists) {
                return null;
            }
        }

        return AppNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'dedup_key' => $dedupKey,
        ]);
    }

    /**
     * Pemicu 1: Dokumen baru terkirim oleh Dosen -> seluruh Admin aktif.
     */
    public function notifyAdminsDocumentSubmitted(Proposal $proposal, string $stageLabel = 'Proposal'): void
    {
        $proposal->loadMissing('ketua');
        $admins = User::activeAdmins()->get();
        $senderName = $proposal->ketua?->name ?? 'Dosen Pengusul';
        $tab = $stageLabel === 'Proposal' ? 'belum_ditugaskan' : 'masuk';
        $url = route('admin.proposals.index', ['tab' => $tab, 'search' => $proposal->kode_usulan]);

        foreach ($admins as $admin) {
            $this->send(
                $admin,
                AppNotification::TYPE_DOCUMENT_SUBMITTED,
                "{$stageLabel} Baru Terkirim ({$proposal->kode_usulan})",
                "{$senderName} telah mengirim {$stageLabel} untuk usulan \"{$proposal->judul}\". Silakan lakukan verifikasi dan penugasan penilai.",
                $url
            );
        }
    }

    /**
     * Pemicu 2: Penilai ditugaskan -> Penilai terkait.
     */
    public function notifyReviewerAssigned(ProposalReview $review): void
    {
        $review->loadMissing(['proposal', 'reviewer']);
        if (! $review->reviewer || ! $review->proposal) {
            return;
        }

        $stageLabel = $review->stageLabel();
        $deadlineText = $review->batas_waktu_review
            ? Carbon::parse($review->batas_waktu_review)->translatedFormat('d M Y')
            : '-';

        $this->send(
            $review->reviewer,
            AppNotification::TYPE_REVIEWER_ASSIGNED,
            "Penugasan Penilaian {$stageLabel} ({$review->proposal->kode_usulan})",
            "Anda ditugaskan menilai {$stageLabel} untuk \"{$review->proposal->judul}\" dengan batas waktu hingga {$deadlineText}.",
            route('reviewer.assignments.index')
        );
    }

    /**
     * Pemicu 4: Penilaian selesai dikirim oleh Penilai -> seluruh Admin aktif.
     */
    public function notifyAdminsReviewCompleted(ProposalReview $review): void
    {
        $review->loadMissing(['proposal', 'reviewer']);
        if (! $review->proposal) {
            return;
        }

        $proposal = $review->proposal;
        $stage = $review->tahap_review ?: ProposalReview::STAGE_PROPOSAL;
        $stageLabel = $review->stageLabel();
        $reviewerName = $review->reviewer?->name ?? 'Penilai';
        $readyForDecision = $proposal->isStageAwaitingDecision($stage);
        $targetTab = $readyForDecision ? 'menunggu_keputusan' : 'sedang_ditugaskan';
        $suffix = $readyForDecision
            ? ' Seluruh penilai tahap ini telah selesai dan siap ditetapkan keputusan Admin.'
            : '';

        foreach (User::activeAdmins()->get() as $admin) {
            $this->send(
                $admin,
                AppNotification::TYPE_REVIEW_COMPLETED,
                "Penilaian {$stageLabel} Selesai ({$proposal->kode_usulan})",
                "{$reviewerName} telah menyelesaikan penilaian {$stageLabel} untuk \"{$proposal->judul}\".{$suffix}",
                route('admin.proposals.index', ['tab' => $targetTab, 'search' => $proposal->kode_usulan])
            );
        }
    }

    /**
     * Pemicu 5: Keputusan ditetapkan Admin -> Dosen pengusul.
     */
    public function notifyResearcherDecision(
        Proposal $proposal,
        string $stageLabel,
        string $decisionLabel,
        ?string $deadline = null
    ): void {
        $proposal->loadMissing('ketua');
        if (! $proposal->ketua) {
            return;
        }

        $deadlineInfo = $deadline
            ? ' Batas waktu unggah revisi hingga '.Carbon::parse($deadline)->translatedFormat('d M Y').'.'
            : '';

        $tab = match ($stageLabel) {
            'Monev' => 'monev',
            'Laporan Akhir' => 'laporan',
            default => 'proposal',
        };

        $this->send(
            $proposal->ketua,
            AppNotification::TYPE_DECISION_MADE,
            "Keputusan {$stageLabel}: {$decisionLabel} ({$proposal->kode_usulan})",
            "Admin P3M telah menetapkan keputusan {$decisionLabel} pada tahap {$stageLabel} untuk usulan \"{$proposal->judul}\".{$deadlineInfo}",
            route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => $tab])
        );
    }

    /**
     * Pemicu 7: Periode Monev atau Laporan Akhir dibuka -> Dosen dengan kegiatan aktif.
     */
    public function notifyActiveResearchersPeriodOpened(GrantPeriod $period, ?Carbon $today = null): int
    {
        if (! $period->status_aktif) {
            return 0;
        }

        $now = ($today ?? Carbon::today())->startOfDay();
        $stagesToNotify = [];

        foreach ([
            'monev' => ['buka' => $period->monev_buka, 'tutup' => $period->monev_tutup, 'label' => 'Monev', 'tab' => 'monev'],
            'laporan' => ['buka' => $period->laporan_buka, 'tutup' => $period->laporan_tutup, 'label' => 'Laporan Akhir', 'tab' => 'laporan'],
        ] as $stageKey => $cfg) {
            if (! $cfg['buka']) {
                continue;
            }
            $open = Carbon::parse($cfg['buka'])->startOfDay();
            $close = $cfg['tutup'] ? Carbon::parse($cfg['tutup'])->endOfDay() : null;

            if ($now->gte($open) && (! $close || $now->lte($close))) {
                $stagesToNotify[$stageKey] = $cfg;
            }
        }

        if ($stagesToNotify === []) {
            return 0;
        }

        $activeProposals = Proposal::with('ketua')
            ->whereIn('status', ['diterima', 'pelaksanaan', 'laporan_akhir'])
            ->get();

        $sentCount = 0;
        foreach ($stagesToNotify as $stageKey => $cfg) {
            $closeText = $cfg['tutup'] ? Carbon::parse($cfg['tutup'])->translatedFormat('d M Y') : null;
            $rangeInfo = $closeText ? " hingga {$closeText}" : '';

            foreach ($activeProposals as $proposal) {
                if (! $proposal->ketua) {
                    continue;
                }

                $dedupKey = "period_open:{$period->id}:{$stageKey}:{$proposal->id}";
                $notif = $this->send(
                    $proposal->ketua,
                    AppNotification::TYPE_PERIOD_OPENED,
                    "Periode {$cfg['label']} Dibuka ({$proposal->kode_usulan})",
                    "Pengisian {$cfg['label']} pada {$period->nama_periode} telah dibuka{$rangeInfo} untuk kegiatan \"{$proposal->judul}\".",
                    route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => $cfg['tab']]),
                    $dedupKey
                );

                if ($notif) {
                    $sentCount++;
                }
            }
        }

        return $sentCount;
    }

    /**
     * Pemicu 3 & 6: Pengingat H-2 s.d. H-1 tenggat review (Penilai) & revisi (Dosen),
     * serta pemeriksaan harian periode Monev / Laporan Akhir dibuka.
     *
     * @return array{review_reminders: int, revision_reminders: int, period_notices: int}
     */
    public function dispatchUpcomingDeadlineReminders(?Carbon $today = null): array
    {
        $baseDate = ($today ?? Carbon::today())->startOfDay();
        $minDate = $baseDate->copy()->addDay()->toDateString();
        $maxDate = $baseDate->copy()->addDays(2)->toDateString();

        $reviewReminders = 0;
        $revisionReminders = 0;

        // 1. Pengingat Tenggat Review Penilai (sisa 1-2 hari)
        $dueReviews = ProposalReview::with(['proposal', 'reviewer'])
            ->whereNotIn('status_review', [ProposalReview::STATUS_SELESAI, ProposalReview::STATUS_DITOLAK])
            ->whereNotNull('batas_waktu_review')
            ->whereDate('batas_waktu_review', '>=', $minDate)
            ->whereDate('batas_waktu_review', '<=', $maxDate)
            ->get();

        foreach ($dueReviews as $review) {
            if (! $review->reviewer || ! $review->proposal) {
                continue;
            }
            $deadlineDate = Carbon::parse($review->batas_waktu_review)->startOfDay();
            $sisaHari = (int) $baseDate->diffInDays($deadlineDate, false);
            $deadlineFormatted = $deadlineDate->translatedFormat('d M Y');
            $dedupKey = "review_h2:{$review->id}:{$deadlineDate->toDateString()}";

            $notif = $this->send(
                $review->reviewer,
                AppNotification::TYPE_REVIEW_REMINDER,
                "Pengingat Tenggat Penilaian (Sisa {$sisaHari} Hari)",
                "Batas waktu penilaian {$review->stageLabel()} untuk \"{$review->proposal->judul}\" ({$review->proposal->kode_usulan}) berakhir pada {$deadlineFormatted}.",
                route('reviewer.reviews.show', $review),
                $dedupKey
            );

            if ($notif) {
                $reviewReminders++;
            }
        }

        // 2a. Pengingat Tenggat Revisi Proposal (Dosen)
        $dueProposalRevisions = Proposal::with('ketua')
            ->where('status', 'revisi')
            ->whereNotNull('batas_waktu_revisi')
            ->whereDate('batas_waktu_revisi', '>=', $minDate)
            ->whereDate('batas_waktu_revisi', '<=', $maxDate)
            ->get();

        foreach ($dueProposalRevisions as $proposal) {
            if (! $proposal->ketua) {
                continue;
            }
            $deadlineDate = Carbon::parse($proposal->batas_waktu_revisi)->startOfDay();
            $sisaHari = (int) $baseDate->diffInDays($deadlineDate, false);
            $dedupKey = "revisi_h2:proposal:{$proposal->id}:{$deadlineDate->toDateString()}";

            $notif = $this->send(
                $proposal->ketua,
                AppNotification::TYPE_REVISION_REMINDER,
                "Pengingat Tenggat Revisi Proposal (Sisa {$sisaHari} Hari)",
                "Batas waktu unggah revisi Proposal \"{$proposal->judul}\" ({$proposal->kode_usulan}) berakhir pada {$deadlineDate->translatedFormat('d M Y')}.",
                route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'proposal']),
                $dedupKey
            );

            if ($notif) {
                $revisionReminders++;
            }
        }

        // 2b. Pengingat Tenggat Revisi Monev (Dosen)
        $dueMonevRevisions = ProposalMonev::with('proposal.ketua')
            ->where('status_monev', 'revisi')
            ->whereNotNull('batas_waktu_revisi')
            ->whereDate('batas_waktu_revisi', '>=', $minDate)
            ->whereDate('batas_waktu_revisi', '<=', $maxDate)
            ->get();

        foreach ($dueMonevRevisions as $monev) {
            if (! $monev->proposal || ! $monev->proposal->ketua) {
                continue;
            }
            $deadlineDate = Carbon::parse($monev->batas_waktu_revisi)->startOfDay();
            $sisaHari = (int) $baseDate->diffInDays($deadlineDate, false);
            $dedupKey = "revisi_h2:monev:{$monev->id}:{$deadlineDate->toDateString()}";

            $notif = $this->send(
                $monev->proposal->ketua,
                AppNotification::TYPE_REVISION_REMINDER,
                "Pengingat Tenggat Revisi Monev (Sisa {$sisaHari} Hari)",
                "Batas waktu perbaikan Monev untuk \"{$monev->proposal->judul}\" ({$monev->proposal->kode_usulan}) berakhir pada {$deadlineDate->translatedFormat('d M Y')}.",
                route('dosen.proposals.show', ['proposal' => $monev->proposal, 'tab' => 'monev']),
                $dedupKey
            );

            if ($notif) {
                $revisionReminders++;
            }
        }

        // 2c. Pengingat Tenggat Revisi Laporan Akhir (Dosen)
        $dueReportRevisions = ProposalFinalReport::with('proposal.ketua')
            ->where('status_laporan', 'revisi')
            ->whereNotNull('batas_waktu_revisi')
            ->whereDate('batas_waktu_revisi', '>=', $minDate)
            ->whereDate('batas_waktu_revisi', '<=', $maxDate)
            ->get();

        foreach ($dueReportRevisions as $report) {
            if (! $report->proposal || ! $report->proposal->ketua) {
                continue;
            }
            $deadlineDate = Carbon::parse($report->batas_waktu_revisi)->startOfDay();
            $sisaHari = (int) $baseDate->diffInDays($deadlineDate, false);
            $dedupKey = "revisi_h2:laporan:{$report->id}:{$deadlineDate->toDateString()}";

            $notif = $this->send(
                $report->proposal->ketua,
                AppNotification::TYPE_REVISION_REMINDER,
                "Pengingat Tenggat Revisi Laporan Akhir (Sisa {$sisaHari} Hari)",
                "Batas waktu unggah revisi Laporan Akhir untuk \"{$report->proposal->judul}\" ({$report->proposal->kode_usulan}) berakhir pada {$deadlineDate->translatedFormat('d M Y')}.",
                route('dosen.proposals.show', ['proposal' => $report->proposal, 'tab' => 'laporan']),
                $dedupKey
            );

            if ($notif) {
                $revisionReminders++;
            }
        }

        // 3. Pemberitahuan periode Monev / Laporan Akhir dibuka pada periode aktif
        $periodNotices = 0;
        $activePeriod = GrantPeriod::currentActive();
        if ($activePeriod) {
            $periodNotices = $this->notifyActiveResearchersPeriodOpened($activePeriod, $baseDate);
        }

        return [
            'review_reminders' => $reviewReminders,
            'revision_reminders' => $revisionReminders,
            'period_notices' => $periodNotices,
        ];
    }
}
