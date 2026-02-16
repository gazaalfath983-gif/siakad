<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TahunAjaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tahun_ajaran';
    protected $fillable = ['tahunajaran', 'status'];

    public function kalenderAkademik()
    {
        return $this->hasMany(KalenderAkademik::class, 'id_tahunajaran');
    }

    public function jadwalPelajaran()
    {
        return $this->hasMany(JadwalPelajaran::class, 'id_tahunajaran');
    }

    public function kurikulum()
    {
        return $this->hasMany(Kurikulum::class, 'id_tahunajaran');
    }
}