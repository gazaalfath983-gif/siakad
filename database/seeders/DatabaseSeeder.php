<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TahunAjaran;
use App\Models\JenisKegiatan;
use App\Models\Kelas;
use App\Models\KategoriPelajaran;
use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create users
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

     User::factory()
    ->count(10)
    ->sequence(fn ($sequence) => [
        'name' => 'Guru User ' . ($sequence->index + 1),
        'email' => 'guru' . ($sequence->index + 1) . '@example.com',
        'role' => 'guru',
    ])
    ->create();

User::factory()
    ->count(20)
    ->sequence(fn ($sequence) => [
        'name' => 'Santri User ' . ($sequence->index + 1),
        'email' => 'santri' . ($sequence->index + 1) . '@example.com',
        'role' => 'santri',
    ])
    ->create();


        // Create tahun ajaran
        TahunAjaran::create([
            'tahunajaran' => '2023/2024',
            'status' => true,
        ]);

        TahunAjaran::create([
            'tahunajaran' => '2024/2025',
            'status' => false,
        ]);

        // Create jenis kegiatan
        $jenisKegiatan = [
            'Ujian',
            'Libur',
            'Kegiatan Siswa',
            'Rapat Guru',
            'Pembagian Rapor',
        ];

        foreach ($jenisKegiatan as $kegiatan) {
            JenisKegiatan::create([
                'jeniskegiatan' => $kegiatan,
            ]);
        }

        // Create kelas
        $kelas = [
            'X IPA 1',
            'X IPA 2',
            'X IPS 1',
            'X IPS 2',
            'XI IPA 1',
            'XI IPA 2',
            'XI IPS 1',
            'XI IPS 2',
            'XII IPA 1',
            'XII IPA 2',
            'XII IPS 1',
            'XII IPS 2',
        ];

        foreach ($kelas as $nama) {
            Kelas::create([
                'nama' => $nama,
            ]);
        }

        // Create kategori pelajaran
        $kategori = ['Umum', 'Diniyyah', 'IT', 'Tahfidz', 'Eskul'];
        
        foreach ($kategori as $kat) {
            KategoriPelajaran::create([
                'kategori' => $kat,
            ]);
        }

        // Create mata pelajaran
      $mataPelajaran = [
    ['kode' => 'MAT', 'nama' => 'Matematika', 'id_kategori' => 1],
    ['kode' => 'BIN', 'nama' => 'Bahasa Indonesia', 'id_kategori' => 1],
    ['kode' => 'BIG', 'nama' => 'Bahasa Inggris', 'id_kategori' => 1],
    ['kode' => 'FIS', 'nama' => 'Fisika', 'id_kategori' => 1],
    ['kode' => 'KIM', 'nama' => 'Kimia', 'id_kategori' => 1],
    ['kode' => 'BIO', 'nama' => 'Biologi', 'id_kategori' => 1],
    ['kode' => 'SEJ', 'nama' => 'Sejarah', 'id_kategori' => 1],
    ['kode' => 'GEO', 'nama' => 'Geografi', 'id_kategori' => 1], 
    ['kode' => 'EKO', 'nama' => 'Ekonomi', 'id_kategori' => 1],
    ['kode' => 'SOS', 'nama' => 'Sosiologi', 'id_kategori' => 1],

    ['kode' => 'AQD', 'nama' => 'Aqidah', 'id_kategori' => 2],
    ['kode' => 'AKH', 'nama' => 'Akhlak', 'id_kategori' => 2],
    ['kode' => 'FIQ', 'nama' => 'Fiqih', 'id_kategori' => 2],
    ['kode' => 'HAD', 'nama' => 'Hadits', 'id_kategori' => 2],
    ['kode' => 'QUR', 'nama' => 'Al-Quran', 'id_kategori' => 2],

    ['kode' => 'PRO', 'nama' => 'Pemrograman', 'id_kategori' => 3],
    ['kode' => 'JAR', 'nama' => 'Jaringan', 'id_kategori' => 3],
    ['kode' => 'DES', 'nama' => 'Desain Grafis', 'id_kategori' => 3],

    ['kode' => 'TAH', 'nama' => 'Tahfidz', 'id_kategori' => 4],

    ['kode' => 'FUT', 'nama' => 'Futsal', 'id_kategori' => 5],
    ['kode' => 'PMA', 'nama' => 'Pramuka', 'id_kategori' => 5],
    ['kode' => 'MUS', 'nama' => 'Musik', 'id_kategori' => 5],
];



        foreach ($mataPelajaran as $mapel) {
            MataPelajaran::create($mapel);
        }
    }
}