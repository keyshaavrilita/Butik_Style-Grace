<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    protected $fillable = [
        'nama_kasir',
        'username',
        'password',
        'no_telp',
    ];

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_kasir');
    }
}
