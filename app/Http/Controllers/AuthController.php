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
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        foreach (self::ROLES as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        foreach (self::ROLES as $role) {
            $provider = config("auth.guards.{$role}.provider");
            $modelClass = config("auth.providers.{$provider}.model");

            if (! is_string($modelClass) || ! class_exists($modelClass)) {
                continue;
            }

            if (Auth::guard($role)->attempt($credentials)) {
                $request->session()->regenerate();

                /** @var PegawaiKlinik $pegawai */
                $pegawai = Auth::guard($role)->user();

                return redirect()->route($pegawai->getDashboardRoute());
            }
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Username atau password tidak sesuai.']);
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
