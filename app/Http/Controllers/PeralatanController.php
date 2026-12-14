<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeralatanController extends Controller
{
    public function index()
    {
        $peralatan = Peralatan::orderBy('nama_alat')->get();

        return view('peralatan.index', compact('peralatan'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_alat' => ['required', 'string', 'max:50', 'unique:peralatan,kode_alat'],
            'nama_alat' => ['required', 'string', 'max:255'],
            'kategori'  => ['required', 'string', 'max:100'],
            'stok'      => ['required', 'integer', 'min:0'],
            'kondisi'   => ['required', Rule::in(['baik', 'rusak_ringan'])],
        ]);

        Peralatan::create($data);

        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, Peralatan $peralatan)
    {
        $data = $request->validate([
            'kode_alat' => ['required', 'string', 'max:50', Rule::unique('peralatan', 'kode_alat')->ignore($peralatan->id)],
            'nama_alat' => ['required', 'string', 'max:255'],
            'kategori'  => ['required', 'string', 'max:100'],
            'stok'      => ['required', 'integer', 'min:0'],
            'kondisi'   => ['required', Rule::in(['baik', 'rusak_ringan'])],
        ]);

        $peralatan->update($data);

        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil diperbarui.');
    }

    public function destroy(Peralatan $peralatan)
    {
        if ($peralatan->transaksi()->exists()) {
            return back()->with('error', 'Peralatan tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        $peralatan->delete();

        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil dihapus.');
    }
}