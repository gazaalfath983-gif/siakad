<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKategoriPelajaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('kategori_pelajaran');

        return [
            'kategori.*' => 'required|string|max:100|unique:kategori_pelajarans,kategori,' . $id,
        ];
    }
    public function update(UpdateKategoriPelajaranRequest $request, KategoriPelajaran $kategoriPelajaran)
{
    $kategoriPelajaran->update($request->validated());

    return redirect()->route('kategori-pelajaran.index')
        ->with('success', 'Kategori pelajaran berhasil diperbarui.');
}

}
