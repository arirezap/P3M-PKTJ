<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;

class PublicJournalController extends Controller
{
    /**
     * Mengalihkan pengunjung langsung ke portal jurnal ilmiah berkala P3M PKTJ (OJS).
     * Alamat URL tujuan diambil secara dinamis dari pengaturan CMS basis data.
     */
    public function index(): RedirectResponse
    {
        $jurnalUrl = Setting::get('navbar_jurnal_url', 'https://ktj.pktj.ac.id/');

        return redirect()->away($jurnalUrl);
    }
}
