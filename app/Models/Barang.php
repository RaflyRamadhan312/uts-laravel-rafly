<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $fillable = ['kode','nama','jenis_barang_id','harga','stok'];

    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'jenis_barang_id');
    }
}

