<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Jenis;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with('jenis')->get();
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $jenis = Jenis::all();
        return view('barang.create', compact('jenis'));
    }   

    public function store(Request $request)
    {
        Barang::create($request->all());
        return redirect()->route('barang.index');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $jenis = Jenis::all();
        return view('barang.edit', compact('barang', 'jenis'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($request->all());
        return redirect()->route('barang.index');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return redirect()->route('barang.index');
    }
}
