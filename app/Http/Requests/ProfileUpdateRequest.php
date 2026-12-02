<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama'             => ['required', 'string', 'max:100'],
            'usia'             => ['nullable', 'integer', 'between:14,80'],
            'jenis_kelamin'    => ['nullable', 'in:L,P'],
            'alamat'           => ['nullable', 'string', 'max:255'],
            'kontak_pemulihan' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'usia.between'  => 'Usia harus antara 14 dan 80 tahun.',
        ];
    }
}
