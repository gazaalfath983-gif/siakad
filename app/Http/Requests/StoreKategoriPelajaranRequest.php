<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKategoriPelajaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // kalau pakai policy bisa diganti
    }

    public function rules(): array
    {
        return [
    'kategori' => 'required|string|max:100|unique:kategori_pelajaran,kategori',
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_pelajaran.required' => 'Nama kategori wajib diisi.',
            'kategori_pelajaran.unique'   => 'Kategori ini sudah ada.',
        ];
    }
}
