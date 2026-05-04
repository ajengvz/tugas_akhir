<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin;
use App\Models\DetailTransaksi;

class Transaksi extends Model
{
    protected $table = 'transaksis'; // ⚠️ pastikan ini sesuai database kamu
    protected $primaryKey = 'id_transaksi';

   protected $fillable = [
    'id_admin',
    'tanggal',
    'total_harga',
    'nama_customer'
];

    // relasi ke admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    // relasi ke detail transaksi
    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }
}