<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Tujuan setelah berhasil mendaftar.
     */
    protected $redirectTo = '/';

    /** Setelah daftar, langsung masuk ke dashboard pembeli. */
    protected function redirectTo()
    {
        return route('pembeli.dashboard');
    }

    public function __construct()
    {
        // $this->middleware('guest');
    }

    /** Rapikan nomor: buang spasi/tanda hubung, ubah 08xx / +62xx menjadi 62xx. */
    protected function normalizePhone(?string $phone): string
    {
        $phone = preg_replace('/[\s\-\(\)\.]/', '', (string) $phone);
        $phone = ltrim($phone, '+');

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }

    protected function validator(array $data)
    {
        $data['phone'] = $this->normalizePhone($data['phone'] ?? '');

        return Validator::make($data, [
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['required', 'regex:/^628[0-9]{7,12}$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms'    => ['accepted'],
        ], [
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'phone.required'     => 'Nomor WhatsApp wajib diisi.',
            'phone.regex'        => 'Gunakan format 08xxxxxxxxxx atau 62xxxxxxxxxx.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'terms.accepted'     => 'Anda harus menyetujui syarat penggunaan dan kebijakan privasi.',
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            // Form hanya meminta email, jadi nama awal diambil dari bagian depan email.
            'name'     => Str::headline(Str::before($data['email'], '@')),
            'email'    => $data['email'],
            'phone'    => $this->normalizePhone($data['phone'] ?? ''),
            'password' => Hash::make($data['password']),
            'role'     => 'seller',
        ]);
    }
}