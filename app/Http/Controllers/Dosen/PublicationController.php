<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\CommunityServiceOutput;
use App\Models\Output;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PublicationController extends Controller
{
    /**
     * Tampilkan daftar gabungan luaran Penelitian dan Pengabdian milik dosen masuk.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $proposalIds = Proposal::where('user_id', $user->id)->pluck('id');

        $selectedBidang = $request->query('bidang', 'semua');
        if (! in_array($selectedBidang, ['semua', 'penelitian', 'pengabdian'], true)) {
            $selectedBidang = 'semua';
        }

        $selectedKategori = $request->query('kategori', 'semua');
        if (! in_array($selectedKategori, ['semua', 'publikasi', 'hki', 'produk'], true)) {
            $selectedKategori = 'semua';
        }

        $selectedYear = $request->query('tahun', 'semua');
        $searchQuery = trim((string) $request->query('search', ''));

        $researchOutputs = Output::with(['prodi', 'proposal'])
            ->where(function ($q) use ($user, $proposalIds) {
                $q->where('user_id', $user->id);
                if ($proposalIds->isNotEmpty()) {
                    $q->orWhereIn('proposal_id', $proposalIds);
                }
            })
            ->get()
            ->map(function (Output $item): array {
                $normKat = match ($item->kategori) {
                    'publikasi_ilmiah', 'publikasi' => 'publikasi',
                    'hki_paten', 'hki' => 'hki',
                    'produk_jasa', 'produk' => 'produk',
                    default => $item->kategori,
                };

                return [
                    'bidang' => 'penelitian',
                    'bidang_label' => 'Penelitian',
                    'kategori' => $normKat,
                    'kategori_label' => match ($normKat) {
                        'publikasi' => 'Publikasi Ilmiah',
                        'hki' => 'HKI / Paten',
                        'produk' => 'Produk / Jasa',
                        default => ucfirst((string) $normKat),
                    },
                    'judul' => $item->judul,
                    'subjudul' => $item->nama_jurnal_penerbit ?: ($item->jenis_ciptaan ?: ($item->author_inventor ?: '-')),
                    'penulis' => $item->author_inventor ?: '-',
                    'tahun' => (int) $item->tahun,
                    'tautan' => $item->link_dokumen,
                    'kode_usulan' => $item->proposal?->kode_usulan,
                    'proposal_id' => $item->proposal_id,
                ];
            });

        $pkmOutputs = CommunityServiceOutput::with(['prodi', 'proposal'])
            ->where(function ($q) use ($user, $proposalIds) {
                $q->where('user_id', $user->id);
                if ($proposalIds->isNotEmpty()) {
                    $q->orWhereIn('proposal_id', $proposalIds);
                }
            })
            ->get()
            ->map(function (CommunityServiceOutput $item): array {
                $normKat = match ($item->kategori) {
                    'publikasi' => 'publikasi',
                    'hki' => 'hki',
                    default => 'produk',
                };

                return [
                    'bidang' => 'pengabdian',
                    'bidang_label' => 'Pengabdian',
                    'kategori' => $normKat,
                    'kategori_label' => match ($normKat) {
                        'publikasi' => 'Publikasi PkM',
                        'hki' => 'HKI / Paten',
                        'produk' => 'Produk / TTG / Modul',
                        default => ucfirst((string) $normKat),
                    },
                    'judul' => $item->judul,
                    'subjudul' => $item->mitra_sasaran ?: ($item->deskripsi_manfaat ?: '-'),
                    'penulis' => $item->pelaksana ?: '-',
                    'tahun' => (int) $item->tahun,
                    'tautan' => $item->link_dokumen,
                    'kode_usulan' => $item->proposal?->kode_usulan,
                    'proposal_id' => $item->proposal_id,
                ];
            });

        $allItems = $researchOutputs->concat($pkmOutputs)
            ->sortByDesc('tahun')
            ->values();

        $summary = [
            'total' => $allItems->count(),
            'publikasi' => $allItems->where('kategori', 'publikasi')->count(),
            'hki' => $allItems->where('kategori', 'hki')->count(),
            'produk' => $allItems->where('kategori', 'produk')->count(),
        ];

        $availableYears = $allItems->pluck('tahun')->filter()->unique()->sortDesc()->values();

        $filteredItems = $allItems->filter(function (array $item) use ($selectedBidang, $selectedKategori, $selectedYear, $searchQuery): bool {
            if ($selectedBidang !== 'semua' && $item['bidang'] !== $selectedBidang) {
                return false;
            }
            if ($selectedKategori !== 'semua' && $item['kategori'] !== $selectedKategori) {
                return false;
            }
            if ($selectedYear !== 'semua' && $selectedYear !== '' && (string) $item['tahun'] !== (string) $selectedYear) {
                return false;
            }
            if ($searchQuery !== '') {
                $needle = mb_strtolower($searchQuery);
                $haystack = mb_strtolower($item['judul'].' '.$item['subjudul'].' '.$item['penulis']);
                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        return view('dosen.publications.index', compact(
            'user',
            'filteredItems',
            'summary',
            'availableYears',
            'selectedBidang',
            'selectedKategori',
            'selectedYear',
            'searchQuery'
        ));
    }
}
