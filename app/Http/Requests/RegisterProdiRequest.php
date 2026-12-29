<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterProdiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('kode_prodi')) {
            $this->merge([
                'kode_prodi' => strtoupper(trim((string) $this->input('kode_prodi'))),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'nama_prodi' => ['required', 'string', 'max:120'],
            'fakultas' => ['required', 'string', 'max:120'],
            'kode_prodi' => ['required', 'string', 'max:20', 'unique:prodis,kode'],
            'name' => ['required', 'string', 'max:100'],
            'nim_nip' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/', 'unique:users,nim_nip'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_prodi.required' => 'Nama program studi wajib diisi.',
            'nama_prodi.max' => 'Nama program studi maksimal 120 karakter.',
            'fakultas.required' => 'Nama fakultas wajib diisi.',
            'fakultas.max' => 'Nama fakultas maksimal 120 karakter.',
            'kode_prodi.required' => 'Kode program studi wajib diisi.',
            'kode_prodi.max' => 'Kode program studi maksimal 20 karakter.',
            'kode_prodi.unique' => 'Kode program studi sudah terdaftar.',
            'name.required' => 'Nama lengkap admin wajib diisi.',
            'name.max' => 'Nama lengkap admin maksimal 100 karakter.',
            'nim_nip.required' => 'NIP/ID admin wajib diisi.',
            'nim_nip.max' => 'NIP/ID admin maksimal 30 karakter.',
            'nim_nip.regex' => 'Format NIM/NIP hanya boleh berisi angka.',
            'nim_nip.unique' => 'NIP/ID admin sudah terdaftar.',
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ];
    }
}
