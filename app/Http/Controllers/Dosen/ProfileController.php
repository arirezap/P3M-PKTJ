<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman Profil Akademik & Rekening Bank Dosen.
     */
    public function edit(): View
    {
        $user = Auth::user()->load('prodi');

        return view('dosen.profile.edit', compact('user'));
    }

    /**
     * Perbarui data rekening bank dan profil akademik dosen.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'no_telp' => ['nullable', 'string', 'max:30'],
            'keahlian' => ['nullable', 'string', 'max:255'],
            'sinta_id' => ['nullable', 'string', 'max:60'],
            'scopus_id' => ['nullable', 'string', 'max:60'],
            'google_scholar' => ['nullable', 'string', 'max:255'],
            'bank_nama' => ['nullable', 'string', 'max:100'],
            'bank_rekening' => ['nullable', 'string', 'max:50'],
            'bank_pemilik' => ['nullable', 'string', 'max:150'],
        ], [
            'bank_nama.max' => 'Nama bank maksimal 100 karakter.',
            'bank_rekening.max' => 'Nomor rekening maksimal 50 karakter.',
            'bank_pemilik.max' => 'Nama pemilik rekening maksimal 150 karakter.',
        ]);

        if (filled($validated['bank_rekening'] ?? null) && empty(trim((string) ($validated['bank_pemilik'] ?? '')))) {
            $validated['bank_pemilik'] = $user->name;
        }

        $user->update($validated);

        return redirect()->route('dosen.profile.edit')
            ->with('success', 'Profil akademik dan data rekening bank berhasil diperbarui.');
    }
}
