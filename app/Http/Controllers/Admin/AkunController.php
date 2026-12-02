<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\GuruBk;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function index()
    {
        return view('admin.akun.index', [
            'admins'  => User::all(),
            'guruBks' => GuruBk::all(),
            'siswas'  => Siswa::with('kelas')->get(),
        ]);
    }

    public function resetPassword(Request $request, $role, $id)
    {
        abort_unless(in_array($role, ['admin', 'guru', 'siswa'], true), 404);

        if ($role === 'admin') {
            $u = User::findOrFail($id);
            $u->update(['password' => Hash::make('admin123')]);
            $msg = "Password admin direset ke admin123.";
        } elseif ($role === 'guru') {
            $g = GuruBk::findOrFail($id);
            $g->update(['password' => Hash::make('gurubk123')]);
            $msg = "Password Guru BK direset ke gurubk123.";
        } else {
            $s = Siswa::findOrFail($id);
            $s->update(['password' => Hash::make('siswa123')]);
            $msg = "Password siswa direset ke siswa123.";
        }

        return back()->with('success', $msg);
    }
}
