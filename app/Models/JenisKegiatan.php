<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisKegiatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jenis_kegiatan';
    protected $fillable = ['jeniskegiatan'];

    public function kalenderAkademik()
    {
        return $this->hasMany(KalenderAkademik::class, 'id_kegiatan');
    }
}