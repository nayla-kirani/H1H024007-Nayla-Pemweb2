<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMatakuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('matakuliah')->id;

        return [
            'kode' => ['sometimes', 'string', 'max:20', 'unique:matakuliahs,kode,' . $id],
            'nama' => ['sometimes', 'string', 'max:100'],
            'sks' => ['sometimes', 'integer', 'min:0', 'max:255'],
            'semester' => ['sometimes', 'integer', 'min:0', 'max:255'],
        ];
    }
}