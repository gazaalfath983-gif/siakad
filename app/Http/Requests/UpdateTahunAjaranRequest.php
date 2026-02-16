<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTahunAjaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tahunajaran' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tahun_ajaran')->ignore($this->tahun_ajaran)
            ],
            'status' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'tahunajaran.required' => 'Tahun ajaran harus diisi.',
            'tahunajaran.string' => 'Tahun ajaran harus berupa teks.',
            'tahunajaran.max' => 'Tahun ajaran maksimal 255 karakter.',
            'tahunajaran.unique' => 'Tahun ajaran sudah digunakan.',
            'status.boolean' => 'Status harus berupa true atau false.',
        ];
    }
}