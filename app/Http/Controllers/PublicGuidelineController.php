<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicGuidelineController extends Controller
{
    /**
     * Mengalihkan rute lama Panduan & Pedoman ke Pusat Dokumen tab Panduan & Pedoman.
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('pusat-dokumen.index', array_merge(
            ['tab' => 'panduan'],
            array_filter($request->only(['kategori', 'q']), fn ($v) => $v !== null && $v !== '')
        ));
    }

    /**
     * Mengalihkan rute lama SOP ke Pusat Dokumen tab SOP.
     */
    public function sop(Request $request): RedirectResponse
    {
        return redirect()->route('pusat-dokumen.index', array_merge(
            ['tab' => 'sop'],
            array_filter($request->only(['q']), fn ($v) => $v !== null && $v !== '')
        ));
    }

    /**
     * Mengunduh berkas pedoman dan mencatat akumulasi jumlah unduhan.
     */
    public function download(Document $document): StreamedResponse|RedirectResponse
    {
        $document->increment('download_count');

        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            $extension = pathinfo($document->file_path, PATHINFO_EXTENSION);
            $cleanName = str($document->judul)->slug().'.'.($extension ?: 'pdf');

            return Storage::disk('public')->download($document->file_path, $cleanName);
        }

        return redirect(asset('storage/'.$document->file_path));
    }
}
