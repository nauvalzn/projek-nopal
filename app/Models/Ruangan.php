<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    protected $table = 'ruangan';

    protected $fillable = [
         'kode_ruangan',
         'nama_ruangan',
         'bangunan_id',
         'lantai',
    ];

    // jika nama model Bangunan ada di App\Models\Bangunan
    public function bangunan()
    {
        return $this->belongsTo(Bangunan::class, 'bangunan_id');
    }

    public function barang()
    {
        return $this->hasMany(Barang::class);
    }
}
