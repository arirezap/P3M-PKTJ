<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityServiceOutput;
use App\Models\Output;
use App\Models\Prodi;
use App\Models\Proposal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('admin.reports.index', $data);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $filename = 'laporan-statistik-p3m-'.date('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar karakter terbaca rapi di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['REKAPITULASI USULAN & ANGGARAN P3M PKTJ']);
            fputcsv($handle, ['Kode Usulan', 'Bidang', 'Judul', 'Ketua', 'Program Studi', 'Tahun Anggaran', 'Skema', 'Sumber Dana', 'Total Anggaran (Rp)', 'Realisasi Laporan Akhir (Rp)', 'Status']);

            foreach ($data['proposals'] as $prop) {
                $prodiName = $prop->prodi ? trim(($prop->prodi->jenjang ? $prop->prodi->jenjang.' ' : '').$prop->prodi->kode_prodi) : '-';
                $realisasi = (float) ($prop->finalReport?->total_realisasi_anggaran ?? 0);

                fputcsv($handle, [
                    $prop->kode_usulan,
                    $prop->jenis === 'pengabdian' ? 'Pengabdian' : 'Penelitian',
                    $prop->judul,
                    $prop->ketua?->name ?? '-',
                    $prodiName,
                    $prop->tahun_anggaran,
                    $prop->skema,
                    $prop->sumber_dana ?? '-',
                    number_format((float) $prop->total_anggaran, 0, '.', ''),
                    number_format($realisasi, 0, '.', ''),
                    strtoupper((string) $prop->status),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildReportData(Request $request): array
    {
        $selectedJenis = $request->query('jenis', 'semua');
        if (! in_array($selectedJenis, ['semua', 'penelitian', 'pengabdian'], true)) {
            $selectedJenis = 'semua';
        }

        $selectedProdi = $request->query('prodi', 'semua');
        $selectedYear = $request->query('tahun', 'semua');

        $query = Proposal::query()
            ->with(['prodi', 'ketua', 'finalReport'])
            ->where('status', '!=', 'draft');

        if ($selectedJenis !== 'semua') {
            $query->where('jenis', $selectedJenis);
        }

        if ($selectedProdi !== 'semua' && $selectedProdi !== '') {
            $query->whereHas('prodi', function (Builder $q) use ($selectedProdi) {
                $q->where('kode_prodi', strtoupper((string) $selectedProdi));
            });
        }

        if ($selectedYear !== 'semua' && $selectedYear !== '') {
            $query->where('tahun_anggaran', (int) $selectedYear);
        }

        $proposals = $query->latest('id')->get();
        $fundedStatuses = ['diterima', 'pelaksanaan', 'laporan_akhir', 'archive'];
        $fundedProposals = $proposals->filter(fn (Proposal $p) => in_array($p->status, $fundedStatuses, true));

        $prodis = Prodi::where('status_aktif', true)->orderBy('id')->get();

        $prodiBreakdown = $prodis->map(function (Prodi $prodi) use ($proposals, $fundedStatuses): array {
            $items = $proposals->where('prodi_id', $prodi->id);
            $funded = $items->filter(fn (Proposal $p) => in_array($p->status, $fundedStatuses, true));

            return [
                'label' => trim(($prodi->jenjang ? $prodi->jenjang.' ' : '').$prodi->kode_prodi.' - '.$prodi->nama_prodi),
                'kode' => trim(($prodi->jenjang ? $prodi->jenjang.' ' : '').$prodi->kode_prodi),
                'total' => $items->count(),
                'penelitian' => $items->where('jenis', 'penelitian')->count(),
                'pengabdian' => $items->where('jenis', 'pengabdian')->count(),
                'didanai' => $funded->count(),
                'arsip' => $items->where('status', 'archive')->count(),
                'anggaran' => $funded->sum(fn (Proposal $p) => $p->resolvedPublicFundingAmount()),
            ];
        });

        $fundingBreakdown = $fundedProposals
            ->groupBy(fn (Proposal $p) => $p->sumber_dana ?: 'Lainnya')
            ->map(fn ($group, $source) => [
                'sumber_dana' => $source,
                'jumlah' => $group->count(),
                'anggaran' => $group->sum(fn (Proposal $p) => $p->resolvedPublicFundingAmount()),
            ])
            ->values();

        $schemeBreakdown = $proposals
            ->groupBy(fn (Proposal $p) => $p->skema ?: 'Lainnya')
            ->map(fn ($group, $scheme) => [
                'skema' => $scheme,
                'total' => $group->count(),
                'didanai' => $group->filter(fn (Proposal $p) => in_array($p->status, $fundedStatuses, true))->count(),
                'anggaran' => $group->filter(fn (Proposal $p) => in_array($p->status, $fundedStatuses, true))
                    ->sum(fn (Proposal $p) => $p->resolvedPublicFundingAmount()),
            ])
            ->values();

        $researchOutputQuery = Output::query();
        $pkmOutputQuery = CommunityServiceOutput::query();
        if ($selectedYear !== 'semua' && $selectedYear !== '') {
            $researchOutputQuery->where('tahun', (int) $selectedYear);
            $pkmOutputQuery->where('tahun', (int) $selectedYear);
        }
        if ($selectedProdi !== 'semua' && $selectedProdi !== '') {
            $prodiCode = strtoupper((string) $selectedProdi);
            $researchOutputQuery->whereHas('prodi', fn (Builder $q) => $q->where('kode_prodi', $prodiCode));
            $pkmOutputQuery->whereHas('prodi', fn (Builder $q) => $q->where('kode_prodi', $prodiCode));
        }

        $outputSummary = [
            'penelitian' => $selectedJenis === 'pengabdian' ? 0 : $researchOutputQuery->count(),
            'pengabdian' => $selectedJenis === 'penelitian' ? 0 : $pkmOutputQuery->count(),
        ];
        $outputSummary['total'] = $outputSummary['penelitian'] + $outputSummary['pengabdian'];

        $kpi = [
            'total_usulan' => $proposals->count(),
            'didanai' => $fundedProposals->count(),
            'arsip' => $proposals->where('status', 'archive')->count(),
            'total_dana' => $fundedProposals->sum(fn (Proposal $p) => $p->resolvedPublicFundingAmount()),
            'total_luaran' => $outputSummary['total'],
        ];

        $availableYears = Proposal::query()
            ->select('tahun_anggaran')
            ->distinct()
            ->orderByDesc('tahun_anggaran')
            ->pluck('tahun_anggaran');

        return compact(
            'proposals',
            'prodis',
            'prodiBreakdown',
            'fundingBreakdown',
            'schemeBreakdown',
            'outputSummary',
            'kpi',
            'availableYears',
            'selectedJenis',
            'selectedProdi',
            'selectedYear'
        );
    }
}
