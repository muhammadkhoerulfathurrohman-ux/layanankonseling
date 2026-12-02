<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuruBk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class GuruBkController extends Controller
{
    public function index()
    {
        $guruBks = GuruBk::latest()->get();
        return view('admin.gurubk.index', compact('guruBks'));
    }

    public function create()
    {
        return view('admin.gurubk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'    => 'required|unique:guru_bk,nip',
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|unique:guru_bk,email',
        ], [
            'nip.required'  => 'NIP wajib diisi.',
            'nip.unique'    => 'NIP sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
        ]);

        // ✅ PASSWORD DEFAULT = gurubk123
        $validated['password'] = Hash::make('gurubk123');

        GuruBk::create($validated);

        return redirect()
            ->route('admin.gurubk.index')
            ->with('success', 'Guru BK berhasil ditambahkan. Akun login: ' . $request->nip . ' / gurubk123');
    }

    public function edit(GuruBk $guruBk)
    {
        return view('admin.gurubk.edit', compact('guruBk'));
    }

    public function update(Request $request, GuruBk $guruBk)
    {
        $validated = $request->validate([
            'nip'    => ['required', Rule::unique('guru_bk', 'nip')->ignore($guruBk->id)],
            'nama'   => 'required|string|max:255',
            'email'  => ['required', 'email', Rule::unique('guru_bk', 'email')->ignore($guruBk->id)],
        ]);

        if ($validated['nip'] !== $guruBk->nip) {
            $validated['password'] = Hash::make('gurubk123');
        }

        $guruBk->update($validated);

        return redirect()
            ->route('admin.gurubk.index')
            ->with('success', 'Data Guru BK berhasil diperbarui.');
    }

    public function destroy(GuruBk $guruBk)
    {
        $guruBk->delete();
        return redirect()
            ->route('admin.gurubk.index')
            ->with('success', 'Data Guru BK berhasil dihapus.');
    }
}
