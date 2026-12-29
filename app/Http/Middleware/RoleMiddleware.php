<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        foreach ($roles as $role) {
            if (Auth::guard($role)->check()) {
                Auth::shouldUse($role);

                if ($role === 'admin') {
                    $admin = Auth::guard('admin')->user();
                    if ($admin && ! $admin->isDalamJamKerja()) {
                        if ($request->expectsJson()) {
                            return response()->json([
                                'message' => 'Di luar hari/jam kerja. Seluruh sistem Admin dinonaktifkan.',
                            ], 403);
                        }

                        return response()->view('admin.di-luar-jam', ['admin' => $admin], 403);
                    }
                }

                return $next($request);
            }
        }

        foreach (['admin', 'resepsionis', 'dokter', 'kasir'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::shouldUse($guard);
                abort(403, 'Anda tidak memiliki izin mengakses halaman ini.');
            }
        }

        return redirect()->route('login');
    }
}
