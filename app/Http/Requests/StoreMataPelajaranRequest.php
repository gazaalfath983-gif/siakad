<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMataPelajaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode' => 'required|string|max:10|unique:mata_pelajaran,kode',
            'nama' => 'required|string|max:255',
            'id_kategori' => 'required|exists:kategori_pelajaran,id',
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode mata pelajaran harus diisi.',
            'kode.string' => 'Kode mata pelajaran harus berupa teks.',
            'kode.max' => 'Kode mata pelajaran maksimal 10 karakter.',
            'kode.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama.required' => 'Nama mata pelajaran harus diisi.',
            'nama.string' => 'Nama mata pelajaran harus berupa teks.',
            'nama.max' => 'Nama mata pelajaran maksimal 255 karakter.',
            'id_kategori.required' => 'Kategori harus dipilih.',
            'id_kategori.exists' => 'Kategori yang dipilih tidak valid.',
        ];
    }
}