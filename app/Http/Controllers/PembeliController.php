<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;

/** Dashboard untuk akun pembeli (setelah login). */
class PembeliController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();

        // Admin punya panel sendiri.
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $orders = Order::where('user_id', $user->id);

        $totalOrders = (clone $orders)->count();
        $diproses = (clone $orders)->where('status', 'Diproses')->count();
        $dikirim = (clone $orders)->where('status', 'Dikirim')->count();
        $selesai = (clone $orders)->where('status', 'Selesai')->count();

        // Hanya pesanan yang sudah dibayar dan tidak dibatalkan yang dihitung sebagai pengeluaran.
        $totalSpent = (clone $orders)->revenue()->sum('total_amount');

        $cart = Cart::with('items.product')->where('user_id', $user->id)->first();
        $cartItems = $cart ? $cart->items->filter(fn ($item) => $item->product) : collect();
        $cartCount = (int) $cartItems->sum('quantity');
        $cartTotal = (float) $cartItems->sum(fn ($item) => $item->quantity * $item->product->price);

        $recentOrders = Order::where('user_id', $user->id)->withCount('items')->latest()->take(5)->get();

        return view('pembeli.dashboard', compact(
            'totalOrders', 'diproses', 'dikirim', 'selesai', 'totalSpent',
            'cartCount', 'cartTotal', 'recentOrders'
        ));
    }

    /** Notifikasi: perkembangan status pesanan terbaru. */
    public function notifikasi(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)->latest('updated_at')->take(20)->get();

        return view('pembeli.notifikasi', compact('orders'));
    }

    public function profil(Request $request)
    {
        return view('pembeli.profil', ['user' => $request->user()]);
    }

    public function updateProfil(Request $request)
    {
        $user = $request->user();

        $request->merge(['phone' => $this->normalizePhone($request->input('phone'))]);

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'phone'            => ['nullable', 'regex:/^628[0-9]{7,12}$/'],
            'address'          => ['nullable', 'string', 'max:1000'],
            'password'         => ['nullable', 'string', 'min:8', 'confirmed'],
            'current_password' => ['required_with:password', 'nullable', 'current_password'],
        ], [
            'name.required'                  => 'Nama wajib diisi.',
            'phone.regex'                    => 'Gunakan format 08xxxxxxxxxx atau 62xxxxxxxxxx.',
            'password.min'                   => 'Password baru minimal 8 karakter.',
            'password.confirmed'             => 'Konfirmasi password baru tidak sama.',
            'current_password.required_with' => 'Isi password saat ini untuk mengganti password.',
            'current_password.current_password' => 'Password saat ini salah.',
        ]);

        $user->name = $data['name'];
        $user->phone = $data['phone'] ?: null;
        $user->address = $data['address'] ?? null;

        if (! empty($data['password'])) {
            $user->password = $data['password']; // otomatis di-hash oleh casts()
        }

        $user->save();

        return redirect()->route('pembeli.profil')->with('success', 'Profil berhasil diperbarui.');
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