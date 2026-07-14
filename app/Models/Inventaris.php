<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    protected $table = 'inventaris';

    protected $fillable = [
        'user_id',
        'nama_barang',
        'kategori',
        'jumlah',
        'kondisi',
        'lokasi',
        'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}