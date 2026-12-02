<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('auth.register', compact('kelas'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nis' => ['required', 'regex:/^[0-9]+$/', 'digits_between:3,15', 'unique:siswa,nis'],
            'nama' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.regex' => 'NIS hanya boleh berisi angka.',
            'nis.digits_between' => 'NIS harus terdiri dari 3 sampai 15 digit.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'kelas_id.required' => 'Silakan pilih kelas.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak tersedia.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $siswa = Siswa::create([
            'nis' => $validated['nis'],
            'nama' => $validated['nama'],
            'kelas_id' => $validated['kelas_id'],
            'password' => Hash::make($validated['password']),
        ]);

        session([
            'login' => true,
            'logged_in' => true,
            'role' => 'siswa',
            'user_id' => $siswa->id,
            'name' => $siswa->nama,
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Registrasi berhasil. Selamat datang!');
    }
}
