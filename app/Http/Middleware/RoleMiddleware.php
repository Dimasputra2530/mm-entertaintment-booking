<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi Super Admin.']);
        }

        if (empty($roles)) {
            return $next($request);
        }

        $userRole = $user->role->value;
        if (! in_array($userRole, $roles)) {
            if ($user->isCustomer()) {
                return redirect()->route('home')->with('error', 'Akses ditolak: Anda terdaftar sebagai akun pelanggan dan tidak memiliki akses ke panel admin.');
            }
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}

