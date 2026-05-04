<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Admin;
use App\Models\Perangko;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::sum('total_harga');
        $totalAdmin = Admin::count();
        $totalPerangko = Perangko::count();

        $transaksiTerbaru = Transaksi::with('admin')
            ->latest()
            ->take(5)
            ->get();

        return view('home.dashboard', compact(
            'totalTransaksi',
            'totalPendapatan',
            'totalAdmin',
            'totalPerangko',
            'transaksiTerbaru'
        ));
    }
}