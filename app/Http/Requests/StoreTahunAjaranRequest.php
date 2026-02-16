<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTahunAjaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tahunajaran' => 'required|string|max:255',
            'status' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'tahunajaran.required' => 'Tahun ajaran harus diisi.',
            'tahunajaran.string' => 'Tahun ajaran harus berupa teks.',
            'tahunajaran.max' => 'Tahun ajaran maksimal 255 karakter.',
            'status.boolean' => 'Status harus berupa true atau false.',
        ];
    }
}