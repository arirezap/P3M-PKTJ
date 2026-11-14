<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
     * Tampilkan daftar usulan kegiatan yang siap atau sedang dalam tahap Laporan Kegiatan.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $search = trim((string) $request->query('search', ''));
        $statusFilter = (string) $request->query('status_laporan', 'semua');

        $query = Proposal::where('user_id', $user->id)
            ->whereIn('status', self::ELIGIBLE_STATUSES)
            ->with(['prodi', 'finalReport'])
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kode_usulan', 'like', "%{$search}%")
                    ->orWhere('skema', 'like', "%{$search}%");
            });
        }

        if ($statusFilter === 'belum') {
            $query->where(function ($q) {
                $q->whereDoesntHave('finalReport')
                    ->orWhereHas('finalReport', fn ($f) => $f->where('status_laporan', 'draft'));
            });
        } elseif ($statusFilter === 'terkirim') {
            $query->whereHas('finalReport', fn ($f) => $f->where('status_laporan', '!=', 'draft'));
        }

        $proposals = $query->paginate(10)->withQueryString();

        $allEligible = Proposal::where('user_id', $user->id)
            ->whereIn('status', self::ELIGIBLE_STATUSES)
            ->with('finalReport')
            ->get();

        $countSiapLaporan = $allEligible->count();
        $countPerluLaporan = $allEligible->filter(
            fn ($p) => ! $p->finalReport || $p->finalReport->status_laporan === 'draft'
        )->count();
        $countLaporanDiserahkan = $allEligible->filter(
            fn ($p) => $p->finalReport && $p->finalReport->status_laporan !== 'draft'
        )->count();

        return view('dosen.final-reports.index', compact(
            'proposals',
            'user',
            'search',
            'statusFilter',
            'countSiapLaporan',
            'countPerluLaporan',
            'countLaporanDiserahkan'
        ));
    }

    /**
     * Tampilkan formulir tahapan pengisian Laporan Kegiatan (Sub Menu 1 s.d 6).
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
            return redirect()->route('dosen.proposals.final-report.show', $proposal);
        }

        $proposal->load(['prodi', 'budgets', 'members', 'finalReport']);

        $currentSub = (int) $request->query('sub', 1);
        if ($currentSub < 1 || $currentSub > 6) {
            $currentSub = 1;
        }

        return view('dosen.final-reports.create', compact('proposal', 'currentSub'));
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
     * Simpan naskah Laporan Akhir beserta pembukuan realisasi anggaran 100%.
     */
    public function store(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, self::ELIGIBLE_STATUSES, true)) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Status usulan saat ini tidak mengizinkan penyerahan laporan akhir.');
        }

        $validated = $request->validate([
            'file_laporan_akhir' => 'required|file|mimes:pdf|max:20480',
            'ringkasan_hasil' => 'nullable|string',
            'perubahan_anggota' => 'nullable|string',
            'realisasi' => 'nullable|array',
            'total_realisasi_anggaran' => 'nullable|numeric|min:0',
            'file_bukti_spj' => 'nullable|file|mimes:pdf,zip,rar|max:20480',
            'luaran' => 'nullable|array',
        ]);

        // Unggah Berkas Laporan Akhir PDF
        $fileLaporanPath = $request->file('file_laporan_akhir')->store('final_reports', 'public');

        // Unggah Bukti SPJ jika ada
        $fileSpjPath = null;
        if ($request->hasFile('file_bukti_spj')) {
            $fileSpjPath = $request->file('file_bukti_spj')->store('final_reports_spj', 'public');
        }

        // Hitung akumulasi realisasi anggaran
        $totalRealisasi = 0;
        if (! empty($validated['realisasi'])) {
            foreach ($validated['realisasi'] as $item) {
                $totalRealisasi += (float) ($item['realisasi'] ?? 0);
            }
        } elseif (! empty($validated['total_realisasi_anggaran'])) {
            $totalRealisasi = (float) $validated['total_realisasi_anggaran'];
        }

        $existingReport = $proposal->finalReport;

        $proposal->finalReport()->updateOrCreate(
            ['proposal_id' => $proposal->id],
            [
                'user_id' => Auth::id(),
                'identitas_jenis' => $existingReport?->identitas_jenis ?? $proposal->jenis,
                'identitas_judul' => $existingReport?->identitas_judul ?? $proposal->judul,
                'identitas_abstrak' => $existingReport?->identitas_abstrak ?? $proposal->abstrak,
                'identitas_kata_kunci' => $existingReport?->identitas_kata_kunci ?? $proposal->kata_kunci,
                'identitas_bidang_fokus' => $existingReport?->identitas_bidang_fokus ?? $proposal->bidang_fokus,
                'identitas_topik_kegiatan' => $existingReport?->identitas_topik_kegiatan ?? $proposal->topik_kegiatan,
                'identitas_tahun' => $existingReport?->identitas_tahun ?? $proposal->tahun_anggaran,
                'identitas_lokasi_penelitian' => $existingReport?->identitas_lokasi_penelitian ?? $proposal->lokasi_kegiatan,
                'file_laporan_akhir' => $fileLaporanPath,
                'ringkasan_hasil' => $validated['ringkasan_hasil'] ?? null,
                'perubahan_anggota' => $validated['perubahan_anggota'] ?? null,
                'total_realisasi_anggaran' => $totalRealisasi,
                'rincian_realisasi' => $validated['realisasi'] ?? null,
                'file_bukti_spj' => $fileSpjPath ?? ($existingReport?->file_bukti_spj),
                'capaian_luaran' => $validated['luaran'] ?? null,
                'status_laporan' => 'terkirim',
                'tanggal_penyerahan' => now(),
            ]
        );

        if ($proposal->status !== 'archive') {
            $proposal->update(['status' => 'laporan_akhir']);
        }

        return redirect()->route('dosen.proposals.final-report.show', $proposal)
            ->with('success', 'Naskah Laporan Akhir dan rekapitulasi realisasi anggaran berhasil diserahkan ke P3M PKTJ.');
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
        ]);

        return redirect()->route('dosen.proposals.final-report.show', $proposal)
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
