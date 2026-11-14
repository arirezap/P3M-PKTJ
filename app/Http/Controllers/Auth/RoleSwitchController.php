<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleSwitchController extends Controller
{
    /**
     * Mengalihkan peran aktif pengguna ke peran yang dipilih.
     */
    public function switch(Request $request, string $role): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        $targetRole = ($role === 'dosen') ? 'peneliti' : strtolower($role);

        $allowedRoles = ['admin', 'reviewer', 'peneliti'];
        if (! in_array($targetRole, $allowedRoles, true) || ! $user->hasRole($targetRole)) {
            return back()->with('error', 'Anda tidak memiliki hak akses untuk peran tersebut.');
        }

        $user->setActiveRole($targetRole);

        $roleLabels = [
            'admin' => 'Administrator',
            'reviewer' => 'Reviewer',
            'peneliti' => 'Dosen / Peneliti',
        ];

        $label = $roleLabels[$targetRole] ?? ucfirst($targetRole);

        $destination = match ($targetRole) {
            'admin' => route('admin.dashboard'),
            'reviewer' => route('reviewer.dashboard'),
            'peneliti' => route('dosen.dashboard'),
            default => route('dosen.dashboard'),
        };

        return redirect($destination)->with('success', 'Peran aktif berhasil dialihkan ke '.$label.'.');
    }
}
