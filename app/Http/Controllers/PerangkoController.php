<?php

namespace App\Http\Controllers;

use App\Models\Perangko;
use Illuminate\Http\Request;

class PerangkoController extends Controller
{
    public function index()
    {
        $perangkos = Perangko::all();
        return view('home.perangko.index', compact('perangkos'));
    }

    public function create()
    {
        return view('home.perangko.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perangko' => 'required',
            'gambar'        => 'image|mimes:jpg,png,jpeg|max:2048',
            'harga'         => 'required|numeric',
            'stok'          => 'required|numeric',
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('perangko', 'public');
        }

        Perangko::create([
            'nama_perangko' => $request->nama_perangko,
            'gambar'        => $gambar,
            'harga'         => $request->harga,
            'stok'          => $request->stok,
        ]);

        return redirect()->route('perangko.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $perangko = Perangko::findOrFail($id);
        return view('home.perangko.edit', compact('perangko'));
    }

    public function update(Request $request, $id)
    {
        $perangko = Perangko::findOrFail($id);

        $request->validate([
            'nama_perangko' => 'required',
            'harga'         => 'required|numeric',
            'stok'          => 'required|numeric',
        ]);

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('perangko', 'public');
            $perangko->gambar = $gambar;
        }

        $perangko->update([
            'nama_perangko' => $request->nama_perangko,
            'harga'         => $request->harga,
            'stok'          => $request->stok,
        ]);

        return redirect()->route('perangko.index')
                         ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Perangko::destroy($id);

        return redirect()->route('perangko.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}