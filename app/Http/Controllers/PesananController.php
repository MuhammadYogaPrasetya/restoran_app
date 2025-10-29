<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pesanan;
use Barryvdh\DomPDF\PDF;
use App\Models\Pelanggan;
use App\Models\PesananItem;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['items.menu', 'meja', 'pelanggan', 'transaksi'])->latest()->get();
        return view('pesanans.index', compact('pesanans'));
    }

    public function create()
    {
        $menus = Menu::all();
        $mejas = Meja::where('status', 'available')->get();

        if ($mejas->isEmpty()) {
            $mejas = Meja::all();
        }

        return view('pesanans.create', compact('menus', 'mejas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'meja_id' => 'required|exists:mejas,id',
            'menu_id' => 'required|array',
            'menu_id.*' => 'exists:menus,id',
            'jumlah' => 'required|array',
        ]);

        $pelanggan = null;
        if ($request->filled('nama_pelanggan')) {
            $pelanggan = Pelanggan::create([
                'nama' => $request->nama_pelanggan,
            ]); 
            $pelanggan = $pelanggan->id;
        }
        // Buat pesanan utama
        $pesanan = Pesanan::create([
            'meja_id' => $request->meja_id,
            'pelanggan_id' => $pelanggan, // karena tamu
            'status' => 'belum_dibayar', // sesuai enum migrasi
            'total' => 0,
        ]);

        $total = 0;

        foreach ($request->menu_id as $menuId) {
            $menu = Menu::findOrFail($menuId);
            $jumlah = $request->jumlah[$menuId] ?? 1;
            $subtotal = $menu->harga * $jumlah;

            PesananItem::create([
                'pesanan_id' => $pesanan->id,
                'menu_id' => $menuId,
                'qty' => $jumlah,
                'price' => $menu->harga,
            ]);

            $total += $subtotal;
        }

        $pesanan->update(['total' => $total]);
        $pesanan->meja()->update(['status' => 'occupied']);

        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil dibuat.');
    }

    public function edit(Pesanan $pesanan)
    {
        $menus = Menu::all();
        $mejas = Meja::all();
        return view('pesanans.edit', compact('pesanan', 'menus', 'mejas'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $pesanan->update($request->only(['status', 'meja_id']));
        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil diupdate.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->meja()->update(['status' => 'available']);
        $pesanan->delete();

        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function show(Pesanan $pesanan)
{
    $pesanan->load(['items.menu', 'meja']);
    return view('pesanans.show', compact('pesanan'));
}

public function cetak()
{
    $pesanans = Pesanan::with(['meja', 'pelanggan', 'items.menu'])->get();

    $pdf = app('dompdf.wrapper');
    $pdf->loadView('pesanans.cetak', compact('pesanans'))
        ->setPaper('A4', 'portrait');

    return $pdf->stream('laporan_pesanan.pdf'); // bisa pakai ->download() juga
}
}
