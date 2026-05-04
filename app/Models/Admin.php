<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins';
    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    // relasi ke transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_admin', 'id_admin');
    }
}