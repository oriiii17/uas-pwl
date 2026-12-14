<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TransaksiPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiPeminjaman::with(['user', 'peralatan'])->latest();

        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        return view('transaksi.index', ['transaksi' => $query->get()]);
    }

    public function create()
    {
        $peralatan = Peralatan::where('stok', '>', 0)->orderBy('nama_alat')->get();

        return view('transaksi.create', compact('peralatan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'peralatan_id'   => ['required', 'exists:peralatan,id'],
            'jumlah'         => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
        ]);

        try {
            DB::transaction(function () use ($data, $request) {
                $alat = Peralatan::lockForUpdate()->findOrFail($data['peralatan_id']);

                if ($alat->stok < $data['jumlah']) {
                    throw new \RuntimeException("Stok {$alat->nama_alat} tidak mencukupi (tersisa {$alat->stok}).");
                }

                TransaksiPeminjaman::create([
                    'user_id'        => $request->user()->id,
                    'peralatan_id'   => $alat->id,
                    'jumlah'         => $data['jumlah'],
                    'tanggal_pinjam' => $data['tanggal_pinjam'],
                    'status'         => 'dipinjam',
                ]);

                $alat->decrement('stok', $data['jumlah']);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('transaksi.index')->with('success', 'Peminjaman berhasil dicatat dan stok dikurangi.');
    }

    public function kembalikan(TransaksiPeminjaman $transaksi)
    {
        Gate::authorize('kembalikan', $transaksi);

        if ($transaksi->status === 'dikembalikan') {
            return back()->with('error', 'Peralatan sudah dikembalikan.');
        }

        DB::transaction(function () use ($transaksi) {
            $transaksi->update([
                'status'          => 'dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);

            $transaksi->peralatan()->increment('stok', $transaksi->jumlah);
        });

        return back()->with('success', 'Peralatan dikembalikan dan stok bertambah.');
    }

    public function destroy(TransaksiPeminjaman $transaksi)
    {
        Gate::authorize('delete', $transaksi);

        DB::transaction(function () use ($transaksi) {
            // Jika masih dipinjam, stok dikembalikan agar tidak hilang
            if ($transaksi->status === 'dipinjam') {
                $transaksi->peralatan()->increment('stok', $transaksi->jumlah);
            }
            $transaksi->delete();
        });

        return back()->with('success', 'Transaksi dihapus.');
    }
}