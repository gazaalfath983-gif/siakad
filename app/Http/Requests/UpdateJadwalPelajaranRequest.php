<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJadwalPelajaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'jamke' => 'required|integer|min:1|max:10',
            'jamawal' => 'required|date_format:H:i',
            'jamakhir' => 'required|date_format:H:i|after:jamawal',
            'id_mapel' => 'required|exists:mata_pelajaran,id',
            'id_kelas' => 'required|exists:kelas,id',
            'id_guru' => 'required|exists:users,id',
            'id_tahunajaran' => 'required|exists:tahun_ajaran,id',
        ];
    }

    public function messages(): array
    {
        return [
            'hari.required' => 'Hari harus dipilih.',
            'hari.in' => 'Hari yang dipilih tidak valid.',
            'jamke.required' => 'Jam ke harus diisi.',
            'jamke.integer' => 'Jam ke harus berupa angka.',
            'jamke.min' => 'Jam ke minimal 1.',
            'jamke.max' => 'Jam ke maksimal 10.',
            'jamawal.required' => 'Jam awal harus diisi.',
            'jamawal.date_format' => 'Format jam awal tidak valid.',
            'jamakhir.required' => 'Jam akhir harus diisi.',
            'jamakhir.date_format' => 'Format jam akhir tidak valid.',
            'jamakhir.after' => 'Jam akhir harus setelah jam awal.',
            'id_mapel.required' => 'Mata pelajaran harus dipilih.',
            'id_mapel.exists' => 'Mata pelajaran yang dipilih tidak valid.',
            'id_kelas.required' => 'Kelas harus dipilih.',
            'id_kelas.exists' => 'Kelas yang dipilih tidak valid.',
            'id_guru.required' => 'Guru harus dipilih.',
            'id_guru.exists' => 'Guru yang dipilih tidak valid.',
            'id_tahunajaran.required' => 'Tahun ajaran harus dipilih.',
            'id_tahunajaran.exists' => 'Tahun ajaran yang dipilih tidak valid.',
        ];
    }
}