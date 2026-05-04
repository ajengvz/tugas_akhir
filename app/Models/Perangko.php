<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perangko extends Model
{
    protected $primaryKey = 'id_perangko';

    protected $fillable = [
        'nama_perangko',
        'gambar',
        'harga',
        'stok'
    ];
    public function detailTransaksi()
{
    return $this->hasMany(DetailTransaksi::class, 'id_perangko', 'id_perangko');
}
}