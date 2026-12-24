<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicDocumentCenterController extends Controller
{
    /**
     * Menampilkan halaman Pusat Dokumen terpadu (Renstra & Roadmap, Panduan & Pedoman, SOP Penelitian, SOP Pengabdian).
     */
    public function index(Request $request): View
    {
        $activeTab = $request->query('tab', 'semua');
        $allowedTabs = ['semua', 'renstra_roadmap', 'panduan', 'sop_penelitian', 'sop_pengabdian', 'sop'];
        if (! in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'semua';
        }

        $fokus = $request->query('fokus', '');
        $selectedKategori = $request->query('kategori', 'semua');
        $searchQuery = trim((string) $request->query('q', ''));

        $renstraPenelitian = Document::where('kategori', 'renstra_penelitian')
            ->orWhere(function ($q) {
                $q->where('kategori', 'renstra')->where('judul', 'like', '%penelitian%');
            })
            ->latest('id')
            ->first();

        $renstraPengabdian = Document::where('kategori', 'renstra_pengabdian')
            ->orWhere(function ($q) {
                $q->where('kategori', 'renstra')->where('judul', 'like', '%pengabdian%');
            })
            ->latest('id')
            ->first();

        $roadmapDokumen = Document::where('kategori', 'roadmap')
            ->orWhere('judul', 'like', '%roadmap%')
            ->latest('id')
            ->first();

        $featuredGuidelines = [
            'pedoman_penelitian' => Document::where('kategori', 'pedoman_penelitian')->latest('id')->first(),
            'pedoman_pengabdian' => Document::where('kategori', 'pedoman_pengabdian')->latest('id')->first(),
            'proses_pengabdian' => Document::where('kategori', 'proses_pengabdian')->latest('id')->first(),
            'panduan_sistem' => Document::whereIn('kategori', ['panduan_sistem', 'panduan'])->latest('id')->first(),
        ];

        $query = Document::query()->latest('id');

        if ($activeTab === 'renstra_roadmap') {
            $query->where(function ($q) {
                $q->whereIn('kategori', ['renstra', 'renstra_penelitian', 'renstra_pengabdian', 'roadmap'])
                    ->orWhere('judul', 'like', '%roadmap%');
            });
        } elseif ($activeTab === 'panduan') {
            $panduanCats = ['pedoman_penelitian', 'pedoman_pengabdian', 'proses_pengabdian', 'panduan_sistem', 'panduan', 'pedoman'];
            if ($selectedKategori !== 'semua' && ! empty($selectedKategori)) {
                if ($selectedKategori === 'panduan_sistem') {
                    $query->whereIn('kategori', ['panduan_sistem', 'panduan']);
                } else {
                    $query->where('kategori', $selectedKategori);
                }
            } else {
                $query->whereIn('kategori', $panduanCats);
            }
        } elseif ($activeTab === 'sop_penelitian') {
            $query->where('kategori', 'sop_penelitian');
        } elseif ($activeTab === 'sop_pengabdian') {
            $query->where('kategori', 'sop_pengabdian');
        } elseif ($activeTab === 'sop') {
            $query->whereIn('kategori', ['sop_penelitian', 'sop_pengabdian', 'sop']);
        }

        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('judul', 'like', "%{$searchQuery}%")
                    ->orWhere('deskripsi', 'like', "%{$searchQuery}%")
                    ->orWhere('tahun', 'like', "%{$searchQuery}%");
            });
        }

        $documents = $query->paginate(12)->withQueryString();

        $sopPenelitian = Document::where('kategori', 'sop_penelitian')
            ->when($searchQuery !== '', function ($q) use ($searchQuery) {
                $q->where(function ($sub) use ($searchQuery) {
                    $sub->where('judul', 'like', "%{$searchQuery}%")
                        ->orWhere('deskripsi', 'like', "%{$searchQuery}%")
                        ->orWhere('tahun', 'like', "%{$searchQuery}%");
                });
            })
            ->latest('id')
            ->get();

        $sopPengabdian = Document::where('kategori', 'sop_pengabdian')
            ->when($searchQuery !== '', function ($q) use ($searchQuery) {
                $q->where(function ($sub) use ($searchQuery) {
                    $sub->where('judul', 'like', "%{$searchQuery}%")
                        ->orWhere('deskripsi', 'like', "%{$searchQuery}%")
                        ->orWhere('tahun', 'like', "%{$searchQuery}%");
                });
            })
            ->latest('id')
            ->get();

        $tabCounts = [
            'semua' => Document::count(),
            'renstra_roadmap' => Document::whereIn('kategori', ['renstra', 'renstra_penelitian', 'renstra_pengabdian', 'roadmap'])->count(),
            'panduan' => Document::whereIn('kategori', ['pedoman_penelitian', 'pedoman_pengabdian', 'proses_pengabdian', 'panduan_sistem', 'panduan', 'pedoman'])->count(),
            'sop_penelitian' => Document::where('kategori', 'sop_penelitian')->count(),
            'sop_pengabdian' => Document::where('kategori', 'sop_pengabdian')->count(),
        ];

        $stats = [
            'total_dokumen' => $tabCounts['semua'],
            'total_unduhan' => Document::sum('download_count'),
            'tahun_terkini' => Document::max('tahun') ?? date('Y'),
        ];

        $initialPreviewDoc = match (true) {
            $activeTab === 'renstra_roadmap' && $fokus === 'roadmap' => $roadmapDokumen ?? $renstraPenelitian,
            $activeTab === 'renstra_roadmap' => $renstraPenelitian ?? $roadmapDokumen ?? $renstraPengabdian,
            $activeTab === 'panduan' => $featuredGuidelines[$selectedKategori] ?? $featuredGuidelines['pedoman_penelitian'] ?? $documents->first(),
            $activeTab === 'sop_penelitian' => $sopPenelitian->first() ?? $documents->first(),
            $activeTab === 'sop_pengabdian' => $sopPengabdian->first() ?? $documents->first(),
            $activeTab === 'sop' => $sopPenelitian->first() ?? $sopPengabdian->first() ?? $documents->first(),
            default => $documents->first() ?? $renstraPenelitian ?? $roadmapDokumen,
        };

        $renstraSettings = Setting::where('group', 'renstra')->pluck('value', 'key')->toArray();
        $roadmapSettings = Setting::where('group', 'roadmap')->pluck('value', 'key')->toArray();

        return view('dokumen.pusat-dokumen', compact(
            'activeTab',
            'fokus',
            'selectedKategori',
            'searchQuery',
            'documents',
            'renstraPenelitian',
            'renstraPengabdian',
            'roadmapDokumen',
            'renstraSettings',
            'roadmapSettings',
            'featuredGuidelines',
            'sopPenelitian',
            'sopPengabdian',
            'tabCounts',
            'stats',
            'initialPreviewDoc'
        ));
    }
}
