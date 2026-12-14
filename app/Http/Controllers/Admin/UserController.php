<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->withCount(['products', 'orders']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            });
        }

        match ($request->query('role')) {
            'admin' => $query->where('role', 'admin'),
            'user' => $query->where('role', '!=', 'admin'),
            default => null,
        };

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        // Nilai "seller" = pengguna biasa (sesuai kolom role di database).
        $data = $request->validate(['role' => ['required', 'in:admin,seller']]);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $user->forceFill(['role' => $data['role']])->save();

        return back()->with('success', 'Role ' . $user->name . ' diubah menjadi ' . ($data['role'] === 'admin' ? 'Admin' : 'Pengguna') . '.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if (Order::where('user_id', $user->id)->exists() || OrderItem::where('seller_id', $user->id)->exists()) {
            return back()->with('error', 'Pengguna ini punya riwayat transaksi sehingga tidak bisa dihapus.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
