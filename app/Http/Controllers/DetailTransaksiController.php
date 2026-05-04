<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\Perangko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailTransaksiController extends Controller
{
    // ✅ TAMPIL DETAIL
    public function index($id)
    {
        $transaksi = Transaksi::with('detail.perangko')->findOrFail($id);
        $perangkos = Perangko::all();

        return view('home.detail.index', compact('transaksi','perangkos'));
    }

    // ✅ SIMPAN DETAIL (FIX TOTAL)
    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|exists:transaksis,id_transaksi',
            'id_perangko' => 'required|exists:perangkos,id_perangko',
            'jumlah' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {
            // 🔥 LOCK DATA (BIAR AMAN)
            $transaksi = Transaksi::lockForUpdate()->findOrFail($request->id_transaksi);
            $perangko = Perangko::lockForUpdate()->findOrFail($request->id_perangko);

            // 🔥 CEK STOK
            if ($perangko->stok < $request->jumlah) {
                throw new \Exception("Stok tidak cukup");
            }

            $subtotal = $perangko->harga * $request->jumlah;

            // 🔥 SIMPAN DETAIL
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_perangko' => $perangko->id_perangko,
                'jumlah' => $request->jumlah,
                'harga_satuan' => $perangko->harga,
                'subtotal' => $subtotal,
            ]);

            // 🔥 KURANGI STOK
            $perangko->decrement('stok', $request->jumlah);

            // 🔥 TAMBAH TOTAL
            $transaksi->increment('total_harga', $subtotal);

            DB::commit();

            return back()->with('success', 'Berhasil tambah detail');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }

    // ✅ HAPUS DETAIL (FIX TOTAL)
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $detail = DetailTransaksi::findOrFail($id);

            $transaksi = Transaksi::lockForUpdate()->find($detail->id_transaksi);
            $perangko = Perangko::lockForUpdate()->find($detail->id_perangko);

            // 🔥 BALIKIN STOK
            if ($perangko) {
                $perangko->increment('stok', $detail->jumlah);
            }

            // 🔥 KURANGI TOTAL
            if ($transaksi) {
                $transaksi->decrement('total_harga', $detail->subtotal);
            }

            $detail->delete();

            DB::commit();

            return back()->with('success', 'Berhasil hapus');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal hapus');
        }
    }
}