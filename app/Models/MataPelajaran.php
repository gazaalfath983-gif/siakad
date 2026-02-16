<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';

    protected $fillable = ['kode', 'nama', 'id_kategori'];

    public function kategori()
    {
        return $this->belongsTo(KategoriPelajaran::class, 'id_kategori');
    }
}
