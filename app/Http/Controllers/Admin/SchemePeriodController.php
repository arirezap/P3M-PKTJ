<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrantPeriod;
use App\Models\GrantScheme;
use App\Models\Proposal;
use App\Services\InAppNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchemePeriodController extends Controller
{
    public function index(Request $request): View
    {
        GrantScheme::seedDefaultsIfEmpty();

        $activeTab = $request->query('tab', 'skema');
        if (! in_array($activeTab, ['skema', 'periode'], true)) {
            $activeTab = 'skema';
        }

        $schemes = GrantScheme::query()
            ->orderBy('jenis')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $schemeUsageCounts = Proposal::query()
            ->selectRaw('skema, count(*) as aggregate')
            ->groupBy('skema')
            ->pluck('aggregate', 'skema');

        $periods = GrantPeriod::query()
            ->orderByDesc('status_aktif')
            ->orderByDesc('tahun_anggaran')
            ->orderByDesc('id')
            ->get();

        $fundingSources = Proposal::FUNDING_SOURCES;
        $outputTypes = ['Jurnal Nasional', 'Jurnal Internasional', 'HKI', 'Produk/Jasa'];

        return view('admin.settings.schemes-periods', compact(
            'activeTab',
            'schemes',
            'schemeUsageCounts',
            'periods',
            'fundingSources',
            'outputTypes'
        ));
    }

    public function storeScheme(Request $request): RedirectResponse
    {
        $validated = $this->validateScheme($request);

        GrantScheme::create([
            'nama_skema' => $validated['nama_skema'],
            'jenis' => $validated['jenis'],
            'default_sumber_dana' => $validated['default_sumber_dana'],
            'plafon_anggaran' => $validated['plafon_anggaran'],
            'mitra_wajib' => $request->boolean('mitra_wajib'),
            'luaran_wajib' => $this->normalizeRequiredOutputs($request),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status_aktif' => $request->boolean('status_aktif', true),
            'urutan' => ((int) GrantScheme::max('urutan')) + 1,
        ]);

        return redirect()->route('admin.settings.schemes-periods.index', ['tab' => 'skema'])
            ->with('success', "Skema hibah \"{$validated['nama_skema']}\" berhasil ditambahkan.");
    }

    public function updateScheme(Request $request, GrantScheme $grantScheme): RedirectResponse
    {
        $validated = $this->validateScheme($request, $grantScheme->id);
        $oldName = $grantScheme->nama_skema;

        $grantScheme->update([
            'nama_skema' => $validated['nama_skema'],
            'jenis' => $validated['jenis'],
            'default_sumber_dana' => $validated['default_sumber_dana'],
            'plafon_anggaran' => $validated['plafon_anggaran'],
            'mitra_wajib' => $request->boolean('mitra_wajib'),
            'luaran_wajib' => $this->normalizeRequiredOutputs($request),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status_aktif' => $request->boolean('status_aktif'),
        ]);

        if ($oldName !== $validated['nama_skema']) {
            Proposal::where('skema', $oldName)->update(['skema' => $validated['nama_skema']]);
        }

        return redirect()->route('admin.settings.schemes-periods.index', ['tab' => 'skema'])
            ->with('success', "Skema hibah \"{$grantScheme->nama_skema}\" berhasil diperbarui.");
    }

    public function toggleScheme(GrantScheme $grantScheme): RedirectResponse
    {
        $grantScheme->update(['status_aktif' => ! $grantScheme->status_aktif]);
        $statusText = $grantScheme->status_aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.settings.schemes-periods.index', ['tab' => 'skema'])
            ->with('success', "Skema hibah \"{$grantScheme->nama_skema}\" berhasil {$statusText}.");
    }

    public function destroyScheme(GrantScheme $grantScheme): RedirectResponse
    {
        if (Proposal::where('skema', $grantScheme->nama_skema)->exists()) {
            return redirect()->route('admin.settings.schemes-periods.index', ['tab' => 'skema'])
                ->with('error', "Skema \"{$grantScheme->nama_skema}\" sudah dipakai pada data usulan sehingga tidak dapat dihapus. Nonaktifkan saja bila tidak ingin ditawarkan lagi.");
        }

        $name = $grantScheme->nama_skema;
        $grantScheme->delete();

        return redirect()->route('admin.settings.schemes-periods.index', ['tab' => 'skema'])
            ->with('success', "Skema hibah \"{$name}\" berhasil dihapus.");
    }

    public function storePeriod(Request $request): RedirectResponse
    {
        $validated = $this->validatePeriod($request);
        $isActive = $request->boolean('status_aktif', true);

        if ($isActive) {
            GrantPeriod::query()->update(['status_aktif' => false]);
        }

        $period = GrantPeriod::create(array_merge($validated, [
            'status_aktif' => $isActive,
        ]));

        if ($isActive) {
            app(InAppNotificationService::class)->notifyActiveResearchersPeriodOpened($period);
        }

        return redirect()->route('admin.settings.schemes-periods.index', ['tab' => 'periode'])
            ->with('success', "Periode hibah \"{$period->nama_periode}\" berhasil disimpan.");
    }

    public function updatePeriod(Request $request, GrantPeriod $grantPeriod): RedirectResponse
    {
        $validated = $this->validatePeriod($request);
        $isActive = $request->boolean('status_aktif');

        if ($isActive) {
            GrantPeriod::where('id', '!=', $grantPeriod->id)->update(['status_aktif' => false]);
        }

        $grantPeriod->update(array_merge($validated, [
            'status_aktif' => $isActive,
        ]));

        if ($isActive) {
            app(InAppNotificationService::class)->notifyActiveResearchersPeriodOpened($grantPeriod);
        }

        return redirect()->route('admin.settings.schemes-periods.index', ['tab' => 'periode'])
            ->with('success', "Periode hibah \"{$grantPeriod->nama_periode}\" berhasil diperbarui.");
    }

    public function togglePeriod(GrantPeriod $grantPeriod): RedirectResponse
    {
        $nextActive = ! $grantPeriod->status_aktif;

        if ($nextActive) {
            GrantPeriod::where('id', '!=', $grantPeriod->id)->update(['status_aktif' => false]);
        }

        $grantPeriod->update(['status_aktif' => $nextActive]);
        if ($nextActive) {
            app(InAppNotificationService::class)->notifyActiveResearchersPeriodOpened($grantPeriod);
        }
        $statusText = $nextActive ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.settings.schemes-periods.index', ['tab' => 'periode'])
            ->with('success', "Periode hibah \"{$grantPeriod->nama_periode}\" berhasil {$statusText}.");
    }

    public function destroyPeriod(GrantPeriod $grantPeriod): RedirectResponse
    {
        $name = $grantPeriod->nama_periode;
        $grantPeriod->delete();

        return redirect()->route('admin.settings.schemes-periods.index', ['tab' => 'periode'])
            ->with('success', "Periode hibah \"{$name}\" berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateScheme(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'nama_skema' => [
                'required',
                'string',
                'max:255',
                Rule::unique('grant_schemes', 'nama_skema')->ignore($ignoreId),
            ],
            'jenis' => ['required', 'in:penelitian,pengabdian'],
            'default_sumber_dana' => ['required', 'string', 'max:120'],
            'plafon_anggaran' => ['nullable', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'luaran_jenis' => ['nullable', 'array'],
            'luaran_jenis.*' => ['nullable', 'string', 'max:100'],
            'luaran_keterangan' => ['nullable', 'array'],
            'luaran_keterangan.*' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_skema.required' => 'Nama skema hibah wajib diisi.',
            'nama_skema.unique' => 'Nama skema hibah sudah terdaftar.',
            'jenis.required' => 'Bidang kegiatan wajib dipilih.',
            'default_sumber_dana.required' => 'Sumber dana bawaan wajib diisi.',
            'plafon_anggaran.numeric' => 'Plafon anggaran harus berupa angka.',
            'plafon_anggaran.min' => 'Plafon anggaran minimal bernilai 0.',
        ]);

        if (array_key_exists('plafon_anggaran', $validated) && ($validated['plafon_anggaran'] === '' || (float) $validated['plafon_anggaran'] <= 0)) {
            $validated['plafon_anggaran'] = null;
        }

        return $validated;
    }

    /**
     * @return list<array{jenis: string, keterangan: string, kategori_status: string}>
     */
    protected function normalizeRequiredOutputs(Request $request): array
    {
        $types = $request->input('luaran_jenis', []);
        $notes = $request->input('luaran_keterangan', []);
        $items = [];

        foreach ($types as $idx => $type) {
            $cleanType = trim((string) $type);
            if ($cleanType === '') {
                continue;
            }
            $cleanNote = trim((string) ($notes[$idx] ?? ''));
            $items[] = [
                'jenis' => $cleanType,
                'keterangan' => $cleanNote !== '' ? $cleanNote : "Luaran wajib {$cleanType} sesuai ketentuan skema.",
                'kategori_status' => 'wajib',
            ];
        }

        return $items;
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePeriod(Request $request): array
    {
        return $request->validate([
            'nama_periode' => ['required', 'string', 'max:255'],
            'tahun_anggaran' => ['required', 'integer', 'min:2020', 'max:2099'],
            'proposal_buka' => ['nullable', 'date'],
            'proposal_tutup' => ['nullable', 'date', 'after_or_equal:proposal_buka'],
            'monev_buka' => ['nullable', 'date'],
            'monev_tutup' => ['nullable', 'date', 'after_or_equal:monev_buka'],
            'laporan_buka' => ['nullable', 'date'],
            'laporan_tutup' => ['nullable', 'date', 'after_or_equal:laporan_buka'],
            'pengumuman' => ['nullable', 'string', 'max:1500'],
        ], [
            'nama_periode.required' => 'Nama periode hibah wajib diisi.',
            'tahun_anggaran.required' => 'Tahun anggaran wajib diisi.',
            'proposal_tutup.after_or_equal' => 'Tanggal tutup Proposal tidak boleh lebih awal dari tanggal buka.',
            'monev_tutup.after_or_equal' => 'Tanggal tutup Monev tidak boleh lebih awal dari tanggal buka.',
            'laporan_tutup.after_or_equal' => 'Tanggal tutup Laporan Akhir tidak boleh lebih awal dari tanggal buka.',
        ]);
    }
}
