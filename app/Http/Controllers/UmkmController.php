<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\UmkmProfile;
use Illuminate\Http\Request;

/** Pendaftaran penjual UMKM oleh akun pembeli. */
class UmkmController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();

        // Admin punya panel sendiri dan tidak mendaftar sebagai penjual.
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('pembeli.umkm', [
            'umkm'       => $user->umkmProfile,
            'categories' => Category::orderBy('name')->get(),
            'user'       => $user,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $request->merge(['phone' => $this->normalizePhone($request->input('phone'))]);

        $data = $request->validate([
            'nama_umkm'   => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'nama_pemilik'=> ['required', 'string', 'max:255'],
            'phone'       => ['required', 'regex:/^628[0-9]{7,12}$/'],
            'alamat'      => ['required', 'string', 'max:1000'],
            'kelurahan'   => ['required', 'string', 'max:100'],
            'kecamatan'   => ['required', 'string', 'max:100'],
            'kota'        => ['required', 'string', 'max:100'],
            'provinsi'    => ['required', 'string', 'max:100'],
        ], [
            'nama_umkm.required'    => 'Nama UMKM wajib diisi.',
            'category_id.required'  => 'Pilih kategori UMKM.',
            'category_id.exists'    => 'Kategori yang dipilih tidak valid.',
            'nama_pemilik.required' => 'Nama pemilik wajib diisi.',
            'phone.required'        => 'Nomor HP/WhatsApp wajib diisi.',
            'phone.regex'           => 'Gunakan format 08xxxxxxxxxx atau 62xxxxxxxxxx.',
            'alamat.required'       => 'Alamat lengkap UMKM wajib diisi.',
            'kelurahan.required'    => 'Kelurahan wajib diisi.',
            'kecamatan.required'    => 'Kecamatan wajib diisi.',
            'kota.required'         => 'Kota/Kabupaten wajib diisi.',
            'provinsi.required'     => 'Provinsi wajib diisi.',
        ]);

        $umkm = $user->umkmProfile;

        if ($umkm) {
            $umkm->update($data);

            if ($umkm->status === 'Ditolak') {
                // Dikirim ulang setelah ditolak: masuk antrean verifikasi lagi.
                $umkm->status = 'Menunggu';
                $umkm->catatan = null;
                $umkm->diverifikasi_pada = null;
                $umkm->save();
                $pesan = 'Data UMKM diperbarui dan dikirim ulang. Data Anda sedang menunggu verifikasi.';
            } else {
                $pesan = 'Data UMKM berhasil diperbarui.';
            }
        } else {
            $umkm = new UmkmProfile($data);
            $umkm->user_id = $user->id;
            $umkm->status = 'Menunggu';
            $umkm->save();
            $pesan = 'Pendaftaran UMKM berhasil dikirim. Data Anda sedang menunggu verifikasi.';
        }

        return redirect()->route('umkm.create')->with('success', $pesan);
    }

    /** Rapikan nomor: buang spasi/tanda hubung, ubah 08xx / +62xx menjadi 62xx. */
    protected function normalizePhone(?string $phone): ?string
    {
        $phone = preg_replace('/[\s\-\(\)\.]/', '', (string) $phone);
        $phone = ltrim($phone, '+');

        if ($phone === '') {
            return null;
        }

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }
}
