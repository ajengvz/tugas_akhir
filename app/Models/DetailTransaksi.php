<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_transaksi',
        'id_perangko',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    // RELASI ke Transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    // RELASI ke Perangko
    public function perangko()
    {
        return $this->belongsTo(Perangko::class, 'id_perangko', 'id_perangko');
    }
}