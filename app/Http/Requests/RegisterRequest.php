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
            'prodi_id' => ['required', 'integer', 'exists:prodis,id'],
            'name' => ['required', 'string', 'max:100'],
            'nim_nip' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/', 'unique:users,nim_nip'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return [
            'prodi_id' => 'program studi',
            'name' => 'nama',
            'nim_nip' => 'NIM',
            'password' => 'kata sandi',
        ];
    }

    public function messages(): array
    {
        return [
            'prodi_id.required' => 'Program studi wajib dipilih.',
            'prodi_id.integer' => 'Program studi tidak valid.',
            'prodi_id.exists' => 'Program studi yang dipilih tidak ditemukan.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'nim_nip.required' => 'NIM/NIP wajib diisi.',
            'nim_nip.max' => 'NIM/NIP maksimal 30 karakter.',
            'nim_nip.regex' => 'Format NIM/NIP hanya boleh berisi angka.',
            'nim_nip.unique' => 'NIM sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ];
    }
}
