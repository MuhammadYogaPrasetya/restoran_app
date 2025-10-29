<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; 

class TransaksiController extends Controller
{
    // ✅ Menampilkan semua transaksi
    public function index()
    {
        $transaksis = Transaksi::with(['pesanan.meja', 'pesanan.items.menu', 'user'])
            ->latest()
            ->get();

        return view('transaksis.index', compact('transaksis'));
    }

    // ✅ Form transaksi baru (berdasarkan pesanan yang belum dibayar)
    public function create()
    {
        // Ambil pesanan dengan status 'open' atau 'ordered' (belum paid)
        $pesanans = Pesanan::with('meja')
            ->where('status', '!=', 'sudah_dibayar')
            ->get();

        return view('transaksis.create', compact('pesanans'));
    }

    // ✅ Simpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required|exists:pesanans,id',
            'bayar' => 'required|numeric|min:0',
        ]);

        $pesanan = Pesanan::with('items')->findOrFail($request->pesanan_id);

        // Pastikan pesanan punya total
        $total = $pesanan->total ?? 0;
        $bayar = $request->bayar;
        $kembalian = $bayar - $total;

        if ($bayar < $total) {
            return back()->with('error', 'Uang bayar kurang dari total pesanan!');
        }

        // Simpan transaksi
        Transaksi::create([
            'pesanan_id' => $pesanan->id,
            'user_id' => Auth::id(), // kasir yang login
            'total' => $total,
            'bayar' => $bayar,
            'kembalian' => $kembalian,
        ]);

        // Update status pesanan & meja
        $pesanan->update(['status' => 'sudah_dibayar']);
        $pesanan->meja()->update(['status' => 'available']);

        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    // ✅ Menampilkan detail transaksi
    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['pesanan.items.menu', 'pesanan.meja', 'user']);
    return view('transaksis.show', compact('transaksi'));
    }

    // ✅ Menghapus transaksi
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    
public function cetakStruk($id)
{
    $transaksi = Transaksi::with(['pesanan.items.menu', 'pesanan.pelanggan', 'user'])->findOrFail($id);

    $pdf = PDF::loadView('transaksis.struk', compact('transaksi'))
        ->setPaper([0, 0, 226.77, 600], 'portrait'); // ukuran struk (80mm x 210mm)

    return $pdf->download('struk_transaksi_'.$transaksi->id.'.pdf');
}




}
