<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Hanya penjual yang UMKM-nya sudah disetujui admin yang boleh masuk. */
class ApprovedSellerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $umkm = $user->umkmProfile;

        if (! $umkm) {
            return redirect()->route('umkm.create')
                ->with('error', 'Daftarkan UMKM Anda terlebih dahulu untuk mulai berjualan.');
        }

        if (! $umkm->isApproved()) {
            $pesan = $umkm->status === 'Ditolak'
                ? 'Pendaftaran UMKM Anda ditolak. Perbaiki data lalu kirim ulang untuk diverifikasi.'
                : 'Pendaftaran UMKM Anda masih menunggu verifikasi admin.';

            return redirect()->route('umkm.create')->with('error', $pesan);
        }

        return $next($request);
    }
}
