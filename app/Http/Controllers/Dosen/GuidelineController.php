<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuidelineController extends Controller
{
    /**
     * Kelompok kategori dokumen untuk ruang kerja Panduan & Templat Peneliti.
     *
     * @var array<string, string>
     */
    public const CATEGORY_TABS = [
        'semua' => 'Semua Dokumen',
        'pedoman' => 'Pedoman & Panduan',
        'sop' => 'SOP Penelitian & Pengabdian',
        'renstra' => 'Renstra & Roadmap',
    ];

    /**
     * Tampilkan daftar dokumen panduan, pedoman, SOP, dan templat P3M PKTJ.
     */
    public function index(Request $request): View
    {
        $selectedCategory = (string) $request->query('kategori', 'semua');
        if (! array_key_exists($selectedCategory, self::CATEGORY_TABS)) {
            $selectedCategory = 'semua';
        }

        $searchQuery = trim((string) $request->query('search', ''));

        $pedomanCategories = ['pedoman_penelitian', 'pedoman_pengabdian', 'proses_pengabdian', 'panduan_sistem', 'panduan'];
        $sopCategories = ['sop_penelitian', 'sop_pengabdian'];
        $renstraCategories = ['renstra', 'renstra_penelitian', 'renstra_pengabdian', 'roadmap'];

        $tabCounts = [
            'semua' => Document::count(),
            'pedoman' => Document::whereIn('kategori', $pedomanCategories)->count(),
            'sop' => Document::whereIn('kategori', $sopCategories)->count(),
            'renstra' => Document::whereIn('kategori', $renstraCategories)->count(),
        ];

        $query = Document::query()->latest('id');

        if ($selectedCategory === 'pedoman') {
            $query->whereIn('kategori', $pedomanCategories);
        } elseif ($selectedCategory === 'sop') {
            $query->whereIn('kategori', $sopCategories);
        } elseif ($selectedCategory === 'renstra') {
            $query->whereIn('kategori', $renstraCategories);
        }

        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('judul', 'like', "%{$searchQuery}%")
                    ->orWhere('deskripsi', 'like', "%{$searchQuery}%")
                    ->orWhere('tahun', 'like', "%{$searchQuery}%");
            });
        }

        $documents = $query->paginate(12)->withQueryString();

        return view('dosen.guidelines.index', [
            'documents' => $documents,
            'selectedCategory' => $selectedCategory,
            'searchQuery' => $searchQuery,
            'categoryTabs' => self::CATEGORY_TABS,
            'tabCounts' => $tabCounts,
        ]);
    }

    /**
     * Unduh berkas panduan / templat dan catat jumlah unduhan.
     */
    public function download(Document $document): StreamedResponse|RedirectResponse
    {
        if (! $document->file_path || ! Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Berkas dokumen belum tersedia untuk diunduh.');
        }

        $document->increment('download_count');

        $extension = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $cleanName = str($document->judul)->slug().'.'.($extension ?: 'pdf');

        return Storage::disk('public')->download($document->file_path, $cleanName);
    }
}
