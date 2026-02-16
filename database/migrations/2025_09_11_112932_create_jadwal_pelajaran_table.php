<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']);
            $table->integer('jamke');
            $table->time('jamawal');
            $table->time('jamakhir');
            $table->foreignId('id_mapel')->constrained('mata_pelajaran');
            $table->foreignId('id_kelas')->constrained('kelas');
            $table->foreignId('id_guru')->constrained('users');
            $table->foreignId('id_tahunajaran')->constrained('tahun_ajaran');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pelajaran');
    }
};