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
            'lokasi' => ['required', 'string', 'max:150'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:10000'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in([Facility::STATUS_AKTIF, Facility::STATUS_NONAKTIF])],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.unique' => 'Nama ruangan sudah dipakai.',
            'kapasitas.min' => 'Kapasitas harus lebih dari 0.',
        ];
    }
}
