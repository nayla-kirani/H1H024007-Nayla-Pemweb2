<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMatakuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', 'unique:matakuliahs,kode'],
            'nama' => ['required', 'string', 'max:100'],
            'sks' => ['required', 'integer', 'min:0', 'max:255'],
            'semester' => ['required', 'integer', 'min:0', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.unique' => 'Kode mata kuliah sudah terdaftar',
            'kode.max' => 'Kode mata kuliah maksimal 20 karakter',
            'nama.max' => 'Nama mata kuliah maksimal 100 karakter',
        ];
    }
}