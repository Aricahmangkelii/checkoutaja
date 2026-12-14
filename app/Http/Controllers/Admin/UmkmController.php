<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\UmkmProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Verifikasi pendaftaran penjual UMKM oleh admin. */
class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $query = UmkmProfile::with(['user', 'category']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('nama_umkm', 'like', "%{$q}%")
                  ->orWhere('nama_pemilik', 'like', "%{$q}%")
                  ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%"));
            });
        }

        $status = $request->query('status');
        if (in_array($status, UmkmProfile::STATUSES, true)) {
            $query->where('status', $status);
        }

        $umkms = $query->latest()->paginate(15)->withQueryString();

        $counts = [];
        foreach (UmkmProfile::STATUSES as $s) {
            $counts[$s] = UmkmProfile::where('status', $s)->count();
        }

        return view('admin.umkm.index', compact('umkms', 'counts'));
    }

    public function show(UmkmProfile $umkm)
    {
        $umkm->load(['user', 'category']);
        $productCount = Product::where('user_id', $umkm->user_id)->count();

        return view('admin.umkm.show', compact('umkm', 'productCount'));
    }

    public function updateStatus(Request $request, UmkmProfile $umkm)
    {
        $data = $request->validate([
            'status'  => ['required', 'in:' . implode(',', UmkmProfile::STATUSES)],
            'catatan' => ['nullable', 'string', 'max:1000', 'required_if:status,Ditolak'],
        ], [
            'status.required'      => 'Pilih status verifikasi.',
            'status.in'            => 'Status tidak valid.',
            'catatan.required_if'  => 'Alasan penolakan wajib diisi agar penjual bisa memperbaiki data.',
        ]);

        $wasApproved = $umkm->isApproved();

        DB::transaction(function () use ($umkm, $data, $wasApproved) {
            $umkm->status = $data['status'];
            $umkm->catatan = $data['status'] === 'Menunggu' ? null : ($data['catatan'] ?? null);
            $umkm->diverifikasi_pada = $data['status'] === 'Menunggu' ? null : now();
            $umkm->save();

            // Persetujuan dicabut: produk penjual dinonaktifkan agar tidak dijual oleh UMKM yang belum terverifikasi.
            if ($wasApproved && $data['status'] !== 'Disetujui') {
                Product::where('user_id', $umkm->user_id)->update(['is_active' => false]);
            }
        });

        $pesan = match ($data['status']) {
            'Disetujui' => 'UMKM "' . $umkm->nama_umkm . '" disetujui. Pemilik kini bisa mengelola produk.',
            'Ditolak'   => 'UMKM "' . $umkm->nama_umkm . '" ditolak.',
            default     => 'Status UMKM "' . $umkm->nama_umkm . '" dikembalikan ke Menunggu.',
        };

        return redirect()->route('admin.umkm.show', $umkm)->with('success', $pesan);
    }
}
