<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Admin;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        // 🔥 TAMBAH detail BIAR AMAN
        $transaksi = Transaksi::with('admin','detail')->latest()->get();

        return view('home.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $admins = Admin::all();
        return view('home.transaksi.create', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'id_admin' => 'required',
        ]);

        Transaksi::create([
            'id_admin' => $request->id_admin,
            'tanggal' => $request->tanggal,
            'nama_customer' => $request->nama_customer ?? 'Umum',
            'total_harga' => 0
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $admins = Admin::all();

        return view('home.transaksi.edit', compact('transaksi','admins'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'id_admin' => 'required|exists:admins,id_admin',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'tanggal' => $request->tanggal,
            'id_admin' => $request->id_admin,
            'nama_customer' => $request->nama_customer
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diupdate');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }

    // 🔥 FIX STRUK (PENTING)
    public function struk($id)
    {
        $transaksi = Transaksi::with('detail.perangko','admin')->findOrFail($id);

        // ✅ HARUS KE VIEW STRUK, BUKAN INDEX
        return view('home.transaksi.struk', compact('transaksi'));
    }
}