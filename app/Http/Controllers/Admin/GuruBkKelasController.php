<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuruBk;
use App\Models\Kelas;
use App\Models\GuruBkKelas;
use Illuminate\Http\Request;

class GuruBkKelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('guruBks')->get();
        $guruBks = GuruBk::all();
        return view('admin.guru-bk-kelas.index', compact('kelas', 'guruBks'));
    }

    public function store(Request $request)
    {
        $request->validate(['kelas_id' => 'required|exists:kelas,id', 'guru_bk_id' => 'required|exists:guru_bk,id']);

        if (GuruBkKelas::where('kelas_id', $request->kelas_id)->where('guru_bk_id', $request->guru_bk_id)->exists()) {
            return back()->withErrors(['error' => 'Guru BK sudah ditugaskan ke kelas ini.']);
        }

        GuruBkKelas::create($request->only(['kelas_id', 'guru_bk_id']));
        return back()->with('success', 'Guru BK berhasil ditugaskan ke kelas.');
    }

    public function destroy($id)
    {
        GuruBkKelas::findOrFail($id)->delete();
        return back()->with('success', 'Penugasan berhasil dihapus.');
    }
}
