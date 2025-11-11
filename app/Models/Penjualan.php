<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualans'; 

    public $timestamps = true; 

    protected $fillable = [
        'tgl',
        'total',
        'bayar',
        'tunai',
        'status',
        'diskon',
        'tipe_diskon',
    ];

    public function kasir()
    {
        return $this->belongsTo(Kasir::class, 'id_kasir');
    }

    public function detailpenjualan()
    {
        return $this->hasMany(DetailPenjualan::class);
    }
}
