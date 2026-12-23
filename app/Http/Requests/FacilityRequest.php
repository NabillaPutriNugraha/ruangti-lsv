<?php

namespace App\Http\Requests;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validasi tambah & ubah ruangan (FR-03). */
class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $facility = $this->route('facility');

        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('facilities', 'nama')->ignore($facility)],
            'lokasi' => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:10000'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in([Facility::STATUS_AKTIF, Facility::STATUS_NONAKTIF])],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama ruangan wajib diisi.',
            'nama.max' => 'Nama ruangan maksimal 100 karakter.',
            'nama.unique' => 'Nama ruangan sudah dipakai.',
            'lokasi.required' => 'Lokasi ruangan wajib diisi.',
            'lokasi.max' => 'Lokasi ruangan maksimal 100 karakter.',
            'kapasitas.required' => 'Kapasitas ruangan wajib diisi.',
            'kapasitas.integer' => 'Kapasitas ruangan harus berupa angka.',
            'kapasitas.min' => 'Kapasitas ruangan harus minimal 1 orang.',
            'kapasitas.max' => 'Kapasitas ruangan maksimal 10.000 orang.',
            'deskripsi.max' => 'Deskripsi ruangan maksimal 2.000 karakter.',
            'status.required' => 'Status ruangan wajib dipilih.',
            'status.in' => 'Status ruangan harus bernilai aktif atau nonaktif.',
        ];
    }
}
