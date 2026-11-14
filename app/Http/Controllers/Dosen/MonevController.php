<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MonevController extends Controller
{
    /**
     * Tampilkan daftar usulan kegiatan ilmiah yang siap atau sedang dalam tahap Monev.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Proposal::where('user_id', $user->id)
            ->whereIn('status', ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'])
            ->with(['prodi', 'monev'])
            ->latest();

        $proposals = (clone $query)->paginate(10)->withQueryString();

        $allApproved = Proposal::where('user_id', $user->id)
            ->whereIn('status', ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'])
            ->with('monev')
            ->get();

        $countSiapMonev = $allApproved->count();
        $countPerluMonev = $allApproved->filter(fn ($p) => ! $p->monev || $p->monev->status_monev === 'draft')->count();
        $countMonevTerkirim = $allApproved->filter(fn ($p) => $p->monev && in_array($p->monev->status_monev, ['terkirim', 'dinilai', 'selesai']))->count();

        return view('dosen.monev.index', compact(
            'proposals',
            'user',
            'countSiapMonev',
            'countPerluMonev',
            'countMonevTerkirim'
        ));
    }

    /**
     * Tampilkan formulir tahapan pengisian Monev (Sub Menu 1 s.d 3).
     */
    public function create(Proposal $proposal, Request $request): View|RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'])) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Instrumen Monev hanya dapat diisi setelah usulan disetujui / dalam tahap pelaksanaan.');
        }

        if ($proposal->monev && $proposal->monev->status_monev === 'terkirim' && ! $request->has('edit')) {
            return redirect()->route('dosen.proposals.monev.show', $proposal);
        }

        $proposal->load(['prodi', 'monev']);
        $currentSub = (int) $request->query('sub', 1);
        if ($currentSub < 1 || $currentSub > 3) {
            $currentSub = 1;
        }

        return view('dosen.monev.create', compact('proposal', 'currentSub'));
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

        return redirect()->route('dosen.monev.create', ['proposal' => $proposal, 'sub' => 3])
            ->with('success', 'Isian Sub Menu 2: Laporan Monev berhasil disimpan. Silakan lanjutkan ke Sub Menu 3: Konfirmasi.');
    }

    /**
     * Simpan instrumen Monev (Sub Menu 2: 7 PG + 7 Essai) ke dalam database.
     */
    public function store(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->authorizeAccess($proposal);

        if (! in_array($proposal->status, ['diterima', 'pelaksanaan'])) {
            return redirect()->route('dosen.proposals.show', $proposal)
                ->with('error', 'Status usulan saat ini tidak mengizinkan pengiriman Monev.');
        }

        $hasExistingMonev = (bool) $proposal->monev;

        $validated = $request->validate([
            // 3. Konfirmasi (Setuju / Tidak Setuju)
            'konfirmasi' => 'nullable|in:setuju,tidak_setuju',
            'pernyataan_integritas' => 'nullable',

            // 7 Pertanyaan Pilihan Ganda Capaian
            'capaian_penelitian' => ($hasExistingMonev && $proposal->monev->capaian_penelitian ? 'nullable' : 'required_if:konfirmasi,setuju').'|string|max:50',
            'publikasi_ilmiah' => ($hasExistingMonev && $proposal->monev->publikasi_ilmiah ? 'nullable' : 'required_if:konfirmasi,setuju').'|string|max:50',
            'pemakalah_ilmiah' => ($hasExistingMonev && $proposal->monev->pemakalah_ilmiah ? 'nullable' : 'required_if:konfirmasi,setuju').'|string|max:50',
            'hki' => ($hasExistingMonev && $proposal->monev->hki ? 'nullable' : 'required_if:konfirmasi,setuju').'|string|max:50',
            'teknologi_tepat_guna' => ($hasExistingMonev && $proposal->monev->teknologi_tepat_guna ? 'nullable' : 'required_if:konfirmasi,setuju').'|string|max:50',
            'produk_purwarupa' => ($hasExistingMonev && $proposal->monev->produk_purwarupa ? 'nullable' : 'required_if:konfirmasi,setuju').'|string|max:50',
            'buku_ajar' => ($hasExistingMonev && $proposal->monev->buku_ajar ? 'nullable' : 'required_if:konfirmasi,setuju').'|string|max:50',

            // 7 Pertanyaan Essai Kesesuaian
            'kegiatan_terlaksana' => ($hasExistingMonev && $proposal->monev->kegiatan_terlaksana ? 'nullable' : 'required_if:konfirmasi,setuju').'|string',
            'kesesuaian_waktu' => ($hasExistingMonev && $proposal->monev->kesesuaian_waktu ? 'nullable' : 'required_if:konfirmasi,setuju').'|string',
            'kesesuaian_metode' => ($hasExistingMonev && $proposal->monev->kesesuaian_metode ? 'nullable' : 'required_if:konfirmasi,setuju').'|string',
            'kesesuaian_personalia' => ($hasExistingMonev && $proposal->monev->kesesuaian_personalia ? 'nullable' : 'required_if:konfirmasi,setuju').'|string',
            'kesesuaian_anggaran' => ($hasExistingMonev && $proposal->monev->kesesuaian_anggaran ? 'nullable' : 'required_if:konfirmasi,setuju').'|string',
            'kesesuaian_sarpras' => ($hasExistingMonev && $proposal->monev->kesesuaian_sarpras ? 'nullable' : 'required_if:konfirmasi,setuju').'|string',
            'kesesuaian_target' => ($hasExistingMonev && $proposal->monev->kesesuaian_target ? 'nullable' : 'required_if:konfirmasi,setuju').'|string',

            // Berkas bukti luaran sementara
            'file_bukti_luaran' => 'nullable|file|mimes:pdf,zip,rar|max:20480',
        ], [
            'konfirmasi.in' => 'Pilihan persetujuan ketentuan Monev tidak sah.',
            'capaian_penelitian.required_if' => 'Pilihan capaian kegiatan utama riset wajib dipilih.',
            'publikasi_ilmiah.required_if' => 'Pilihan publikasi ilmiah wajib dipilih.',
            'pemakalah_ilmiah.required_if' => 'Pilihan sebagai pemakalah pertemuan ilmiah wajib dipilih.',
            'hki.required_if' => 'Pilihan hak kekayaan intelektual (HKI) wajib dipilih.',
            'teknologi_tepat_guna.required_if' => 'Pilihan teknologi tepat guna wajib dipilih.',
            'produk_purwarupa.required_if' => 'Pilihan produk/model/purwarupa/rekayasa sosial wajib dipilih.',
            'buku_ajar.required_if' => 'Pilihan buku ajar / monograf wajib dipilih.',
            'kegiatan_terlaksana.required_if' => 'Uraian kegiatan yang sudah dilaksanakan wajib diisi.',
            'kesesuaian_waktu.required_if' => 'Uraian kesesuaian waktu pelaksanaan wajib diisi.',
            'kesesuaian_metode.required_if' => 'Uraian kesesuaian metode atau rancangan wajib diisi.',
            'kesesuaian_personalia.required_if' => 'Uraian kesesuaian personalia tim pelaksana wajib diisi.',
            'kesesuaian_anggaran.required_if' => 'Uraian kesesuaian anggaran biaya wajib diisi.',
            'kesesuaian_sarpras.required_if' => 'Uraian kesesuaian sarana dan prasarana wajib diisi.',
            'kesesuaian_target.required_if' => 'Uraian kesesuaian pelaksanaan dengan target usulan wajib diisi.',
            'file_bukti_luaran.mimes' => 'Berkas bukti luaran harus berformat PDF, ZIP, atau RAR.',
            'file_bukti_luaran.max' => 'Ukuran berkas bukti luaran maksimal 20 MB.',
        ]);

        $konfirmasi = $validated['konfirmasi'] ?? 'setuju';
        $isSetuju = ($konfirmasi === 'setuju');

        if ($isSetuju && empty($request->input('pernyataan_integritas'))) {
            return back()->withInput()->withErrors([
                'pernyataan_integritas' => 'Pernyataan kebenaran data wajib dicentang untuk menyelesaikan pelaporan Monev.',
            ]);
        }

        $filePath = null;
        if ($request->hasFile('file_bukti_luaran')) {
            $filePath = $request->file('file_bukti_luaran')->store('monev_bukti', 'public');
        }

        $statusMonev = $isSetuju ? 'terkirim' : 'draft';
        $tanggalMonev = $isSetuju ? now() : ($proposal->monev?->tanggal_monev);

        $proposal->monev()->updateOrCreate(
            ['proposal_id' => $proposal->id],
            [
                'user_id' => Auth::id(),
                'capaian_penelitian' => $validated['capaian_penelitian'] ?? $proposal->monev?->capaian_penelitian,
                'publikasi_ilmiah' => $validated['publikasi_ilmiah'] ?? $proposal->monev?->publikasi_ilmiah,
                'pemakalah_ilmiah' => $validated['pemakalah_ilmiah'] ?? $proposal->monev?->pemakalah_ilmiah,
                'hki' => $validated['hki'] ?? $proposal->monev?->hki,
                'teknologi_tepat_guna' => $validated['teknologi_tepat_guna'] ?? $proposal->monev?->teknologi_tepat_guna,
                'produk_purwarupa' => $validated['produk_purwarupa'] ?? $proposal->monev?->produk_purwarupa,
                'buku_ajar' => $validated['buku_ajar'] ?? $proposal->monev?->buku_ajar,
                'kegiatan_terlaksana' => $validated['kegiatan_terlaksana'] ?? $proposal->monev?->kegiatan_terlaksana,
                'kesesuaian_waktu' => $validated['kesesuaian_waktu'] ?? $proposal->monev?->kesesuaian_waktu,
                'kesesuaian_metode' => $validated['kesesuaian_metode'] ?? $proposal->monev?->kesesuaian_metode,
                'kesesuaian_personalia' => $validated['kesesuaian_personalia'] ?? $proposal->monev?->kesesuaian_personalia,
                'kesesuaian_anggaran' => $validated['kesesuaian_anggaran'] ?? $proposal->monev?->kesesuaian_anggaran,
                'kesesuaian_sarpras' => $validated['kesesuaian_sarpras'] ?? $proposal->monev?->kesesuaian_sarpras,
                'kesesuaian_target' => $validated['kesesuaian_target'] ?? $proposal->monev?->kesesuaian_target,
                'file_bukti_luaran' => $filePath ?? ($proposal->monev?->file_bukti_luaran),
                'konfirmasi_hasil' => $konfirmasi,
                'status_monev' => $statusMonev,
                'tanggal_monev' => $tanggalMonev,
            ]
        );

        if ($isSetuju) {
            if ($proposal->status === 'diterima') {
                $proposal->update(['status' => 'pelaksanaan']);
            }

            return redirect()->route('dosen.proposals.monev.show', $proposal)
                ->with('success', 'Instrumen pemantauan dan evaluasi (Monev) berhasil dikonfirmasi dan diselesaikan.');
        }

        return redirect()->route('dosen.monev.create', ['proposal' => $proposal, 'sub' => 3])
            ->with('warning', 'Isian instrumen Monev disimpan sebagai draf sementara karena Anda memilih Tidak Setuju terhadap ketentuan monev.');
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
