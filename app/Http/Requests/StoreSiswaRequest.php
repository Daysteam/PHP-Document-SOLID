<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSiswaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => 'required|string',
            'kelas' => 'required|string',
            'jurusan' => 'required|string'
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
