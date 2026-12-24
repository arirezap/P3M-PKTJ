<?php

namespace App\Services;

use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalReview;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminProposalWorkspaceService
{
    /**
     * Bangun seluruh data meja kerja terpadu Pengelolaan Usulan & Penugasan Admin.
     *
     * @return array<string, mixed>
     */
    public function buildWorkspaceData(Request $request, ?string $defaultJenis = null): array
    {
        $selectedJenis = $request->query('jenis', $defaultJenis ?? 'semua');
        if (! in_array($selectedJenis, ['semua', 'penelitian', 'pengabdian'], true)) {
            $selectedJenis = 'semua';
        }

        $unassignedScope = function (Builder $q): void {
            $q->where(function (Builder $sub) {
                $sub->whereIn('status', ['diajukan', 'verifikasi_administrasi'])
                    ->whereDoesntHave('activeReviews', function (Builder $rev) {
                        $rev->where('tahap_review', ProposalReview::STAGE_PROPOSAL);
                    });
            })->orWhere(function (Builder $sub) {
                $sub->whereHas('monev', function (Builder $m) {
                    $m->whereIn('status_monev', ['terkirim', 'diajukan']);
                })->whereDoesntHave('activeReviews', function (Builder $rev) {
                    $rev->where('tahap_review', ProposalReview::STAGE_MONEV);
                });
            })->orWhere(function (Builder $sub) {
                $sub->whereHas('finalReport', function (Builder $f) {
                    $f->whereIn('status_laporan', ['terkirim', 'diajukan']);
                })->whereDoesntHave('activeReviews', function (Builder $rev) {
                    $rev->where('tahap_review', ProposalReview::STAGE_FINAL_REPORT);
                });
            });
        };

        $awaitingDecisionScope = function (Builder $q): void {
            $q->where(function (Builder $sub) {
                $sub->whereIn('status', ['diajukan', 'verifikasi_administrasi', 'sedang_direview'])
                    ->whereHas('activeReviews', fn (Builder $rev) => $rev->where('tahap_review', ProposalReview::STAGE_PROPOSAL))
                    ->whereDoesntHave('activeReviews', function (Builder $rev) {
                        $rev->where('tahap_review', ProposalReview::STAGE_PROPOSAL)
                            ->where('status_review', '!=', ProposalReview::STATUS_SELESAI);
                    });
            })->orWhere(function (Builder $sub) {
                $sub->whereHas('monev', function (Builder $m) {
                    $m->whereIn('status_monev', ['terkirim', 'diajukan', 'proses_penilaian', 'dalam_penilaian', 'menunggu_keputusan']);
                })
                    ->whereHas('activeReviews', fn (Builder $rev) => $rev->where('tahap_review', ProposalReview::STAGE_MONEV))
                    ->whereDoesntHave('activeReviews', function (Builder $rev) {
                        $rev->where('tahap_review', ProposalReview::STAGE_MONEV)
                            ->where('status_review', '!=', ProposalReview::STATUS_SELESAI);
                    });
            })->orWhere(function (Builder $sub) {
                $sub->whereHas('finalReport', function (Builder $f) {
                    $f->whereIn('status_laporan', ['terkirim', 'diajukan', 'proses_review', 'dalam_review', 'menunggu_keputusan']);
                })
                    ->whereHas('activeReviews', fn (Builder $rev) => $rev->where('tahap_review', ProposalReview::STAGE_FINAL_REPORT))
                    ->whereDoesntHave('activeReviews', function (Builder $rev) {
                        $rev->where('tahap_review', ProposalReview::STAGE_FINAL_REPORT)
                            ->where('status_review', '!=', ProposalReview::STATUS_SELESAI);
                    });
            });
        };

        $inProgressScope = function (Builder $q): void {
            $q->where(function (Builder $sub) {
                $sub->whereIn('status', ['verifikasi_administrasi', 'sedang_direview', 'revisi'])
                    ->whereHas('activeReviews', function (Builder $rev) {
                        $rev->where('tahap_review', ProposalReview::STAGE_PROPOSAL)
                            ->where('status_review', '!=', ProposalReview::STATUS_SELESAI);
                    });
            })->orWhere('status', 'revisi')
                ->orWhere(function (Builder $sub) {
                    $sub->where('status', 'pelaksanaan')
                        ->whereHas('monev', function (Builder $m) {
                            $m->whereIn('status_monev', ['terkirim', 'diajukan', 'proses_penilaian', 'dalam_penilaian', 'revisi']);
                        });
                })
                ->orWhere(function (Builder $sub) {
                    $sub->whereHas('monev', function (Builder $m) {
                        $m->whereIn('status_monev', ['proses_penilaian', 'dalam_penilaian', 'revisi']);
                    });
                })
                ->orWhere(function (Builder $sub) {
                    $sub->whereHas('finalReport', function (Builder $f) {
                        $f->whereIn('status_laporan', ['dalam_review', 'proses_review', 'revisi']);
                    });
                });
        };

        $baseQuery = Proposal::query();
        if ($selectedJenis !== 'semua') {
            $baseQuery->where('jenis', $selectedJenis);
        }

        $query = (clone $baseQuery)
            ->with(['prodi', 'ketua', 'members', 'reviews.reviewer.prodi', 'monev', 'finalReport'])
            ->latest('id');

        $selectedTab = $request->query('tab', 'masuk');
        if (! in_array($selectedTab, ['masuk', 'belum_ditugaskan', 'sedang_ditugaskan', 'menunggu_keputusan', 'arsip'], true)) {
            $selectedTab = 'masuk';
        }

        if ($selectedTab === 'belum_ditugaskan') {
            $query->where($unassignedScope)
                ->reorder()
                ->oldest('created_at');
        } elseif ($selectedTab === 'sedang_ditugaskan') {
            $query->where($inProgressScope);
        } elseif ($selectedTab === 'menunggu_keputusan') {
            $query->where($awaitingDecisionScope)
                ->reorder()
                ->oldest('updated_at');
        } elseif ($selectedTab === 'arsip') {
            $query->where('status', 'archive');
        }

        $selectedStatus = $request->query('status', 'semua');
        if ($selectedStatus !== 'semua' && ! empty($selectedStatus)) {
            if ($selectedStatus === 'butuh_reviewer') {
                $query->where($unassignedScope);
            } elseif ($selectedStatus === 'aktif') {
                $query->whereNotIn('status', ['draft', 'ditolak', 'archive']);
            } else {
                $query->where('status', $selectedStatus);
            }
        }

        $selectedProdi = $request->query('prodi', 'semua');
        if ($selectedProdi !== 'semua' && ! empty($selectedProdi)) {
            $query->whereHas('prodi', function (Builder $q) use ($selectedProdi) {
                if (is_numeric($selectedProdi)) {
                    $q->where('id', $selectedProdi);
                } else {
                    $q->where('kode_prodi', strtoupper($selectedProdi));
                }
            });
        }

        $selectedBerkas = $request->query('berkas', 'semua');
        if ($selectedBerkas === 'proposal') {
            $query->whereNotNull('file_proposal');
        } elseif ($selectedBerkas === 'monev') {
            $query->whereHas('monev');
        } elseif ($selectedBerkas === 'laporan') {
            $query->whereHas('finalReport', function (Builder $f) {
                $f->where('status_laporan', '!=', 'draft');
            });
        }

        $selectedYear = $request->query('tahun', 'semua');
        if ($selectedYear !== 'semua' && ! empty($selectedYear)) {
            $query->where('tahun_anggaran', $selectedYear);
        }

        $searchQuery = trim((string) $request->query('search', ''));
        if ($searchQuery !== '') {
            $query->where(function (Builder $q) use ($searchQuery) {
                $q->where('judul', 'like', "%{$searchQuery}%")
                    ->orWhere('kode_usulan', 'like', "%{$searchQuery}%")
                    ->orWhereHas('ketua', function (Builder $userQuery) use ($searchQuery) {
                        $userQuery->where('name', 'like', "%{$searchQuery}%");
                    });
            });
        }

        $proposals = $query->paginate(12)->withQueryString();
        $prodis = Prodi::where('status_aktif', true)->orderBy('id')->get();
        $reviewers = User::activeReviewers()->with('prodi')->orderBy('name')->get();

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'submission' => (clone $baseQuery)->where('status', 'diajukan')->count(),
            'verifikasi' => (clone $baseQuery)->where('status', 'verifikasi_administrasi')->count(),
            'review' => (clone $baseQuery)->where('status', 'sedang_direview')->count(),
            'revisi' => (clone $baseQuery)->where('status', 'revisi')->count(),
            'diterima' => (clone $baseQuery)->where('status', 'diterima')->count(),
            'pelaksanaan' => (clone $baseQuery)->where('status', 'pelaksanaan')->count(),
            'archive' => (clone $baseQuery)->where('status', 'archive')->count(),
            'ditolak' => (clone $baseQuery)->where('status', 'ditolak')->count(),
            'butuh_reviewer' => (clone $baseQuery)->where($unassignedScope)->count(),
            'menunggu_keputusan' => (clone $baseQuery)->where($awaitingDecisionScope)->count(),
            'terlambat_review' => (clone $baseQuery)->whereHas('activeReviews', function (Builder $rev) {
                $rev->where('status_review', '!=', ProposalReview::STATUS_SELESAI)
                    ->whereDate('batas_waktu_review', '<', now()->toDateString());
            })->count(),
        ];

        $tabCounts = [
            'masuk' => $stats['total'],
            'belum_ditugaskan' => $stats['butuh_reviewer'],
            'sedang_ditugaskan' => (clone $baseQuery)->where($inProgressScope)->count(),
            'menunggu_keputusan' => $stats['menunggu_keputusan'],
            'arsip' => $stats['archive'],
        ];

        $jenisCounts = [
            'semua' => Proposal::count(),
            'penelitian' => Proposal::penelitian()->count(),
            'pengabdian' => Proposal::pengabdian()->count(),
        ];

        $availableYears = (clone $baseQuery)
            ->select('tahun_anggaran')
            ->distinct()
            ->orderByDesc('tahun_anggaran')
            ->pluck('tahun_anggaran');

        return compact(
            'proposals',
            'prodis',
            'reviewers',
            'stats',
            'tabCounts',
            'jenisCounts',
            'selectedJenis',
            'selectedTab',
            'selectedStatus',
            'selectedProdi',
            'selectedBerkas',
            'selectedYear',
            'searchQuery',
            'availableYears'
        );
    }

    /**
     * Hitung jumlah antrean belum ditugaskan di seluruh bidang untuk lencana sidebar Admin.
     */
    public static function countTotalUnassigned(): int
    {
        return Proposal::where(function (Builder $q) {
            $q->where(function (Builder $sub) {
                $sub->whereIn('status', ['diajukan', 'verifikasi_administrasi'])
                    ->whereDoesntHave('activeReviews', function (Builder $rev) {
                        $rev->where('tahap_review', ProposalReview::STAGE_PROPOSAL);
                    });
            })->orWhere(function (Builder $sub) {
                $sub->whereHas('monev', function (Builder $m) {
                    $m->whereIn('status_monev', ['terkirim', 'diajukan']);
                })->whereDoesntHave('activeReviews', function (Builder $rev) {
                    $rev->where('tahap_review', ProposalReview::STAGE_MONEV);
                });
            })->orWhere(function (Builder $sub) {
                $sub->whereHas('finalReport', function (Builder $f) {
                    $f->whereIn('status_laporan', ['terkirim', 'diajukan']);
                })->whereDoesntHave('activeReviews', function (Builder $rev) {
                    $rev->where('tahap_review', ProposalReview::STAGE_FINAL_REPORT);
                });
            });
        })->count();
    }

    /**
     * Tugaskan penilai secara bertahap dengan proteksi konflik kepentingan.
     */
    public function assignReviewer(
        Request $request,
        Proposal $proposal,
        ReviewerAssignmentService $assignmentService,
        ?string $expectedJenis = null
    ): RedirectResponse {
        if ($mismatch = $this->ensureMatchingJenis($proposal, $expectedJenis)) {
            return $mismatch;
        }

        $validated = $request->validate([
            'reviewer_id' => ['required', 'exists:users,id'],
            'reviewer_id_2' => ['nullable', 'exists:users,id', 'different:reviewer_id'],
            'tahap_review' => ['nullable', 'in:proposal,monev,laporan_akhir'],
            'batas_waktu_review' => ['nullable', 'date', 'after_or_equal:today'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'reviewer_id.required' => 'Pilih minimal satu penilai yang akan ditugaskan.',
            'reviewer_id.exists' => 'Penilai pertama yang dipilih tidak valid dalam sistem.',
            'reviewer_id_2.exists' => 'Penilai kedua yang dipilih tidak valid dalam sistem.',
            'reviewer_id_2.different' => 'Penilai kedua harus berbeda dari Penilai pertama.',
            'tahap_review.in' => 'Tahap penugasan penilaian yang dipilih tidak valid.',
            'batas_waktu_review.date' => 'Format batas waktu penilaian tidak valid.',
            'batas_waktu_review.after_or_equal' => 'Batas waktu penilaian minimal hari ini atau setelahnya.',
        ]);

        try {
            $reviews = $assignmentService->assignMultiple(
                $proposal,
                [$validated['reviewer_id'], $validated['reviewer_id_2'] ?? null],
                $validated['tahap_review'] ?? null,
                $validated['batas_waktu_review'] ?? null,
                $validated['catatan_admin'] ?? null
            );
        } catch (ValidationException $e) {
            $firstMessage = collect($e->errors())->flatten()->first() ?? 'Penugasan penilai tidak dapat diproses.';

            return back()->withInput()->with('error', $firstMessage)->withErrors($e->errors());
        }

        $stageLabel = $reviews[0]->stageLabel();
        $count = count($reviews);

        return back()->with('success', "Penugasan {$count} penilai tahap {$stageLabel} untuk {$proposal->kode_usulan} berhasil disimpan.");
    }

    /**
     * Menetapkan keputusan akhir Admin berdasarkan hasil penilaian seluruh penilai pada tahap terkait.
     */
    public function decide(Request $request, Proposal $proposal, ?string $expectedJenis = null): RedirectResponse
    {
        if ($mismatch = $this->ensureMatchingJenis($proposal, $expectedJenis)) {
            return $mismatch;
        }

        $validated = $request->validate([
            'tahap' => ['required', 'in:proposal,monev,laporan_akhir'],
            'keputusan' => ['required', 'in:diterima,revisi,ditolak'],
            'batas_waktu_revisi' => ['required_if:keputusan,revisi', 'nullable', 'date', 'after_or_equal:today'],
            'catatan_admin' => ['nullable', 'string', 'max:2000'],
        ], [
            'tahap.required' => 'Tahap penetapan keputusan wajib dipilih.',
            'tahap.in' => 'Tahap penetapan keputusan tidak valid.',
            'keputusan.required' => 'Pilihan keputusan akhir wajib ditentukan.',
            'keputusan.in' => 'Pilihan keputusan akhir tidak valid.',
            'batas_waktu_revisi.required_if' => 'Tanggal batas waktu revisi wajib diisi saat menetapkan keputusan Revisi.',
            'batas_waktu_revisi.date' => 'Format tanggal batas waktu revisi tidak valid.',
            'batas_waktu_revisi.after_or_equal' => 'Tanggal batas waktu revisi minimal hari ini atau setelahnya.',
        ]);

        $tahap = $validated['tahap'];
        $keputusan = $validated['keputusan'];

        if ($tahap !== ProposalReview::STAGE_PROPOSAL && $keputusan === 'ditolak') {
            return back()->with('error', 'Tahap Monev dan Laporan Akhir hanya memiliki keputusan Diterima atau Revisi.');
        }

        if (! $proposal->isStageAwaitingDecision($tahap)) {
            return back()->with('error', 'Tahap ini belum siap diputuskan karena masih ada penilai yang belum menyelesaikan penilaian.');
        }

        $completedStageReviews = $proposal->activeReviews()
            ->where('tahap_review', $tahap)
            ->where('status_review', ProposalReview::STATUS_SELESAI)
            ->get();

        $avgScore = $completedStageReviews->whereNotNull('total_skor')->avg('total_skor');
        $note = trim((string) ($validated['catatan_admin'] ?? ''));

        if ($tahap === ProposalReview::STAGE_PROPOSAL) {
            $updates = [
                'status' => $keputusan,
                'batas_waktu_revisi' => $keputusan === 'revisi' ? $validated['batas_waktu_revisi'] : null,
                'keputusan_proposal_at' => now(),
            ];
            if ($note !== '') {
                $updates['catatan_admin'] = $note;
            }
            $proposal->update($updates);

            if ($keputusan === 'diterima') {
                $proposal->syncToPublicPortal();
            }

            $label = match ($keputusan) {
                'diterima' => 'Diterima (Didanai)',
                'revisi' => 'Perlu Revisi',
                default => 'Ditolak',
            };

            app(InAppNotificationService::class)->notifyResearcherDecision(
                $proposal,
                'Proposal',
                $label,
                $keputusan === 'revisi' ? ($validated['batas_waktu_revisi'] ?? null) : null
            );

            return back()->with('success', "Keputusan Proposal {$proposal->kode_usulan} berhasil ditetapkan: {$label}.");
        }

        if ($tahap === ProposalReview::STAGE_MONEV) {
            $monev = $proposal->monev;
            if (! $monev) {
                return back()->with('error', 'Data Monev tidak ditemukan untuk usulan ini.');
            }

            $monevUpdates = [
                'status_monev' => $keputusan === 'diterima' ? 'dinilai' : 'revisi',
                'batas_waktu_revisi' => $keputusan === 'revisi' ? $validated['batas_waktu_revisi'] : null,
                'keputusan_monev_at' => now(),
            ];
            if ($avgScore !== null) {
                $monevUpdates['total_skor_monev'] = round((float) $avgScore, 2);
            }
            if ($note !== '') {
                $monevUpdates['catatan_reviewer'] = $note;
            }
            $monev->update($monevUpdates);

            if ($keputusan === 'diterima' && $proposal->status === 'diterima') {
                $proposal->update(['status' => 'pelaksanaan']);
            }

            $label = $keputusan === 'diterima' ? 'Selesai & Lanjut Laporan Akhir' : 'Perlu Revisi Monev';

            app(InAppNotificationService::class)->notifyResearcherDecision(
                $proposal,
                'Monev',
                $label,
                $keputusan === 'revisi' ? ($validated['batas_waktu_revisi'] ?? null) : null
            );

            return back()->with('success', "Keputusan Monev {$proposal->kode_usulan} berhasil ditetapkan: {$label}.");
        }

        $finalReport = $proposal->finalReport;
        if (! $finalReport) {
            return back()->with('error', 'Data Laporan Akhir tidak ditemukan untuk usulan ini.');
        }

        $reportUpdates = [
            'status_laporan' => $keputusan === 'diterima' ? 'diterima' : 'revisi',
            'batas_waktu_revisi' => $keputusan === 'revisi' ? $validated['batas_waktu_revisi'] : null,
            'keputusan_laporan_at' => now(),
        ];
        if ($avgScore !== null) {
            $reportUpdates['total_skor_laporan'] = round((float) $avgScore, 2);
        }
        if ($note !== '') {
            $reportUpdates['catatan_reviewer'] = $note;
        }
        $finalReport->update($reportUpdates);

        if ($keputusan === 'diterima') {
            $proposal->update([
                'status' => 'archive',
                'catatan_admin' => $note !== '' ? $note : 'Laporan Akhir disetujui dan kegiatan otomatis diarsipkan.',
            ]);
            $proposal->syncToPublicPortal();
        }

        $label = $keputusan === 'diterima' ? 'Diterima & Diarsipkan' : 'Perlu Revisi Laporan Akhir';

        app(InAppNotificationService::class)->notifyResearcherDecision(
            $proposal,
            'Laporan Akhir',
            $label,
            $keputusan === 'revisi' ? ($validated['batas_waktu_revisi'] ?? null) : null
        );

        return back()->with('success', "Keputusan Laporan Akhir {$proposal->kode_usulan} berhasil ditetapkan: {$label}.");
    }

    /**
     * Perbarui status tahapan siklus usulan dan sinkronkan ke Portal Publik bila relevan.
     */
    public function updateStatus(Request $request, Proposal $proposal, ?string $expectedJenis = null): RedirectResponse
    {
        if ($mismatch = $this->ensureMatchingJenis($proposal, $expectedJenis)) {
            return $mismatch;
        }

        $validated = $request->validate([
            'status' => [
                'required',
                'in:draft,diajukan,verifikasi_administrasi,sedang_direview,revisi,diterima,ditolak,pelaksanaan,archive',
            ],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status tahapan wajib dipilih.',
            'status.in' => 'Status tahapan yang dipilih tidak valid.',
        ]);

        $proposal->update($validated);

        if (in_array($validated['status'], ['diterima', 'archive'], true)) {
            $proposal->syncToPublicPortal();
        }

        return back()->with('success', "Status usulan {$proposal->kode_usulan} berhasil diperbarui.");
    }

    /**
     * Pindahkan kegiatan tuntas ke status Arsip Selesai.
     */
    public function archive(Request $request, Proposal $proposal, ?string $expectedJenis = null): RedirectResponse
    {
        if ($mismatch = $this->ensureMatchingJenis($proposal, $expectedJenis)) {
            return $mismatch;
        }

        $proposal->update([
            'status' => 'archive',
            'catatan_admin' => $request->input('catatan_admin', 'Kegiatan telah selesai dan diarsipkan.'),
        ]);

        $proposal->syncToPublicPortal();

        return back()->with('success', "Kegiatan {$proposal->kode_usulan} berhasil diarsipkan.");
    }

    /**
     * Pulihkan kegiatan dari Arsip kembali ke tahap Pelaksanaan.
     */
    public function restore(Request $request, Proposal $proposal, ?string $expectedJenis = null): RedirectResponse
    {
        if ($mismatch = $this->ensureMatchingJenis($proposal, $expectedJenis)) {
            return $mismatch;
        }

        $proposal->update([
            'status' => 'pelaksanaan',
            'catatan_admin' => $request->input('catatan_admin', 'Status arsip dibuka kembali oleh admin untuk penyesuaian administratif.'),
        ]);

        $proposal->syncToPublicPortal();

        return back()->with('success', "Kegiatan {$proposal->kode_usulan} berhasil dipulihkan dari arsip ke tahap pelaksanaan.");
    }

    /**
     * Muat seluruh relasi kegiatan untuk lembar cetak rekapitulasi.
     */
    public function loadProposalForPrint(Proposal $proposal, ?string $expectedJenis = null): Proposal
    {
        if ($expectedJenis !== null && $proposal->jenis !== $expectedJenis) {
            abort(404);
        }

        return $proposal->load([
            'prodi',
            'ketua.prodi',
            'members',
            'budgets',
            'reviews.reviewer.prodi',
            'monev',
            'finalReport',
        ]);
    }

    protected function ensureMatchingJenis(Proposal $proposal, ?string $expectedJenis): ?RedirectResponse
    {
        if ($expectedJenis === null || $proposal->jenis === $expectedJenis) {
            return null;
        }

        $label = $expectedJenis === 'pengabdian' ? 'pengabdian kepada masyarakat' : 'penelitian';

        return back()->with('error', "Proposal ini bukan merupakan usulan bidang {$label}.");
    }
}
