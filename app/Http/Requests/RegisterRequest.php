<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'nim_nip' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/', 'unique:users,nim_nip'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'nim_nip' => 'NIM',
            'password' => 'kata sandi',
        ];
    }

    public function messages(): array
    {
        return [
            'nim_nip.regex' => 'NIM hanya boleh berisi angka.',
            'nim_nip.unique' => 'NIM sudah terdaftar.',
            'email.unique' => 'Email sudah terdaftar.',
        ];
    }
}
