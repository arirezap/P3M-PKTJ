<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\GrantPeriod;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\ProposalBudget;
use App\Models\ProposalFinalReport;
use App\Models\ProposalReview;
use App\Models\User;
use App\Services\InAppNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FinalReportController extends Controller
{
    /**
     * Status usulan yang berhak mengakses dan menyampaikan Laporan Kegiatan.
     *
     * @var array<int, string>
     */
    public const ELIGIBLE_STATUSES = ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'];

    /**
     * Alihkan rute daftar Laporan Kegiatan lama secara aman ke halaman terpadu Usulan & Kegiatan Saya.
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('dosen.activities.index', array_filter([
            'fase' => 'laporan',
            'search' => $request->query('search'),
        ]));
    }

    /**
     * Tampilkan formulir pengisian Laporan Kegiatan 4 langkah dengan pewarisan data Proposal.
     */
    public function create(Proposal $proposal, Request $request): View|RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, self::ELIGIBLE_STATUSES, true)) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Laporan kegiatan hanya dapat disampaikan untuk usulan yang telah disetujui / dalam pelaksanaan.');
        }

        $report = $proposal->finalReport;
        if ($report && ! in_array($report->status_laporan, ['draft', 'revisi'], true) && ! $request->boolean('edit')) {
            return redirect()->route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'laporan']);
        }

        $proposal->load(['prodi', 'ketua.prodi', 'budgets', 'members', 'finalReport']);

        $prodis = Prodi::orderBy('jenjang', 'desc')->get();
        $dosenDirectory = User::where('id', '!=', Auth::id())
            ->where('status_aktif', true)
            ->with('prodi')
            ->orderBy('name')
            ->get()
            ->filter(fn ($u) => $u->isDosen())
            ->values()
            ->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'nidn_nip' => $u->nidn_nip ?? '',
                'nip_nik' => $u->nip_nik ?? '',
                'jabatan_fungsional' => $u->jabatan_fungsional ?? '',
                'prodi_code' => $u->prodi ? trim(($u->prodi->jenjang ? $u->prodi->jenjang.' ' : '').$u->prodi->kode_prodi) : '',
            ])
            ->all();
        $kategoriBelanja = ProposalBudget::CATEGORIES;

        $currentStep = min(4, max(1, (int) $request->query('sub', 1)));

        return view('dosen.final-reports.create', compact(
            'proposal',
            'currentStep',
            'prodis',
            'dosenDirectory',
            'kategoriBelanja'
        ));
    }

    /**
     * Simpan pembaruan Sub Menu 1 (1. Identitas Laporan) sebagai draf laporan dan sinkronkan ke usulan.
     */
    public function updateIdentitas(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, self::ELIGIBLE_STATUSES, true)) {
            return redirect()->route('dosen.final-reports.index')
                ->with('error', 'Status usulan saat ini tidak mengizinkan pembaruan identitas laporan kegiatan.');
        }

        $validated = $request->validate([
            'jenis' => 'required|in:penelitian,pengabdian',
            'judul' => 'required|string|max:500',
            'abstrak' => 'required|string',
            'kata_kunci' => 'required|string|max:255',
            'bidang_fokus' => 'required|string|max:255',
            'topik_kegiatan' => 'required|string|max:255',
            'tahun_anggaran' => 'required|integer|digits:4|min:2020|max:2099',
            'lokasi_kegiatan' => 'required|string|max:255',
        ], [
            'jenis.required' => 'Jenis kegiatan wajib dipilih.',
            'jenis.in' => 'Pilihan jenis kegiatan tidak sah.',
            'judul.required' => 'Judul laporan kegiatan wajib diisi.',
            'judul.max' => 'Judul laporan kegiatan maksimal 500 karakter.',
            'abstrak.required' => 'Abstrak laporan kegiatan wajib diisi.',
            'kata_kunci.required' => 'Kata kunci kegiatan wajib diisi.',
            'bidang_fokus.required' => 'Bidang fokus kegiatan wajib diisi.',
            'topik_kegiatan.required' => 'Topik kegiatan wajib diisi.',
            'tahun_anggaran.required' => 'Tahun pelaksanaan kegiatan wajib diisi.',
            'tahun_anggaran.integer' => 'Tahun pelaksanaan harus berupa angka.',
            'tahun_anggaran.digits' => 'Tahun kegiatan harus berupa 4 digit angka.',
            'lokasi_kegiatan.required' => 'Lokasi penelitian / pelaksanaan wajib diisi.',
        ]);

        $existingStatus = $proposal->finalReport?->status_laporan;
        $statusLaporan = $existingStatus && $existingStatus !== 'draft' ? $existingStatus : 'draft';

        $proposal->finalReport()->updateOrCreate(
            ['proposal_id' => $proposal->id],
            [
                'user_id' => Auth::id(),
                'identitas_jenis' => $validated['jenis'],
                'identitas_judul' => $validated['judul'],
                'identitas_abstrak' => $validated['abstrak'],
                'identitas_kata_kunci' => $validated['kata_kunci'],
                'identitas_bidang_fokus' => $validated['bidang_fokus'],
                'identitas_topik_kegiatan' => $validated['topik_kegiatan'],
                'identitas_tahun' => (int) $validated['tahun_anggaran'],
                'identitas_lokasi_penelitian' => $validated['lokasi_kegiatan'],
                'status_laporan' => $statusLaporan,
            ]
        );

        $proposal->update([
            'jenis' => $validated['jenis'],
            'judul' => $validated['judul'],
            'abstrak' => $validated['abstrak'],
            'kata_kunci' => $validated['kata_kunci'],
            'bidang_fokus' => $validated['bidang_fokus'],
            'topik_kegiatan' => $validated['topik_kegiatan'],
            'tahun_anggaran' => (int) $validated['tahun_anggaran'],
            'lokasi_kegiatan' => $validated['lokasi_kegiatan'],
        ]);

        return redirect()->route('dosen.final-reports.create', ['proposal' => $proposal, 'sub' => 2])
            ->with('success', 'Identitas Laporan berhasil disimpan. Silakan lanjutkan melengkapi susunan anggota dan berkas laporan akhir.');
    }

    /**
     * Simpan draf atau kirim final Laporan Kegiatan 4 langkah beserta realisasi anggaran 100%.
     */
    public function store(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, self::ELIGIBLE_STATUSES, true)) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Status usulan saat ini tidak mengizinkan penyerahan laporan akhir.');
        }

        $actionType = (string) $request->input('action_type', 'terkirim');
        $isDraft = ($actionType === 'draft');

        $existingReport = $proposal->finalReport;

        if (! $isDraft && $existingReport?->status_laporan !== 'revisi') {
            $laporanWindow = GrantPeriod::stageWindow('laporan');
            if (! $laporanWindow['open']) {
                return back()->withInput()->with('error', $laporanWindow['message']);
            }
        }
        $hasExistingPdf = $existingReport && filled($existingReport->file_laporan_akhir);

        $validated = $request->validate([
            'jenis' => 'nullable|in:penelitian,pengabdian',
            'judul' => 'nullable|string|max:500',
            'abstrak' => 'nullable|string',
            'kata_kunci' => 'nullable|string|max:255',
            'bidang_fokus' => 'nullable|string|max:255',
            'topik_kegiatan' => 'nullable|string|max:255',
            'tahun_anggaran' => 'nullable|integer|digits:4|min:2020|max:2099',
            'lokasi_kegiatan' => 'nullable|string|max:255',
            'file_laporan_akhir' => ($isDraft || $hasExistingPdf) ? 'nullable|file|mimes:pdf|max:20480' : 'required|file|mimes:pdf|max:20480',
            'nama_berkas_laporan' => 'nullable|string|max:255',
            'ringkasan_hasil' => 'nullable|string',
            'ada_perubahan_anggota' => 'nullable|boolean',
            'perubahan_anggota' => 'nullable|string',
            'members' => 'nullable|array',
            'members.*.nama' => 'required_with:members|string|max:255',
            'members.*.peran' => 'nullable|string|max:50',
            'members.*.kategori_anggota' => 'nullable|in:internal,eksternal,taruna',
            'members.*.asal_instansi' => 'nullable|string|max:255',
            'members.*.negara' => 'nullable|string|max:100',
            'members.*.nidn_nim' => 'nullable|string|max:30',
            'members.*.nip_nik' => 'nullable|string|max:50',
            'members.*.jabatan_fungsional' => 'nullable|string|max:100',
            'members.*.prodi' => 'nullable|string|max:50',
            'members.*.fakultas_prodi' => 'nullable|string|max:150',
            'members.*.angkatan' => 'nullable|string|max:50',
            'members.*.tugas' => 'nullable|string|max:255',
            'realisasi' => 'nullable|array',
            'total_realisasi_anggaran' => 'nullable|numeric|min:0',
            'file_bukti_spj' => 'nullable|file|mimes:pdf,zip,rar|max:20480',
            'luaran' => 'nullable|array',
            'luaran_items' => 'nullable|array',
            'luaran_items.*.jenis' => 'required_with:luaran_items|in:'.implode(',', ProposalFinalReport::OUTPUT_TYPES),
            'luaran_items.*.keterangan' => 'nullable|string|max:500',
            'luaran_items.*.status_capaian' => 'nullable|in:'.implode(',', array_keys(ProposalFinalReport::OUTPUT_STATUSES)),
            'luaran_items.*.tautan' => 'nullable|string|max:500',
            'luaran_items.*.existing_file' => 'nullable|string|max:500',
            'luaran_files' => 'nullable|array',
            'luaran_files.*' => 'nullable|file|mimes:pdf,zip,rar|max:20480',
            'pernyataan_keaslian' => $isDraft ? 'nullable' : 'required|accepted',
        ], [
            'file_laporan_akhir.required' => 'Berkas Laporan Akhir (PDF) wajib diunggah sebelum mengirim laporan.',
            'file_laporan_akhir.mimes' => 'Berkas Laporan Akhir wajib berformat PDF.',
            'file_laporan_akhir.max' => 'Ukuran berkas Laporan Akhir maksimal 20 MB.',
            'luaran_files.*.mimes' => 'Berkas bukti hasil luaran wajib berformat PDF, ZIP, atau RAR.',
            'luaran_files.*.max' => 'Ukuran berkas bukti hasil luaran maksimal 20 MB.',
            'pernyataan_keaslian.required' => 'Kotak centang pernyataan pertanggungjawaban wajib dicentang sebelum mengirim laporan.',
            'pernyataan_keaslian.accepted' => 'Kotak centang pernyataan pertanggungjawaban wajib dicentang sebelum mengirim laporan.',
        ]);

        // Unggah Berkas Laporan Akhir PDF bila ada
        $fileLaporanPath = $existingReport?->file_laporan_akhir;
        if ($request->hasFile('file_laporan_akhir')) {
            $fileLaporanPath = $request->file('file_laporan_akhir')->store('final_reports', 'public');
        }

        // Unggah Bukti SPJ bila ada
        $fileSpjPath = $existingReport?->file_bukti_spj;
        if ($request->hasFile('file_bukti_spj')) {
            $fileSpjPath = $request->file('file_bukti_spj')->store('final_reports_spj', 'public');
        }

        // Proses daftar luaran terstruktur + unggahan berkas bukti hasil luaran
        $capaianLuaran = is_array($existingReport?->capaian_luaran) ? $existingReport->capaian_luaran : [];
        if (isset($validated['luaran']) && is_array($validated['luaran'])) {
            $capaianLuaran = array_merge($capaianLuaran, $validated['luaran']);
        }
        if (array_key_exists('luaran_items', $validated)) {
            $uploadedOutputFiles = $request->file('luaran_files', []);
            $processedItems = [];
            foreach (($validated['luaran_items'] ?? []) as $idx => $item) {
                $outputFilePath = ! empty($item['existing_file']) ? (string) $item['existing_file'] : null;
                if (isset($uploadedOutputFiles[$idx]) && $uploadedOutputFiles[$idx]->isValid()) {
                    if ($outputFilePath && Storage::disk('public')->exists($outputFilePath)) {
                        Storage::disk('public')->delete($outputFilePath);
                    }
                    $outputFilePath = $uploadedOutputFiles[$idx]->store('final_reports_outputs', 'public');
                }
                $processedItems[] = [
                    'jenis' => (string) ($item['jenis'] ?? 'Jurnal Nasional'),
                    'keterangan' => trim((string) ($item['keterangan'] ?? '')),
                    'status_capaian' => (string) ($item['status_capaian'] ?? 'proses'),
                    'tautan' => trim((string) ($item['tautan'] ?? '')),
                    'file_bukti' => $outputFilePath,
                ];
            }
            $capaianLuaran['items'] = $processedItems;
        }

        // Hitung akumulasi realisasi anggaran
        $totalRealisasi = 0;
        if (! empty($validated['realisasi'])) {
            foreach ($validated['realisasi'] as $item) {
                $totalRealisasi += (float) ($item['realisasi'] ?? 0);
            }
        } elseif (isset($validated['total_realisasi_anggaran']) && $validated['total_realisasi_anggaran'] !== null) {
            $totalRealisasi = (float) $validated['total_realisasi_anggaran'];
        } elseif ($existingReport) {
            $totalRealisasi = (float) $existingReport->total_realisasi_anggaran;
        }

        $identitasJenis = $validated['jenis'] ?? $existingReport?->identitas_jenis ?? $proposal->jenis;
        $identitasJudul = $validated['judul'] ?? $existingReport?->identitas_judul ?? $proposal->judul;
        $identitasAbstrak = $validated['abstrak'] ?? $existingReport?->identitas_abstrak ?? $proposal->abstrak;
        $identitasKataKunci = $validated['kata_kunci'] ?? $existingReport?->identitas_kata_kunci ?? $proposal->kata_kunci;
        $identitasBidangFokus = $validated['bidang_fokus'] ?? $existingReport?->identitas_bidang_fokus ?? $proposal->bidang_fokus;
        $identitasTopik = $validated['topik_kegiatan'] ?? $existingReport?->identitas_topik_kegiatan ?? $proposal->topik_kegiatan;
        $identitasTahun = isset($validated['tahun_anggaran']) ? (int) $validated['tahun_anggaran'] : ($existingReport?->identitas_tahun ?? $proposal->tahun_anggaran);
        $identitasLokasi = $validated['lokasi_kegiatan'] ?? $existingReport?->identitas_lokasi_penelitian ?? $proposal->lokasi_kegiatan;

        DB::transaction(function () use (
            $proposal,
            $existingReport,
            $validated,
            $request,
            $fileLaporanPath,
            $fileSpjPath,
            $totalRealisasi,
            $capaianLuaran,
            $isDraft,
            $identitasJenis,
            $identitasJudul,
            $identitasAbstrak,
            $identitasKataKunci,
            $identitasBidangFokus,
            $identitasTopik,
            $identitasTahun,
            $identitasLokasi
        ): void {
            $proposal->finalReport()->updateOrCreate(
                ['proposal_id' => $proposal->id],
                [
                    'user_id' => Auth::id(),
                    'identitas_jenis' => $identitasJenis,
                    'identitas_judul' => $identitasJudul,
                    'identitas_abstrak' => $identitasAbstrak,
                    'identitas_kata_kunci' => $identitasKataKunci,
                    'identitas_bidang_fokus' => $identitasBidangFokus,
                    'identitas_topik_kegiatan' => $identitasTopik,
                    'identitas_tahun' => $identitasTahun,
                    'identitas_lokasi_penelitian' => $identitasLokasi,
                    'file_laporan_akhir' => $fileLaporanPath,
                    'nama_berkas_laporan' => $validated['nama_berkas_laporan'] ?? $existingReport?->nama_berkas_laporan,
                    'ringkasan_hasil' => $validated['ringkasan_hasil'] ?? $existingReport?->ringkasan_hasil,
                    'perubahan_anggota' => $validated['perubahan_anggota'] ?? $existingReport?->perubahan_anggota,
                    'total_realisasi_anggaran' => $totalRealisasi,
                    'rincian_realisasi' => $validated['realisasi'] ?? $existingReport?->rincian_realisasi,
                    'file_bukti_spj' => $fileSpjPath,
                    'capaian_luaran' => $capaianLuaran,
                    'status_laporan' => $isDraft ? 'draft' : 'terkirim',
                    'tanggal_penyerahan' => $isDraft ? $existingReport?->tanggal_penyerahan : now(),
                ]
            );

            if ($request->boolean('ada_perubahan_anggota')) {
                $proposal->members()->delete();
                foreach (($validated['members'] ?? []) as $m) {
                    $kategori = $m['kategori_anggota'] ?? 'internal';
                    $peran = $m['peran'] ?? ($kategori === 'taruna' ? 'mahasiswa' : 'dosen_anggota');
                    $userId = null;
                    if ($kategori === 'internal' && ! empty($m['nidn_nim'])) {
                        $userId = User::where('nidn_nip', $m['nidn_nim'])->value('id');
                    }
                    $defaultStatus = match ($kategori) {
                        'eksternal' => 'Dosen Eksternal',
                        'taruna' => 'Taruna PKTJ',
                        default => 'Dosen Internal PKTJ',
                    };

                    $proposal->members()->create([
                        'user_id' => $userId,
                        'nama' => $m['nama'],
                        'peran' => $peran,
                        'kategori_anggota' => $kategori,
                        'asal_instansi' => $m['asal_instansi'] ?? ($kategori === 'eksternal' ? null : 'Politeknik Keselamatan Transportasi Jalan'),
                        'negara' => $m['negara'] ?? 'Indonesia',
                        'nidn_nim' => $m['nidn_nim'] ?? null,
                        'nip_nik' => $m['nip_nik'] ?? null,
                        'jabatan_fungsional' => $m['jabatan_fungsional'] ?? null,
                        'prodi' => $m['prodi'] ?? null,
                        'fakultas_prodi' => $m['fakultas_prodi'] ?? null,
                        'angkatan' => $m['angkatan'] ?? null,
                        'status_anggota' => $defaultStatus,
                        'tugas' => $m['tugas'] ?? null,
                    ]);
                }
            }

            $proposalUpdates = array_filter([
                'jenis' => $validated['jenis'] ?? null,
                'judul' => $validated['judul'] ?? null,
                'abstrak' => $validated['abstrak'] ?? null,
                'kata_kunci' => $validated['kata_kunci'] ?? null,
                'bidang_fokus' => $validated['bidang_fokus'] ?? null,
                'topik_kegiatan' => $validated['topik_kegiatan'] ?? null,
                'tahun_anggaran' => isset($validated['tahun_anggaran']) ? (int) $validated['tahun_anggaran'] : null,
                'lokasi_kegiatan' => $validated['lokasi_kegiatan'] ?? null,
            ], fn ($v) => $v !== null && $v !== '');

            if (! $isDraft && $proposal->status !== 'archive') {
                $proposalUpdates['status'] = 'laporan_akhir';
            }

            if (! empty($proposalUpdates)) {
                $proposal->update($proposalUpdates);
            }
        });

        if ($isDraft) {
            return redirect()->route('dosen.final-reports.create', $proposal)
                ->with('success', 'Draf Laporan Kegiatan berhasil disimpan.');
        }

        app(InAppNotificationService::class)->notifyAdminsDocumentSubmitted($proposal, 'Laporan Akhir');

        return redirect()->route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'laporan'])
            ->with('success', 'Naskah Laporan Akhir dan rekapitulasi realisasi anggaran berhasil dikirimkan ke P3M PKTJ.');
    }

    /**
     * Tampilkan detail dokumen Laporan Akhir dan status telaah reviewer.
     */
    public function show(Proposal $proposal): View|RedirectResponse
    {
        $this->authorizeAccess($proposal);

        $finalReport = $proposal->finalReport;
        if (! $finalReport) {
            return redirect()->route('dosen.proposals.final-report.create', $proposal)
                ->with('info', 'Laporan akhir belum disampaikan. Silakan unggah dokumen laporan akhir.');
        }

        return view('dosen.final-reports.show', compact('proposal', 'finalReport'));
    }

    /**
     * Unggah berkas perbaikan / revisi laporan akhir jika diminta reviewer.
     */
    public function uploadRevision(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        $finalReport = $proposal->finalReport;
        if (! $finalReport || $finalReport->status_laporan !== 'revisi') {
            return back()->with('error', 'Laporan akhir tidak dalam status revisi.');
        }

        $request->validate([
            'file_revisi_laporan' => 'required|file|mimes:pdf|max:20480',
        ]);

        if ($finalReport->file_revisi_laporan && Storage::disk('public')->exists($finalReport->file_revisi_laporan)) {
            Storage::disk('public')->delete($finalReport->file_revisi_laporan);
        }

        $filePath = $request->file('file_revisi_laporan')->store('final_reports_revisi', 'public');

        $finalReport->update([
            'file_revisi_laporan' => $filePath,
            'status_laporan' => 'proses_review',
            'batas_waktu_revisi' => null,
        ]);

        $proposal->reopenStageReviewsForRevision(ProposalReview::STAGE_FINAL_REPORT);

        $redirectRoute = $request->input('redirect_to') === 'workspace'
            ? route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'laporan'])
            : route('dosen.proposals.final-report.show', $proposal);

        return redirect($redirectRoute)
            ->with('success', 'Berkas revisi Laporan Akhir berhasil diunggah. Dokumen kini dalam proses evaluasi kembali.');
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
}
