<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKurikulumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_tahunajaran' => 'required|exists:tahun_ajaran,id',
            'id_kelas' => 'required|exists:kelas,id',
            'id_mapel' => 'required|exists:mata_pelajaran,id',
            'totaljam' => 'required|integer|min:1|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'id_tahunajaran.required' => 'Tahun ajaran harus dipilih.',
            'id_tahunajaran.exists' => 'Tahun ajaran yang dipilih tidak valid.',
            'id_kelas.required' => 'Kelas harus dipilih.',
            'id_kelas.exists' => 'Kelas yang dipilih tidak valid.',
            'id_mapel.required' => 'Mata pelajaran harus dipilih.',
            'id_mapel.exists' => 'Mata pelajaran yang dipilih tidak valid.',
            'totaljam.required' => 'Total jam harus diisi.',
            'totaljam.integer' => 'Total jam harus berupa angka.',
            'totaljam.min' => 'Total jam minimal 1 jam.',
            'totaljam.max' => 'Total jam maksimal 20 jam.',
        ];
    }
}