<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->status == 0) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Akun belum aktif');
        }

        // proteksi URL berdasarkan role
        if (
            $request->is('admin/*') && Auth::user()->role != 1 ||
            $request->is('karyawan/*') && Auth::user()->role != 0
        ) {
            abort(403, 'Anda tidak memiliki akses');
        }

        return $next($request);
    }
}
