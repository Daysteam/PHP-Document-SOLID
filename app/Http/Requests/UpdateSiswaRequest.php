<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('put') ? 'required' : 'sometimes';

        return [
            'nama' => "$required|string|min:5|max:20",
            'kelas' => "$required|string|max:10",
            'jurusan' => "$required|string|max:10"
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi ketika menggunakan PUT.',
            'kelas.required' => 'Kelas wajib diisi ketika menggunakan PUT.',
            'jurusan.required' => 'Jurusan wajib diisi ketika menggunakan PUT.',
        ];
    }
}