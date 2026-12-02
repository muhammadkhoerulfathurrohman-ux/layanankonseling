<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\GuruBk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = trim($request->username);
        $password = $request->password;

        /*
        |--------------------------------------------------------------------------
        | 1. LOGIN SISWA
        |--------------------------------------------------------------------------
        */

        $siswa = Siswa::where('nis', $username)->first();

        if ($siswa && $this->passwordValid($siswa->password, $password)) {

            $request->session()->regenerate();

            session([
                'logged_in'   => true,
                'role'        => 'siswa',
                'user_id'     => $siswa->id,
                'name'        => $siswa->nama,
                'foto_profil' => $siswa->foto_profil,
            ]);

            return redirect()->route('siswa.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | 2. LOGIN GURU BK
        |--------------------------------------------------------------------------
        */

        $guru = GuruBk::where('nip', $username)
            ->orWhere('email', $username)
            ->first();

        if ($guru && $this->passwordValid($guru->password, $password)) {

            $request->session()->regenerate();

            session([
                'logged_in'   => true,
                'role'        => 'guru',
                'user_id'     => $guru->id,
                'name'        => $guru->nama,
                'foto_profil' => $guru->foto_profil,
            ]);

            return redirect()->route('guru.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | 3. LOGIN ADMIN
        |--------------------------------------------------------------------------
        | Tabel users belum tentu ada, jadi cek dulu.
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('users')) {

            $admin = User::where('email', $username)
                ->orWhere('name', $username)
                ->first();

            if ($admin && $this->passwordValid($admin->password, $password)) {

                $request->session()->regenerate();

                session([
                    'logged_in' => true,
                    'role'      => 'admin',
                    'user_id'   => $admin->id,
                    'name'      => $admin->name,
                ]);

                return redirect()->route('admin.dashboard');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | LOGIN GAGAL
        |--------------------------------------------------------------------------
        */

        return back()
            ->withErrors([
                'username' => 'Username / NIS / NIP atau password salah.'
            ])
            ->withInput($request->only('username'));
    }

    /**
     * Mengecek password.
     *
     * Mendukung:
     * 1. Password bcrypt Laravel
     * 2. Password plaintext dari data lama
     */
    private function passwordValid($stored, $input)
    {
        if (empty($stored)) {
            return false;
        }

        // Password Laravel bcrypt
        if (
            str_starts_with($stored, '$2y$') ||
            str_starts_with($stored, '$2b$') ||
            str_starts_with($stored, '$2a$')
        ) {
            return Hash::check($input, $stored);
        }

        // Password plaintext
        return hash_equals((string) $stored, (string) $input);
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}