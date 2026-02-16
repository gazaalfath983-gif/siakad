<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriPelajaran extends Model
{
    use HasFactory;

    protected $table = 'kategori_pelajaran';

    protected $fillable = ['kategori'];

    // Relasi: 1 kategori punya banyak mata pelajaran
    public function mataPelajaran()
    {
        return $this->hasMany(MataPelajaran::class, 'id_kategori');
    }
}
