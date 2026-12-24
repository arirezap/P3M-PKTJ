<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Collaboration;
use App\Models\GrantPeriod;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalBudget;
use App\Models\ProposalReview;
use App\Models\User;
use App\Services\InAppNotificationService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProposalController extends Controller
{
    /**
     * Tampilkan formulir pembuatan usulan baru.
     */
    public function create(): View
    {
        $user = Auth::user();
        $prodis = Prodi::orderBy('jenjang', 'desc')->get();
        $dosenList = User::where('id', '!=', $user->id)
            ->where('status_aktif', true)
            ->with('prodi')
            ->orderBy('name')
            ->get()
            ->filter(fn ($u) => $u->isDosen())
            ->values();

        $dosenDirectory = $this->buildDosenDirectory($dosenList);

        $kategoriBelanja = ProposalBudget::CATEGORIES;
        $schemeCatalog = Proposal::allSchemes();
        $fundingSources = Proposal::FUNDING_SOURCES;
        $tahunOptions = $this->availableYears();
        $proposalWindow = GrantPeriod::stageWindow('proposal');

        $activeCollaborations = Collaboration::where('status_kerjasama', 'aktif')
            ->orderBy('nama_mitra')
            ->get();

        return view('dosen.proposals.create', compact(
            'user',
            'prodis',
            'dosenList',
            'dosenDirectory',
            'kategoriBelanja',
            'schemeCatalog',
            'fundingSources',
            'tahunOptions',
            'proposalWindow',
            'activeCollaborations'
        ));
    }

    /**
     * Simpan usulan proposal baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $actionType = (string) $request->input('action_type', 'draft');
        $isDraft = $actionType === 'draft';

        if (! $isDraft) {
            $proposalWindow = GrantPeriod::stageWindow('proposal');
            if (! $proposalWindow['open']) {
                return back()->withInput()->withErrors([
                    'skema' => $proposalWindow['message'],
                ])->with('error', $proposalWindow['message']);
            }
        }

        $rules = [
            'jenis' => 'required|in:penelitian,pengabdian',
            'judul' => 'required|string|max:500',
            'abstrak' => 'nullable|string',
            'prodi_id' => $isDraft ? 'nullable|exists:prodis,id' : 'required|exists:prodis,id',
            'skema' => $isDraft ? 'nullable|string|max:150' : 'required|string|max:150',
            'tahun_anggaran' => $isDraft ? 'nullable|integer|min:2020|max:2035' : 'required|integer|min:2020|max:2035',
            'sumber_dana' => 'nullable|string|max:100',
            'kata_kunci' => 'nullable|string|max:255',
            'bidang_fokus' => 'nullable|string|max:150',
            'lama_kegiatan_tahun' => 'nullable|integer|min:1|max:5',
            'topik_kegiatan' => 'nullable|string|max:255',
            'lokasi_kegiatan' => 'nullable|string|max:255',
            'bank_nama' => 'nullable|string|max:100',
            'bank_rekening' => 'nullable|string|max:50',
            'bank_pemilik' => 'nullable|string|max:150',
            'nama_berkas_proposal' => 'nullable|string|max:255',
            'mitra_wajib' => 'nullable|boolean',
            'collaboration_id' => 'nullable|exists:collaborations,id',
            'nama_mitra' => 'nullable|string|max:255',
            'kontribusi_mitra' => 'nullable|string|max:255',
            'dana_mitra' => 'nullable|numeric|min:0',
            'dana_tambahan' => 'nullable|numeric|min:0',
            'file_mitra' => 'nullable|file|mimes:pdf|max:10240',
            'usulan_biaya' => 'nullable|numeric|min:0',
            'action_type' => 'required|in:draft,diajukan',
            'file_proposal' => 'nullable|file|mimes:pdf|max:10240',
            'persetujuan_konfirmasi' => 'nullable|boolean',
            'luaran_target' => 'nullable|array',
            'luaran_target.*.jenis' => 'required_with:luaran_target|string|max:100',
            'luaran_target.*.keterangan' => 'nullable|string|max:500',
            'luaran_target.*.kategori_status' => 'nullable|string|max:50',
            'jadwal_kegiatan' => 'nullable|array',
            'jadwal_kegiatan.*.nama_kegiatan' => 'required_with:jadwal_kegiatan|string|max:255',
            'jadwal_kegiatan.*.tahun' => 'nullable|integer|min:1|max:5',
            'jadwal_kegiatan.*.tanggal_mulai' => 'nullable|date',
            'jadwal_kegiatan.*.tanggal_selesai' => 'nullable|date|after_or_equal:jadwal_kegiatan.*.tanggal_mulai',
            'members' => 'nullable|array',
            'members.*.nama' => 'required_with:members|string|max:255',
            'members.*.peran' => 'required_with:members|string|max:50',
            'members.*.kategori_anggota' => 'nullable|string|max:30',
            'members.*.asal_instansi' => 'nullable|string|max:255',
            'members.*.negara' => 'nullable|string|max:100',
            'members.*.nidn_nim' => 'nullable|string|max:30',
            'members.*.nip_nik' => 'nullable|string|max:50',
            'members.*.jabatan_fungsional' => 'nullable|string|max:100',
            'members.*.prodi' => 'nullable|string|max:50',
            'members.*.fakultas_prodi' => 'nullable|string|max:150',
            'members.*.angkatan' => 'nullable|string|max:50',
            'members.*.status_anggota' => 'nullable|string|max:100',
            'members.*.tugas' => 'nullable|string|max:255',
            'budgets' => 'nullable|array',
            'budgets.*.kategori_belanja' => 'required_with:budgets|in:'.implode(',', array_keys(ProposalBudget::CATEGORIES)),
            'budgets.*.tahun_ke' => 'nullable|integer|min:1|max:5',
            'budgets.*.uraian' => 'required_with:budgets|string|max:255',
            'budgets.*.detail_item' => 'nullable|string|max:255',
            'budgets.*.penggunaan' => 'nullable|string|max:255',
            'budgets.*.volume' => 'nullable|numeric|min:0.01',
            'budgets.*.satuan' => 'nullable|string|max:50',
            'budgets.*.harga_satuan' => 'required_with:budgets|numeric|min:0',
            'budgets.*.total_harga' => 'nullable|numeric|min:0',
        ];

        $mitraWajib = Proposal::isMitraWajib($request->input('skema'), $request->boolean('mitra_wajib'));

        if ($request->action_type === 'diajukan') {
            $rules['file_proposal'] = 'required|file|mimes:pdf|max:10240';
            $rules['persetujuan_konfirmasi'] = 'required|accepted';
            if ($mitraWajib) {
                $rules['nama_mitra'] = 'required|string|max:255';
                $rules['dana_mitra'] = 'required|numeric|min:0';
                $rules['file_mitra'] = 'required|file|mimes:pdf|max:10240';
            }
        }

        $customMessages = [
            'jadwal_kegiatan.*.tanggal_selesai.after_or_equal' => 'Tanggal selesai jadwal kegiatan tidak boleh lebih awal dari tanggal mulai.',
            'nama_mitra.required' => 'Nama mitra kerjasama wajib diisi karena skema usulan ini mewajibkan mitra.',
            'dana_mitra.required' => 'Nominal dana mitra dari luar wajib diisi karena skema usulan ini mewajibkan mitra.',
            'file_mitra.required' => 'Dokumen pendukung / surat kesediaan mitra wajib diunggah (format PDF, maks 10MB) karena skema usulan ini mewajibkan mitra.',
            'file_mitra.mimes' => 'Dokumen pendukung kemitraan wajib berformat PDF.',
            'file_mitra.max' => 'Ukuran berkas dokumen pendukung kemitraan maksimal 10 MB.',
            'persetujuan_konfirmasi.accepted' => 'Anda wajib mencentang pernyataan pertanggungjawaban sebelum mengirimkan proposal.',
            'persetujuan_konfirmasi.required' => 'Anda wajib mencentang pernyataan pertanggungjawaban sebelum mengirimkan proposal.',
        ];

        $validated = $request->validate($rules, $customMessages);

        if ($isDraft) {
            $validated['prodi_id'] = $validated['prodi_id'] ?? $user->prodi_id ?? Prodi::orderBy('jenjang', 'desc')->value('id');
            $validated['skema'] = $validated['skema'] ?? $this->defaultSchemeForJenis($validated['jenis']);
            $validated['tahun_anggaran'] = $validated['tahun_anggaran'] ?? (int) date('Y');
        }

        DB::beginTransaction();
        try {
            // Generate Kode Usulan Otomatis
            $prodi = Prodi::findOrFail($validated['prodi_id']);
            $prefix = ($validated['jenis'] === 'penelitian') ? 'PR' : 'PKM';
            $year = $validated['tahun_anggaran'];
            $kodeProdi = $prodi->kode_prodi;

            $count = Proposal::where('jenis', $validated['jenis'])
                ->where('tahun_anggaran', $year)
                ->where('prodi_id', $prodi->id)
                ->count() + 1;

            $kodeUsulan = sprintf('%s-%s-%s-%03d', $prefix, $year, $kodeProdi, $count);

            // Unggah file jika ada
            $filePath = null;
            if ($request->hasFile('file_proposal')) {
                $filePath = $request->file('file_proposal')->store('proposals', 'public');
                if (empty($validated['nama_berkas_proposal'])) {
                    $validated['nama_berkas_proposal'] = $request->file('file_proposal')->getClientOriginalName();
                }
            }

            // Unggah berkas mitra jika ada
            $fileMitraPath = null;
            if ($request->hasFile('file_mitra')) {
                $fileMitraPath = $request->file('file_mitra')->store('proposals_mitra', 'public');
            }

            // Hitung total anggaran dari item RAB (selalu hitung ulang volume x harga_satuan di server)
            $totalAnggaran = 0;
            $budgetItems = [];
            if (! empty($validated['budgets'])) {
                foreach ($validated['budgets'] as $b) {
                    $volume = isset($b['volume']) && is_numeric($b['volume']) && (float) $b['volume'] > 0 ? (float) $b['volume'] : 1.0;
                    $hargaSatuan = (float) ($b['harga_satuan'] ?? 0);
                    $subtotal = round($volume * $hargaSatuan, 2);
                    $totalAnggaran += $subtotal;

                    $budgetItems[] = [
                        'kategori_belanja' => $b['kategori_belanja'],
                        'tahun_ke' => $b['tahun_ke'] ?? 1,
                        'uraian' => $b['uraian'],
                        'detail_item' => $b['detail_item'] ?? ($b['satuan'] ?? null),
                        'penggunaan' => $b['penggunaan'] ?? null,
                        'volume' => $volume,
                        'satuan' => $b['satuan'] ?? ($b['detail_item'] ?? 'Paket'),
                        'harga_satuan' => $hargaSatuan,
                        'total_harga' => $subtotal,
                    ];
                }
            }

            if ($totalAnggaran == 0 && ! empty($validated['usulan_biaya'])) {
                $totalAnggaran = (float) $validated['usulan_biaya'];
            }

            if (! $isDraft) {
                $plafon = Proposal::budgetCeilingForScheme($validated['skema'] ?? null);
                if ($plafon !== null && $totalAnggaran > $plafon) {
                    DB::rollBack();
                    $plafonRp = 'Rp '.number_format($plafon, 0, ',', '.');
                    $totalRp = 'Rp '.number_format($totalAnggaran, 0, ',', '.');

                    return back()->withInput()->withErrors([
                        'usulan_biaya' => "Total RAB ({$totalRp}) melebihi plafon dana skema sebesar {$plafonRp}. Sesuaikan rincian anggaran atau simpan sebagai Draf terlebih dahulu.",
                    ]);
                }
            }

            $sumberDana = Proposal::resolveSumberDana($validated['sumber_dana'] ?? null, $validated['skema']);
            $luaranTarget = ! empty($validated['luaran_target'])
                ? $validated['luaran_target']
                : Proposal::defaultLuaranForScheme($validated['skema'], $validated['jenis']);

            $proposal = Proposal::create([
                'kode_usulan' => $kodeUsulan,
                'jenis' => $validated['jenis'],
                'judul' => $validated['judul'],
                'abstrak' => $validated['abstrak'] ?? null,
                'kata_kunci' => $validated['kata_kunci'] ?? null,
                'bidang_fokus' => $validated['bidang_fokus'] ?? null,
                'lama_kegiatan_tahun' => $validated['lama_kegiatan_tahun'] ?? 1,
                'topik_kegiatan' => $validated['topik_kegiatan'] ?? null,
                'lokasi_kegiatan' => $validated['lokasi_kegiatan'] ?? null,
                'prodi_id' => $validated['prodi_id'],
                'user_id' => $user->id,
                'tahun_anggaran' => $validated['tahun_anggaran'],
                'skema' => $validated['skema'],
                'sumber_dana' => $sumberDana,
                'total_anggaran' => $totalAnggaran,
                'bank_nama' => $validated['bank_nama'] ?? $user->bank_nama,
                'bank_rekening' => $validated['bank_rekening'] ?? $user->bank_rekening,
                'bank_pemilik' => $validated['bank_pemilik'] ?? ($user->bank_rekening ? $user->resolvedBankPemilik() : null),
                'nama_berkas_proposal' => $validated['nama_berkas_proposal'] ?? null,
                'collaboration_id' => $validated['collaboration_id'] ?? null,
                'nama_mitra' => $validated['nama_mitra'] ?? null,
                'kontribusi_mitra' => $validated['kontribusi_mitra'] ?? null,
                'dana_mitra' => $validated['dana_mitra'] ?? null,
                'dana_tambahan' => $validated['dana_tambahan'] ?? null,
                'mitra_wajib' => $mitraWajib,
                'luaran_target' => $luaranTarget,
                'jadwal_kegiatan' => $validated['jadwal_kegiatan'] ?? null,
                'persetujuan_konfirmasi' => $request->boolean('persetujuan_konfirmasi'),
                'file_mitra' => $fileMitraPath,
                'file_proposal' => $filePath,
                'status' => $validated['action_type'],
            ]);

            // Simpan Anggota Tim
            if (! empty($validated['members'])) {
                foreach ($validated['members'] as $m) {
                    // Cari user dosen jika ada kecocokan NIDN
                    $userId = null;
                    if ($m['peran'] === 'dosen_anggota' && ! empty($m['nidn_nim'])) {
                        $matchedUser = User::where('nidn_nip', $m['nidn_nim'])->first();
                        $userId = $matchedUser?->id;
                    }

                    $kategori = $m['kategori_anggota'] ?? (($m['peran'] === 'mahasiswa') ? 'taruna' : 'internal');

                    $defaultStatus = match ($kategori) {
                        'eksternal' => 'Dosen Eksternal',
                        'taruna' => 'Taruna PKTJ',
                        default => 'Dosen Internal PKTJ',
                    };

                    $proposal->members()->create([
                        'user_id' => $userId,
                        'nama' => $m['nama'],
                        'peran' => $m['peran'],
                        'kategori_anggota' => $kategori,
                        'asal_instansi' => $m['asal_instansi'] ?? (($kategori === 'eksternal') ? null : 'Politeknik Keselamatan Transportasi Jalan'),
                        'negara' => $m['negara'] ?? 'Indonesia',
                        'nidn_nim' => $m['nidn_nim'] ?? null,
                        'nip_nik' => $m['nip_nik'] ?? null,
                        'jabatan_fungsional' => $m['jabatan_fungsional'] ?? null,
                        'prodi' => $m['prodi'] ?? null,
                        'fakultas_prodi' => $m['fakultas_prodi'] ?? null,
                        'angkatan' => $m['angkatan'] ?? null,
                        'status_anggota' => $m['status_anggota'] ?? $defaultStatus,
                        'tugas' => $m['tugas'] ?? null,
                    ]);
                }
            }

            // Simpan Item RAB
            foreach ($budgetItems as $item) {
                $proposal->budgets()->create($item);
            }

            DB::commit();

            if ($validated['action_type'] === 'diajukan') {
                app(InAppNotificationService::class)->notifyAdminsDocumentSubmitted($proposal, 'Proposal');
            }

            $pesan = ($validated['action_type'] === 'diajukan')
                ? 'Usulan proposal berhasil diajukan ke P3M PKTJ.'
                : 'Draf usulan proposal berhasil disimpan.';

            return redirect()->route('dosen.proposals.show', $proposal)->with('success', $pesan);
        } catch (\Throwable $e) {
            DB::rollBack();
            if (isset($filePath) && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            return back()->withInput()->with('error', 'Terjadi kendala saat menyimpan usulan: '.$e->getMessage());
        }
    }

    /**
     * Tampilkan Ruang Kerja 1 Kegiatan dengan 3 Tab Fase (Proposal, Monev, Laporan Kegiatan).
     */
    public function show(Request $request, Proposal $proposal): View
    {
        $this->authorizeAccess($proposal);

        $proposal->load([
            'prodi',
            'ketua.prodi',
            'members',
            'budgets',
            'collaboration',
            'monev',
            'finalReport',
            'reviews.reviewer.prodi',
        ]);

        $activeReviews = $proposal->reviews
            ->filter(fn (ProposalReview $review) => ! $review->isRejected())
            ->values();

        $proposalReviews = $activeReviews
            ->filter(fn (ProposalReview $review) => ($review->tahap_review ?? ProposalReview::STAGE_PROPOSAL) === ProposalReview::STAGE_PROPOSAL)
            ->sortByDesc('created_at')
            ->values();

        $monevReviews = $activeReviews
            ->filter(fn (ProposalReview $review) => $review->tahap_review === ProposalReview::STAGE_MONEV)
            ->sortByDesc('created_at')
            ->values();

        $reportReviews = $activeReviews
            ->filter(fn (ProposalReview $review) => $review->tahap_review === ProposalReview::STAGE_FINAL_REPORT)
            ->sortByDesc('created_at')
            ->values();

        $isPostProposalUnlocked = in_array($proposal->status, FinalReportController::ELIGIBLE_STATUSES, true);

        $monev = $proposal->monev;
        $monevSubmitted = $monev && $monev->status_monev !== 'draft';
        $monevStage = $monevSubmitted ? MonevProgressController::resolveStage($monev->status_monev) : 0;
        $monevCompleted = $monevStage === 3;
        $visibleMonevScore = $monevCompleted ? $monev->total_skor_monev : null;
        $visibleMonevNotes = $monevCompleted ? $monev->catatan_reviewer : null;

        $finalReport = $proposal->finalReport;
        $reportSubmitted = $finalReport && $finalReport->status_laporan !== 'draft';
        $reportStage = match ($finalReport?->status_laporan) {
            'terkirim', 'diajukan' => 1,
            'proses_review', 'dalam_review' => 2,
            'revisi' => 3,
            'diterima' => 4,
            default => $proposal->status === 'archive' ? 4 : 0,
        };

        $requestedTab = (string) $request->query('tab', '');
        if (in_array($requestedTab, ['proposal', 'monev', 'laporan'], true)) {
            $activeTab = $requestedTab;
        } elseif (! $isPostProposalUnlocked) {
            $activeTab = 'proposal';
        } elseif ($finalReport !== null || in_array($proposal->status, ['laporan_akhir', 'archive'], true) || $monevCompleted) {
            $activeTab = 'laporan';
        } else {
            $activeTab = 'monev';
        }

        $proposalStage = match ($proposal->status) {
            'sedang_direview' => 2,
            'revisi' => 3,
            'diterima', 'ditolak', 'pelaksanaan', 'laporan_akhir', 'archive' => 4,
            default => 1,
        };

        $proposalRevisionMeta = $this->buildRevisionMeta(
            $proposalReviews->first(),
            $proposal->updated_at,
            $proposalReviews->pluck('file_catatan_revisi')->filter()->unique()->values()->all(),
            $proposal->batas_waktu_revisi
        );

        $reportNoteFiles = collect([$finalReport?->file_catatan_revisi])
            ->merge($reportReviews->pluck('file_catatan_revisi'))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $reportRevisionMeta = $this->buildRevisionMeta(
            $reportReviews->first(),
            $finalReport?->updated_at ?? $proposal->updated_at,
            $reportNoteFiles,
            $finalReport?->batas_waktu_revisi
        );

        return view('dosen.proposals.show', compact(
            'proposal',
            'activeTab',
            'isPostProposalUnlocked',
            'proposalStage',
            'proposalReviews',
            'proposalRevisionMeta',
            'monev',
            'monevSubmitted',
            'monevStage',
            'monevCompleted',
            'monevReviews',
            'visibleMonevScore',
            'visibleMonevNotes',
            'finalReport',
            'reportSubmitted',
            'reportStage',
            'reportReviews',
            'reportRevisionMeta'
        ));
    }

    /**
     * Tampilkan formulir edit usulan (hanya untuk status draft dan revisi).
     */
    public function edit(Proposal $proposal): View|RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, ['draft', 'revisi'])) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Usulan yang sedang diproses atau telah diverifikasi tidak dapat diubah.');
        }

        $user = Auth::user();
        $prodis = Prodi::orderBy('jenjang', 'desc')->get();
        $dosenList = User::where('id', '!=', $user->id)
            ->where('status_aktif', true)
            ->with('prodi')
            ->orderBy('name')
            ->get()
            ->filter(fn ($u) => $u->isDosen())
            ->values();

        $dosenDirectory = $this->buildDosenDirectory($dosenList);

        $kategoriBelanja = ProposalBudget::CATEGORIES;
        $schemeCatalog = Proposal::allSchemes($proposal->skema);
        $fundingSources = Proposal::FUNDING_SOURCES;
        $tahunOptions = $this->availableYears((int) $proposal->tahun_anggaran);
        $proposalWindow = GrantPeriod::stageWindow('proposal');

        $proposal->load(['members', 'budgets']);

        $activeCollaborations = Collaboration::where('status_kerjasama', 'aktif')
            ->orderBy('nama_mitra')
            ->get();

        return view('dosen.proposals.edit', compact(
            'proposal',
            'user',
            'prodis',
            'dosenList',
            'dosenDirectory',
            'kategoriBelanja',
            'schemeCatalog',
            'fundingSources',
            'tahunOptions',
            'proposalWindow',
            'activeCollaborations'
        ));
    }

    /**
     * Perbarui data usulan proposal.
     */
    public function update(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);
        $user = Auth::user();

        if (! in_array($proposal->status, ['draft', 'revisi'])) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Usulan tidak dalam status yang dapat diubah.');
        }

        $actionType = (string) $request->input('action_type', 'draft');
        $isDraft = $actionType === 'draft';

        if (! $isDraft && $proposal->status !== 'revisi') {
            $proposalWindow = GrantPeriod::stageWindow('proposal');
            if (! $proposalWindow['open']) {
                return back()->withInput()->withErrors([
                    'skema' => $proposalWindow['message'],
                ])->with('error', $proposalWindow['message']);
            }
        }

        $rules = [
            'jenis' => 'required|in:penelitian,pengabdian',
            'judul' => 'required|string|max:500',
            'abstrak' => 'nullable|string',
            'prodi_id' => $isDraft ? 'nullable|exists:prodis,id' : 'required|exists:prodis,id',
            'skema' => $isDraft ? 'nullable|string|max:150' : 'required|string|max:150',
            'tahun_anggaran' => $isDraft ? 'nullable|integer|min:2020|max:2035' : 'required|integer|min:2020|max:2035',
            'sumber_dana' => 'nullable|string|max:100',
            'kata_kunci' => 'nullable|string|max:255',
            'bidang_fokus' => 'nullable|string|max:150',
            'lama_kegiatan_tahun' => 'nullable|integer|min:1|max:5',
            'topik_kegiatan' => 'nullable|string|max:255',
            'lokasi_kegiatan' => 'nullable|string|max:255',
            'bank_nama' => 'nullable|string|max:100',
            'bank_rekening' => 'nullable|string|max:50',
            'bank_pemilik' => 'nullable|string|max:150',
            'nama_berkas_proposal' => 'nullable|string|max:255',
            'mitra_wajib' => 'nullable|boolean',
            'collaboration_id' => 'nullable|exists:collaborations,id',
            'nama_mitra' => 'nullable|string|max:255',
            'kontribusi_mitra' => 'nullable|string|max:255',
            'dana_mitra' => 'nullable|numeric|min:0',
            'dana_tambahan' => 'nullable|numeric|min:0',
            'file_mitra' => 'nullable|file|mimes:pdf|max:10240',
            'usulan_biaya' => 'nullable|numeric|min:0',
            'action_type' => 'required|in:draft,diajukan',
            'file_proposal' => 'nullable|file|mimes:pdf|max:10240',
            'persetujuan_konfirmasi' => 'nullable|boolean',
            'luaran_target' => 'nullable|array',
            'luaran_target.*.jenis' => 'required_with:luaran_target|string|max:100',
            'luaran_target.*.keterangan' => 'nullable|string|max:500',
            'luaran_target.*.kategori_status' => 'nullable|string|max:50',
            'jadwal_kegiatan' => 'nullable|array',
            'jadwal_kegiatan.*.nama_kegiatan' => 'required_with:jadwal_kegiatan|string|max:255',
            'jadwal_kegiatan.*.tahun' => 'nullable|integer|min:1|max:5',
            'jadwal_kegiatan.*.tanggal_mulai' => 'nullable|date',
            'jadwal_kegiatan.*.tanggal_selesai' => 'nullable|date|after_or_equal:jadwal_kegiatan.*.tanggal_mulai',
            'members' => 'nullable|array',
            'members.*.nama' => 'required_with:members|string|max:255',
            'members.*.peran' => 'required_with:members|string|max:50',
            'members.*.kategori_anggota' => 'nullable|string|max:30',
            'members.*.asal_instansi' => 'nullable|string|max:255',
            'members.*.negara' => 'nullable|string|max:100',
            'members.*.nidn_nim' => 'nullable|string|max:30',
            'members.*.nip_nik' => 'nullable|string|max:50',
            'members.*.jabatan_fungsional' => 'nullable|string|max:100',
            'members.*.prodi' => 'nullable|string|max:50',
            'members.*.fakultas_prodi' => 'nullable|string|max:150',
            'members.*.angkatan' => 'nullable|string|max:50',
            'members.*.status_anggota' => 'nullable|string|max:100',
            'members.*.tugas' => 'nullable|string|max:255',
            'budgets' => 'nullable|array',
            'budgets.*.kategori_belanja' => 'required_with:budgets|in:'.implode(',', array_keys(ProposalBudget::CATEGORIES)),
            'budgets.*.tahun_ke' => 'nullable|integer|min:1|max:5',
            'budgets.*.uraian' => 'required_with:budgets|string|max:255',
            'budgets.*.detail_item' => 'nullable|string|max:255',
            'budgets.*.penggunaan' => 'nullable|string|max:255',
            'budgets.*.volume' => 'nullable|numeric|min:0.01',
            'budgets.*.satuan' => 'nullable|string|max:50',
            'budgets.*.harga_satuan' => 'required_with:budgets|numeric|min:0',
            'budgets.*.total_harga' => 'nullable|numeric|min:0',
        ];

        $mitraWajib = Proposal::isMitraWajib($request->input('skema'), $request->boolean('mitra_wajib'));

        if ($request->action_type === 'diajukan') {
            if (! $proposal->file_proposal && ! $request->hasFile('file_proposal')) {
                $rules['file_proposal'] = 'required|file|mimes:pdf|max:10240';
            }
            $rules['persetujuan_konfirmasi'] = 'required|accepted';
            if ($mitraWajib) {
                $rules['nama_mitra'] = 'required|string|max:255';
                $rules['dana_mitra'] = 'required|numeric|min:0';
                if (! $proposal->file_mitra && ! $request->hasFile('file_mitra')) {
                    $rules['file_mitra'] = 'required|file|mimes:pdf|max:10240';
                }
            }
        }

        $customMessages = [
            'jadwal_kegiatan.*.tanggal_selesai.after_or_equal' => 'Tanggal selesai jadwal kegiatan tidak boleh lebih awal dari tanggal mulai.',
            'nama_mitra.required' => 'Nama mitra kerjasama wajib diisi karena skema usulan ini mewajibkan mitra.',
            'dana_mitra.required' => 'Nominal dana mitra dari luar wajib diisi karena skema usulan ini mewajibkan mitra.',
            'file_mitra.required' => 'Dokumen pendukung / surat kesediaan mitra wajib diunggah (format PDF, maks 10MB) karena skema usulan ini mewajibkan mitra.',
            'file_mitra.mimes' => 'Dokumen pendukung kemitraan wajib berformat PDF.',
            'file_mitra.max' => 'Ukuran berkas dokumen pendukung kemitraan maksimal 10 MB.',
            'persetujuan_konfirmasi.accepted' => 'Anda wajib mencentang pernyataan pertanggungjawaban sebelum mengirimkan proposal.',
            'persetujuan_konfirmasi.required' => 'Anda wajib mencentang pernyataan pertanggungjawaban sebelum mengirimkan proposal.',
        ];

        $validated = $request->validate($rules, $customMessages);

        if ($isDraft) {
            $validated['prodi_id'] = $validated['prodi_id'] ?? $proposal->prodi_id;
            $validated['skema'] = $validated['skema'] ?? $proposal->skema;
            $validated['tahun_anggaran'] = $validated['tahun_anggaran'] ?? $proposal->tahun_anggaran;
        }

        DB::beginTransaction();
        try {
            $filePath = $proposal->file_proposal;
            if ($request->hasFile('file_proposal')) {
                if ($filePath && Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
                $filePath = $request->file('file_proposal')->store('proposals', 'public');
                if (empty($validated['nama_berkas_proposal'])) {
                    $validated['nama_berkas_proposal'] = $request->file('file_proposal')->getClientOriginalName();
                }
            }

            // Unggah berkas mitra jika ada
            $fileMitraPath = $proposal->file_mitra;
            if ($request->hasFile('file_mitra')) {
                if ($fileMitraPath && Storage::disk('public')->exists($fileMitraPath)) {
                    Storage::disk('public')->delete($fileMitraPath);
                }
                $fileMitraPath = $request->file('file_mitra')->store('proposals_mitra', 'public');
            }

            // Hitung total anggaran (selalu hitung ulang volume x harga_satuan di server)
            $totalAnggaran = 0;
            $budgetItems = [];
            if (! empty($validated['budgets'])) {
                foreach ($validated['budgets'] as $b) {
                    $volume = isset($b['volume']) && is_numeric($b['volume']) && (float) $b['volume'] > 0 ? (float) $b['volume'] : 1.0;
                    $hargaSatuan = (float) ($b['harga_satuan'] ?? 0);
                    $subtotal = round($volume * $hargaSatuan, 2);
                    $totalAnggaran += $subtotal;

                    $budgetItems[] = [
                        'kategori_belanja' => $b['kategori_belanja'],
                        'tahun_ke' => $b['tahun_ke'] ?? 1,
                        'uraian' => $b['uraian'],
                        'detail_item' => $b['detail_item'] ?? ($b['satuan'] ?? null),
                        'penggunaan' => $b['penggunaan'] ?? null,
                        'volume' => $volume,
                        'satuan' => $b['satuan'] ?? ($b['detail_item'] ?? 'Paket'),
                        'harga_satuan' => $hargaSatuan,
                        'total_harga' => $subtotal,
                    ];
                }
            }

            if ($totalAnggaran == 0) {
                if (! empty($validated['usulan_biaya'])) {
                    $totalAnggaran = (float) $validated['usulan_biaya'];
                } else {
                    $totalAnggaran = $proposal->total_anggaran;
                }
            }

            if (! $isDraft) {
                $plafon = Proposal::budgetCeilingForScheme($validated['skema'] ?? $proposal->skema);
                if ($plafon !== null && $totalAnggaran > $plafon) {
                    DB::rollBack();
                    $plafonRp = 'Rp '.number_format($plafon, 0, ',', '.');
                    $totalRp = 'Rp '.number_format($totalAnggaran, 0, ',', '.');

                    return back()->withInput()->withErrors([
                        'usulan_biaya' => "Total RAB ({$totalRp}) melebihi plafon dana skema sebesar {$plafonRp}. Sesuaikan rincian anggaran atau simpan sebagai Draf terlebih dahulu.",
                    ]);
                }
            }

            $newStatus = $proposal->status;
            if ($proposal->status === 'draft' && $validated['action_type'] === 'diajukan') {
                $newStatus = 'diajukan';
            }

            $sumberDana = Proposal::resolveSumberDana($validated['sumber_dana'] ?? null, $validated['skema']);

            $proposal->update([
                'jenis' => $validated['jenis'],
                'judul' => $validated['judul'],
                'abstrak' => $validated['abstrak'] ?? null,
                'kata_kunci' => $validated['kata_kunci'] ?? null,
                'bidang_fokus' => $validated['bidang_fokus'] ?? null,
                'lama_kegiatan_tahun' => $validated['lama_kegiatan_tahun'] ?? 1,
                'topik_kegiatan' => $validated['topik_kegiatan'] ?? null,
                'lokasi_kegiatan' => $validated['lokasi_kegiatan'] ?? null,
                'prodi_id' => $validated['prodi_id'],
                'tahun_anggaran' => $validated['tahun_anggaran'],
                'skema' => $validated['skema'],
                'sumber_dana' => $sumberDana,
                'total_anggaran' => $totalAnggaran,
                'bank_nama' => $validated['bank_nama'] ?? ($proposal->bank_nama ?: $user->bank_nama),
                'bank_rekening' => $validated['bank_rekening'] ?? ($proposal->bank_rekening ?: $user->bank_rekening),
                'bank_pemilik' => $validated['bank_pemilik'] ?? ($proposal->bank_pemilik ?: ($user->bank_rekening ? $user->resolvedBankPemilik() : null)),
                'nama_berkas_proposal' => $validated['nama_berkas_proposal'] ?? $proposal->nama_berkas_proposal,
                'collaboration_id' => $validated['collaboration_id'] ?? null,
                'nama_mitra' => $validated['nama_mitra'] ?? null,
                'kontribusi_mitra' => $validated['kontribusi_mitra'] ?? null,
                'dana_mitra' => $validated['dana_mitra'] ?? null,
                'dana_tambahan' => $validated['dana_tambahan'] ?? null,
                'mitra_wajib' => $mitraWajib,
                'luaran_target' => $validated['luaran_target'] ?? null,
                'jadwal_kegiatan' => $validated['jadwal_kegiatan'] ?? null,
                'persetujuan_konfirmasi' => $request->boolean('persetujuan_konfirmasi'),
                'file_mitra' => $fileMitraPath,
                'file_proposal' => $filePath,
                'status' => $newStatus,
            ]);

            // Hapus anggota tim lama dan perbarui
            $proposal->members()->delete();
            if (! empty($validated['members'])) {
                foreach ($validated['members'] as $m) {
                    $userId = null;
                    if ($m['peran'] === 'dosen_anggota' && ! empty($m['nidn_nim'])) {
                        $matchedUser = User::where('nidn_nip', $m['nidn_nim'])->first();
                        $userId = $matchedUser?->id;
                    }

                    $kategori = $m['kategori_anggota'] ?? (($m['peran'] === 'mahasiswa') ? 'taruna' : 'internal');

                    $defaultStatus = match ($kategori) {
                        'eksternal' => 'Dosen Eksternal',
                        'taruna' => 'Taruna PKTJ',
                        default => 'Dosen Internal PKTJ',
                    };

                    $proposal->members()->create([
                        'user_id' => $userId,
                        'nama' => $m['nama'],
                        'peran' => $m['peran'],
                        'kategori_anggota' => $kategori,
                        'asal_instansi' => $m['asal_instansi'] ?? (($kategori === 'eksternal') ? null : 'Politeknik Keselamatan Transportasi Jalan'),
                        'negara' => $m['negara'] ?? 'Indonesia',
                        'nidn_nim' => $m['nidn_nim'] ?? null,
                        'nip_nik' => $m['nip_nik'] ?? null,
                        'jabatan_fungsional' => $m['jabatan_fungsional'] ?? null,
                        'prodi' => $m['prodi'] ?? null,
                        'fakultas_prodi' => $m['fakultas_prodi'] ?? null,
                        'angkatan' => $m['angkatan'] ?? null,
                        'status_anggota' => $m['status_anggota'] ?? $defaultStatus,
                        'tugas' => $m['tugas'] ?? null,
                    ]);
                }
            }

            // Hapus item RAB lama dan perbarui
            $proposal->budgets()->delete();
            foreach ($budgetItems as $item) {
                $proposal->budgets()->create($item);
            }

            DB::commit();

            if ($newStatus === 'diajukan' && ($validated['action_type'] ?? '') === 'diajukan') {
                app(InAppNotificationService::class)->notifyAdminsDocumentSubmitted($proposal, 'Proposal');
            }

            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('success', 'Pembaruan usulan proposal berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Gagal memperbarui usulan: '.$e->getMessage());
        }
    }

    /**
     * Hapus proposal (hanya jika masih status draft).
     */
    public function destroy(Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if ($proposal->status !== 'draft') {
            return back()->with('error', 'Hanya usulan berstatus draf yang dapat dihapus.');
        }

        if ($proposal->file_proposal && Storage::disk('public')->exists($proposal->file_proposal)) {
            Storage::disk('public')->delete($proposal->file_proposal);
        }

        $proposal->delete();

        return redirect()->route('dosen.dashboard')->with('success', 'Draf usulan proposal berhasil dihapus.');
    }

    /**
     * Kirimkan proposal berstatus draft menjadi diajukan.
     */
    public function submit(Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if ($proposal->status !== 'draft') {
            return back()->with('error', 'Usulan telah dikirimkan sebelumnya.');
        }

        if (! $proposal->file_proposal) {
            return back()->with('error', 'Mohon unggah berkas proposal PDF sebelum mengirimkan usulan.');
        }

        $proposal->update(['status' => 'diajukan']);

        app(InAppNotificationService::class)->notifyAdminsDocumentSubmitted($proposal, 'Proposal');

        return redirect()->route('dosen.proposals.show', $proposal)
            ->with('success', 'Usulan proposal berhasil dikirimkan ke P3M PKTJ untuk proses verifikasi berkas.');
    }

    /**
     * Unggah berkas perbaikan / revisi proposal yang diminta reviewer/admin.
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

        $catatanAdmin = $proposal->catatan_admin;
        if ($request->filled('catatan_pengusul')) {
            $catatanTambahan = '[Catatan Dosen Pengusul]: '.trim((string) $request->input('catatan_pengusul'));
            $catatanAdmin = $catatanAdmin ? ($catatanAdmin."\n".$catatanTambahan) : $catatanTambahan;
        }

        $proposal->update([
            'file_revisi' => $filePath,
            'status' => 'sedang_direview',
            'batas_waktu_revisi' => null,
            'catatan_admin' => $catatanAdmin,
        ]);

        $proposal->reopenStageReviewsForRevision(ProposalReview::STAGE_PROPOSAL);

        $redirectParams = $request->input('redirect_to') === 'workspace'
            ? ['proposal' => $proposal, 'tab' => 'proposal']
            : $proposal;

        return redirect()->route('dosen.proposals.show', $redirectParams)
            ->with('success', 'Berkas revisi proposal berhasil diunggah. Usulan kini kembali dalam penilaian penilai.');
    }

    /**
     * Proteksi otorisasi kepemilikan usulan.
     */
    protected function authorizeAccess(Proposal $proposal): void
    {
        if ($proposal->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak: Anda bukan ketua pengusul usulan ini.');
        }
    }

    /**
     * Hitung metadata batas waktu revisi, hitung mundur, dan berkas catatan penilai.
     *
     * @param  array<int, string>  $noteFiles
     * @return array{deadline: Carbon, sisaHari: int, isExpired: bool, latestReview: ?ProposalReview, noteFiles: array<int, string>}
     */
    protected function buildRevisionMeta(?ProposalReview $latestReview, Carbon $fallbackDate, array $noteFiles, ?Carbon $explicitDeadline = null): array
    {
        $now = Carbon::now();
        $deadline = $explicitDeadline
            ? $explicitDeadline->copy()->endOfDay()
            : ($latestReview?->batas_waktu_review
                ? Carbon::parse($latestReview->batas_waktu_review)->endOfDay()
                : $fallbackDate->copy()->addDays(7)->endOfDay());

        $diffHours = $now->diffInHours($deadline, false);

        return [
            'deadline' => $deadline,
            'sisaHari' => (int) ceil($diffHours / 24),
            'isExpired' => $diffHours < 0,
            'latestReview' => $latestReview,
            'noteFiles' => array_values($noteFiles),
        ];
    }

    /**
     * Susun direktori dosen PKTJ untuk pencarian anggota internal otomatis.
     *
     * @param  Collection<int, User>  $dosenList
     * @return list<array{id: int, name: string, nidn_nip: string, nip_nik: string, prodi_kode: string, prodi_label: string, jabatan_fungsional: string}>
     */
    protected function buildDosenDirectory($dosenList): array
    {
        return $dosenList->map(function (User $dosen): array {
            $prodiKode = $dosen->prodi?->kode_prodi ?? 'PKTJ';
            $prodiLabel = $dosen->prodi ? ($dosen->prodi->jenjang.' '.$dosen->prodi->kode_prodi) : 'PKTJ';

            return [
                'id' => $dosen->id,
                'name' => $dosen->name,
                'nidn_nip' => $dosen->nidn_nip ?? '',
                'nip_nik' => $dosen->resolvedNipNik() ?? '',
                'prodi_kode' => $prodiKode,
                'prodi_label' => $prodiLabel,
                'jabatan_fungsional' => $dosen->jabatan_fungsional ?: ($dosen->keahlian ? 'Dosen Tetap' : 'Tenaga Pengajar'),
            ];
        })->values()->all();
    }

    /**
     * Ambil skema bawaan pertama sesuai jenis kegiatan (Penelitian / Pengabdian).
     */
    protected function defaultSchemeForJenis(string $jenis): string
    {
        foreach (Proposal::SCHEMES as $schemeName => $cfg) {
            if (($cfg['jenis'] ?? 'penelitian') === $jenis) {
                return $schemeName;
            }
        }

        return array_key_first(Proposal::SCHEMES) ?? 'Penelitian Dosen Pemula (PDP)';
    }

    /**
     * Hasilkan daftar pilihan tahun anggaran dinamis (tahun berjalan -1 s.d. +3).
     *
     * @return list<int>
     */
    protected function availableYears(?int $includeYear = null): array
    {
        $currentYear = (int) date('Y');
        $years = range($currentYear - 1, $currentYear + 3);

        if ($includeYear !== null && $includeYear >= 2020 && ! in_array($includeYear, $years, true)) {
            $years[] = $includeYear;
            sort($years);
        }

        return array_values($years);
    }
}
