<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');

        $query = Transaksi::with(['user', 'pesanan.pelanggan']);

        if ($dari && $sampai) {
            $query->whereBetween('created_at', [$dari, $sampai]);
        }

        $transaksis = $query->orderBy('created_at', 'desc')->get();

        return view('laporan.index', compact('transaksis', 'dari', 'sampai'));
    }

    public function cetakPdf(Request $request)
    {
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');

        $query = Transaksi::with(['user', 'pesanan.pelanggan']);

        if ($dari && $sampai) {
            $query->whereBetween('created_at', [$dari, $sampai]);
        }

        $transaksis = $query->orderBy('created_at', 'desc')->get();

        $pdf = PDF::loadView('laporan.cetak', compact('transaksis', 'dari', 'sampai'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan_transaksi.pdf');
    }
}
