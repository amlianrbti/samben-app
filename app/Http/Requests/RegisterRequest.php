<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class RegisterRequest extends FormRequest
{
    protected function prepareForValidation(): void
        {
            $this->merge(['no_wa' => User::normalizeWa($this->input('no_wa'))]);
        }

    public function rules(): array
    {
        return [
            'nama'     => ['required', 'string', 'max:100'],
            'no_wa'    => ['required', 'regex:/^628\d{8,11}$/', 'unique:users,no_wa'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role'     => ['required', 'in:pencari,pemilik'],
        ];
    }

    public function messages(): array
    {
        return [
            'no_wa.regex'   => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
            'no_wa.unique'  => 'Nomor ini sudah terdaftar. Silakan masuk.',
            'password.min'  => 'Kata sandi minimal 6 karakter.',
        ];
    }
}