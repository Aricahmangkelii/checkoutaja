<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    // Setelah login diarahkan ke dashboard (lihat authenticated() di bawah)
    protected $redirectTo = '/';

    public function __construct()
    {
        // Middleware ditangani lewat routes/web.php
    }

    protected function authenticated(Request $request, $user)
    {
        // Admin langsung masuk ke Panel Admin, pengguna biasa ke dashboard pembeli.
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('pembeli.dashboard');
    }
}