<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPeminjaman;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function transaksi()
    {
        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])->latest()->get();

        $pdf = Pdf::loadView('laporan.transaksi', [
            'transaksi' => $transaksi,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-peminjaman-lab.pdf');
    }
}