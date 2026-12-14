<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/**
 * Daftar / masuk dengan Google.
 * Baru aktif setelah: composer require laravel/socialite
 * dan GOOGLE_CLIENT_ID + GOOGLE_CLIENT_SECRET diisi di .env.
 */
class GoogleController extends Controller
{
    protected function siap(): bool
    {
        return class_exists(Socialite::class)
            && config('services.google.client_id')
            && config('services.google.client_secret');
    }

    public function redirect()
    {
        if (! $this->siap()) {
            return redirect()->route('register')
                ->with('error', 'Pendaftaran dengan Google belum diaktifkan. Silakan daftar menggunakan email.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        if (! $this->siap()) {
            return redirect()->route('login');
        }

        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->with('error', 'Gagal masuk dengan Google. Silakan coba lagi.');
        }

        $user = User::where('email', $google->getEmail())->first();

        if (! $user) {
            $user = User::create([
                'name'     => $google->getName() ?: Str::headline(Str::before($google->getEmail(), '@')),
                'email'    => $google->getEmail(),
                'password' => Str::random(40),
                'role'     => 'seller',
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, true);

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'pembeli.dashboard');
    }
}