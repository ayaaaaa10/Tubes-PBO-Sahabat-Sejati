<?php

namespace App\Http\Controllers;

use App\Models\Base\PegawaiKlinik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const ROLES = ['admin', 'resepsionis', 'dokter', 'kasir'];

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'role' => ['required', 'in:'.implode(',', self::ROLES)],
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $role = $credentials['role'];

        foreach (self::ROLES as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        if (! Auth::guard($role)->attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ])) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['username' => 'Username, password, atau peran tidak sesuai.']);
        }

        $request->session()->regenerate();

        /** @var PegawaiKlinik $pegawai */
        $pegawai = Auth::guard($role)->user();

        return redirect()->route($pegawai->getDashboardRoute());
    }

    public function logout(Request $request): RedirectResponse
    {
        foreach (self::ROLES as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
