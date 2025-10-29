<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Http\Request;

class mejaController extends Controller
{
    public function index()
    {
        $mejas = meja::all();
        return view('mejas.index', compact('mejas'));
    }

    public function create()
    {
        return view('mejas.create');
    }

    public function store(Request $request)
    {
        meja::create($request->all());
        return redirect()->route('mejas.index')->with('success','Meja berhasil ditambahkan');
    }

    public function edit(meja $meja)
    {
        return view('mejas.edit', compact('mejas'));
    }

    public function update(Request $request, meja $meja)
    {
        $meja->update($request->all());
        return redirect()->route('mejas.index')->with('success','Meja berhasil diupdate');
    }

    public function destroy(meja $meja)
    {
        $meja->delete();
        return redirect()->route('mejas.index')->with('success','Meja berhasil dihapus');
    }
}
