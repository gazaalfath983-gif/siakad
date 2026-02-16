<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKalenderAkademikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_tahunajaran' => 'required|exists:tahun_ajaran,id',
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
            'id_kegiatan' => 'required|exists:jenis_kegiatan,id',
            'acara' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'id_tahunajaran.required' => 'Tahun ajaran harus dipilih.',
            'id_tahunajaran.exists' => 'Tahun ajaran yang dipilih tidak valid.',
            'tanggal_awal.required' => 'Tanggal awal harus diisi.',
            'tanggal_awal.date' => 'Tanggal awal harus berupa tanggal yang valid.',
            'tanggal_akhir.required' => 'Tanggal akhir harus diisi.',
            'tanggal_akhir.date' => 'Tanggal akhir harus berupa tanggal yang valid.',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir harus setelah atau sama dengan tanggal awal.',
            'id_kegiatan.required' => 'Jenis kegiatan harus dipilih.',
            'id_kegiatan.exists' => 'Jenis kegiatan yang dipilih tidak valid.',
            'acara.required' => 'Acara harus diisi.',
            'acara.string' => 'Acara harus berupa teks.',
            'acara.max' => 'Acara maksimal 255 karakter.',
        ];
    }
}