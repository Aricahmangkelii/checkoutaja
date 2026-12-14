<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * role:admin  -> hanya admin
     * role:user   -> hanya akun biasa (role seller/user)
     * role:admin,user -> keduanya
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $isAdmin = $user->isAdmin();
        $allowed = ($isAdmin && in_array('admin', $roles, true))
            || (!$isAdmin && in_array('user', $roles, true));

        if (!$allowed) {
            abort(403, $isAdmin
                ? 'Halaman ini khusus pengguna. Admin mengelola produk lewat Panel Admin.'
                : 'Akses ditolak. Halaman khusus Administrator.');
        }

        return $next($request);
    }
}
