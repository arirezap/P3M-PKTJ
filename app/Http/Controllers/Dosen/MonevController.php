<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\GrantPeriod;
use App\Models\Proposal;
use App\Models\ProposalMonev;
use App\Models\ProposalReview;
use App\Services\InAppNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MonevController extends Controller
{
    /**
     * Alihkan rute daftar Monev lama secara aman ke halaman terpadu Usulan & Kegiatan Saya.
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('dosen.activities.index', array_filter([
            'fase' => 'monev',
            'search' => $request->query('search'),
        ]));
    }

    /**
     * Tampilkan formulir pengisian Monev 2 langkah (seragam Penelitian & Pengabdian).
     */
    public function create(Proposal $proposal, Request $request): View|RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'], true)) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Instrumen Monev hanya dapat diisi setelah usulan disetujui / dalam tahap pelaksanaan.');
        }

        if ($proposal->monev && ! in_array($proposal->monev->status_monev, ['draft', 'revisi'], true) && ! $request->has('edit')) {
            return redirect()->route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'monev']);
        }

        $proposal->load(['prodi', 'monev']);
        $currentStep = ((int) $request->query('sub', 1)) >= 2 ? 2 : 1;
        $mcSchema = ProposalMonev::multipleChoiceSchema($proposal->jenis);
        $essaySchema = ProposalMonev::essaySchema($proposal->jenis);

        return view('dosen.monev.create', compact('proposal', 'currentStep', 'mcSchema', 'essaySchema'));
    }

    /**
     * Simpan pembaruan Sub Menu 1 (Identitas Laporan Monev) dan alihkan ke Sub Menu 2.
     */
    public function updateIdentitas(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'])) {
            return redirect()->route('dosen.monev.index')
                ->with('error', 'Status usulan saat ini tidak mengizinkan pembaruan Monev.');
        }

        $validated = $request->validate([
            'jenis' => 'required|in:penelitian,pengabdian',
            'judul' => 'required|string|max:500',
            'ringkasan' => 'required|string',
            'kata_kunci' => 'required|string|max:255',
            'bidang_fokus' => 'required|string|max:255',
            'topik_kegiatan' => 'required|string|max:255',
            'tahun_anggaran' => 'required|integer|digits:4',
            'lokasi_kegiatan' => 'required|string|max:255',
        ], [
            'jenis.required' => 'Jenis kegiatan wajib dipilih.',
            'jenis.in' => 'Pilihan jenis kegiatan tidak sah.',
            'judul.required' => 'Judul usulan kegiatan wajib diisi.',
            'ringkasan.required' => 'Ringkasan kegiatan wajib diisi.',
            'kata_kunci.required' => 'Kata kunci kegiatan wajib diisi.',
            'bidang_fokus.required' => 'Bidang fokus kegiatan wajib diisi.',
            'topik_kegiatan.required' => 'Topik kegiatan wajib diisi.',
            'tahun_anggaran.required' => 'Tahun pelaksanaan kegiatan wajib diisi.',
            'tahun_anggaran.digits' => 'Tahun kegiatan harus berupa 4 digit angka.',
            'lokasi_kegiatan.required' => 'Lokasi penelitian / pelaksanaan wajib diisi.',
        ]);

        $proposal->update([
            'jenis' => $validated['jenis'],
            'judul' => $validated['judul'],
            'abstrak' => $validated['ringkasan'],
            'kata_kunci' => $validated['kata_kunci'],
            'bidang_fokus' => $validated['bidang_fokus'],
            'topik_kegiatan' => $validated['topik_kegiatan'],
            'tahun_anggaran' => $validated['tahun_anggaran'],
            'lokasi_kegiatan' => $validated['lokasi_kegiatan'],
        ]);

        return redirect()->route('dosen.monev.create', ['proposal' => $proposal, 'sub' => 2])
            ->with('success', 'Identitas Laporan Monev berhasil disimpan. Silakan lanjutkan pengisian instrumen pada Sub Menu 2: Laporan Monev.');
    }

    /**
     * Simpan instrumen Monev (Sub Menu 2: 7 PG + 7 Essai + Bukti Luaran) dan alihkan ke Sub Menu 3.
     */
    public function updateLaporan(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'])) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Status usulan saat ini tidak mengizinkan pembaruan Monev.');
        }

        $validated = $request->validate([
            // 7 Pertanyaan Pilihan Ganda Capaian
            'capaian_penelitian' => 'required|string|max:50',
            'publikasi_ilmiah' => 'required|string|max:50',
            'pemakalah_ilmiah' => 'required|string|max:50',
            'hki' => 'required|string|max:50',
            'teknologi_tepat_guna' => 'required|string|max:50',
            'produk_purwarupa' => 'required|string|max:50',
            'buku_ajar' => 'required|string|max:50',

            // 7 Pertanyaan Essai Kesesuaian
            'kegiatan_terlaksana' => 'required|string',
            'kesesuaian_waktu' => 'required|string',
            'kesesuaian_metode' => 'required|string',
            'kesesuaian_personalia' => 'required|string',
            'kesesuaian_anggaran' => 'required|string',
            'kesesuaian_sarpras' => 'required|string',
            'kesesuaian_target' => 'required|string',

            // Berkas bukti luaran sementara
            'file_bukti_luaran' => 'nullable|file|mimes:pdf,zip,rar|max:20480',
        ], [
            'capaian_penelitian.required' => 'Pilihan capaian kegiatan utama riset wajib dipilih.',
            'publikasi_ilmiah.required' => 'Pilihan publikasi ilmiah wajib dipilih.',
            'pemakalah_ilmiah.required' => 'Pilihan sebagai pemakalah pertemuan ilmiah wajib dipilih.',
            'hki.required' => 'Pilihan hak kekayaan intelektual (HKI) wajib dipilih.',
            'teknologi_tepat_guna.required' => 'Pilihan teknologi tepat guna wajib dipilih.',
            'produk_purwarupa.required' => 'Pilihan produk/model/purwarupa/rekayasa sosial wajib dipilih.',
            'buku_ajar.required' => 'Pilihan buku ajar / monograf wajib dipilih.',
            'kegiatan_terlaksana.required' => 'Uraian kegiatan yang sudah dilaksanakan wajib diisi.',
            'kesesuaian_waktu.required' => 'Uraian kesesuaian waktu pelaksanaan wajib diisi.',
            'kesesuaian_metode.required' => 'Uraian kesesuaian metode atau rancangan wajib diisi.',
            'kesesuaian_personalia.required' => 'Uraian kesesuaian personalia tim pelaksana wajib diisi.',
            'kesesuaian_anggaran.required' => 'Uraian kesesuaian anggaran biaya wajib diisi.',
            'kesesuaian_sarpras.required' => 'Uraian kesesuaian sarana dan prasarana wajib diisi.',
            'kesesuaian_target.required' => 'Uraian kesesuaian pelaksanaan dengan target usulan wajib diisi.',
            'file_bukti_luaran.mimes' => 'Berkas bukti luaran harus berformat PDF, ZIP, atau RAR.',
            'file_bukti_luaran.max' => 'Ukuran berkas bukti luaran maksimal 20 MB.',
        ]);

        $filePath = null;
        if ($request->hasFile('file_bukti_luaran')) {
            $filePath = $request->file('file_bukti_luaran')->store('monev_bukti', 'public');
        }

        $currentStatusMonev = $proposal->monev?->status_monev ?? 'draft';

        $proposal->monev()->updateOrCreate(
            ['proposal_id' => $proposal->id],
            [
                'user_id' => Auth::id(),
                'capaian_penelitian' => $validated['capaian_penelitian'],
                'publikasi_ilmiah' => $validated['publikasi_ilmiah'],
                'pemakalah_ilmiah' => $validated['pemakalah_ilmiah'],
                'hki' => $validated['hki'],
                'teknologi_tepat_guna' => $validated['teknologi_tepat_guna'],
                'produk_purwarupa' => $validated['produk_purwarupa'],
                'buku_ajar' => $validated['buku_ajar'],
                'kegiatan_terlaksana' => $validated['kegiatan_terlaksana'],
                'kesesuaian_waktu' => $validated['kesesuaian_waktu'],
                'kesesuaian_metode' => $validated['kesesuaian_metode'],
                'kesesuaian_personalia' => $validated['kesesuaian_personalia'],
                'kesesuaian_anggaran' => $validated['kesesuaian_anggaran'],
                'kesesuaian_sarpras' => $validated['kesesuaian_sarpras'],
                'kesesuaian_target' => $validated['kesesuaian_target'],
                'file_bukti_luaran' => $filePath ?? ($proposal->monev?->file_bukti_luaran),
                'status_monev' => $currentStatusMonev,
            ]
        );

        return redirect()->route('dosen.monev.create', ['proposal' => $proposal, 'sub' => 2])
            ->with('success', 'Isian Laporan Monev berhasil disimpan. Silakan lanjutkan ke Ringkasan & Kirim Monev.');
    }

    /**
     * Simpan draf atau kirim final instrumen Monev 2 langkah.
     */
    public function store(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'], true)) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Status usulan saat ini tidak mengizinkan pengiriman Monev.');
        }

        $actionType = (string) $request->input('action_type', '');
        $konfirmasiInput = (string) $request->input('konfirmasi', '');
        $isDraft = $actionType === 'draft' || ($actionType === '' && $konfirmasiInput === 'tidak_setuju');

        $existing = $proposal->monev;

        if (! $isDraft && $existing?->status_monev !== 'revisi') {
            $monevWindow = GrantPeriod::stageWindow('monev');
            if (! $monevWindow['open']) {
                return back()->withInput()->with('error', $monevWindow['message']);
            }
        }

        $mcFields = [
            'capaian_penelitian',
            'publikasi_ilmiah',
            'pemakalah_ilmiah',
            'hki',
            'teknologi_tepat_guna',
            'produk_purwarupa',
            'buku_ajar',
        ];
        $essayFields = [
            'kegiatan_terlaksana',
            'kesesuaian_waktu',
            'kesesuaian_metode',
            'kesesuaian_personalia',
            'kesesuaian_anggaran',
            'kesesuaian_sarpras',
            'kesesuaian_target',
        ];

        $rules = [
            'judul' => 'nullable|string|max:500',
            'ringkasan' => 'nullable|string',
            'kata_kunci' => 'nullable|string|max:255',
            'bidang_fokus' => 'nullable|string|max:255',
            'topik_kegiatan' => 'nullable|string|max:255',
            'tahun_anggaran' => 'nullable|integer|digits:4',
            'lokasi_kegiatan' => 'nullable|string|max:255',
            'file_bukti_luaran' => 'nullable|file|mimes:pdf,zip,rar|max:20480',
            'pernyataan_integritas' => $isDraft ? 'nullable' : 'required|accepted',
        ];

        foreach ($mcFields as $field) {
            $hasValue = $existing && filled($existing->{$field});
            $rules[$field] = ($isDraft || $hasValue) ? 'nullable|string|max:50' : 'required|string|max:50';
        }

        foreach ($essayFields as $field) {
            $hasValue = $existing && filled($existing->{$field});
            $rules[$field] = ($isDraft || $hasValue) ? 'nullable|string' : 'required|string';
        }

        $customMessages = [
            'pernyataan_integritas.required' => 'Pernyataan kebenaran data wajib dicentang sebelum mengirim Monev.',
            'pernyataan_integritas.accepted' => 'Pernyataan kebenaran data wajib dicentang sebelum mengirim Monev.',
            'capaian_penelitian.required' => 'Pilihan capaian kegiatan utama wajib dipilih.',
            'publikasi_ilmiah.required' => 'Pilihan publikasi ilmiah wajib dipilih.',
            'pemakalah_ilmiah.required' => 'Pilihan sebagai pemakalah pertemuan ilmiah wajib dipilih.',
            'hki.required' => 'Pilihan hak kekayaan intelektual (HKI) wajib dipilih.',
            'teknologi_tepat_guna.required' => 'Pilihan teknologi tepat guna wajib dipilih.',
            'produk_purwarupa.required' => 'Pilihan produk/model/purwarupa/rekayasa sosial wajib dipilih.',
            'buku_ajar.required' => 'Pilihan buku ajar wajib dipilih.',
            'kegiatan_terlaksana.required' => 'Uraian kegiatan yang sudah dilaksanakan wajib diisi.',
            'kesesuaian_waktu.required' => 'Uraian kesesuaian waktu pelaksanaan wajib diisi.',
            'kesesuaian_metode.required' => 'Uraian kesesuaian metode atau rancangan wajib diisi.',
            'kesesuaian_personalia.required' => 'Uraian kesesuaian personalia tim pelaksana wajib diisi.',
            'kesesuaian_anggaran.required' => 'Uraian kesesuaian anggaran biaya wajib diisi.',
            'kesesuaian_sarpras.required' => 'Uraian kesesuaian sarana dan prasarana wajib diisi.',
            'kesesuaian_target.required' => 'Uraian kesesuaian pelaksanaan dengan target usulan wajib diisi.',
            'file_bukti_luaran.mimes' => 'Berkas bukti luaran harus berformat PDF, ZIP, atau RAR.',
            'file_bukti_luaran.max' => 'Ukuran berkas bukti luaran maksimal 20 MB.',
        ];

        $validated = $request->validate($rules, $customMessages);

        // Simpan perubahan opsional identitas kegiatan bila disunting pada Langkah 1
        $identityUpdates = array_filter([
            'judul' => $validated['judul'] ?? null,
            'abstrak' => $validated['ringkasan'] ?? null,
            'kata_kunci' => $validated['kata_kunci'] ?? null,
            'bidang_fokus' => $validated['bidang_fokus'] ?? null,
            'topik_kegiatan' => $validated['topik_kegiatan'] ?? null,
            'tahun_anggaran' => $validated['tahun_anggaran'] ?? null,
            'lokasi_kegiatan' => $validated['lokasi_kegiatan'] ?? null,
        ], fn ($val) => $val !== null && $val !== '');

        if (! empty($identityUpdates)) {
            $proposal->update($identityUpdates);
        }

        $filePath = null;
        if ($request->hasFile('file_bukti_luaran')) {
            $filePath = $request->file('file_bukti_luaran')->store('monev_bukti', 'public');
        }

        $isRevisionResubmit = ! $isDraft && $existing?->status_monev === 'revisi';
        $hasActiveMonevReview = $proposal->activeReviews()
            ->where('tahap_review', ProposalReview::STAGE_MONEV)
            ->exists();

        $monevAttributes = [
            'user_id' => Auth::id(),
            'file_bukti_luaran' => $filePath ?? ($existing?->file_bukti_luaran),
            'konfirmasi_hasil' => $isDraft ? 'tidak_setuju' : 'setuju',
            'status_monev' => $isDraft
                ? 'draft'
                : (($isRevisionResubmit && $hasActiveMonevReview) ? 'proses_penilaian' : 'terkirim'),
            'batas_waktu_revisi' => $isDraft ? ($existing?->batas_waktu_revisi) : null,
            'tanggal_monev' => $isDraft ? ($existing?->tanggal_monev) : now(),
        ];

        foreach (array_merge($mcFields, $essayFields) as $field) {
            $monevAttributes[$field] = $validated[$field] ?? $existing?->{$field} ?? '';
        }

        $proposal->monev()->updateOrCreate(
            ['proposal_id' => $proposal->id],
            $monevAttributes
        );

        if ($isRevisionResubmit && $hasActiveMonevReview) {
            $proposal->reopenStageReviewsForRevision(ProposalReview::STAGE_MONEV);
        }

        if (! $isDraft) {
            if ($proposal->status === 'diterima') {
                $proposal->update(['status' => 'pelaksanaan']);
            }

            app(InAppNotificationService::class)->notifyAdminsDocumentSubmitted($proposal, 'Monev');

            return redirect()->route('dosen.proposals.show', ['proposal' => $proposal, 'tab' => 'monev'])
                ->with('success', 'Laporan Monev berhasil dikirimkan ke P3M PKTJ dan masuk ke tahap penilaian.');
        }

        return redirect()->route('dosen.monev.create', $proposal)
            ->with('success', 'Draf laporan Monev berhasil disimpan.');
    }

    /**
     * Tampilkan detail hasil pengisian instrumen Monev dan masukan reviewer.
     */
    public function show(Proposal $proposal): View|RedirectResponse
    {
        $this->authorizeAccess($proposal);

        $monev = $proposal->monev;
        if (! $monev) {
            return redirect()->route('dosen.proposals.monev.create', $proposal)
                ->with('info', 'Instrumen Monev belum diisi. Silakan lengkapi formulir berikut.');
        }

        return view('dosen.monev.show', compact('proposal', 'monev'));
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
