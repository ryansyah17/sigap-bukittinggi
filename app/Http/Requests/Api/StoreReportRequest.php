<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('kota')) {
            $this->merge([
                'kota' => strtolower(trim($this->kota)),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'tipe'          => [
                'required',
                'in:kebakaran,banjir,longsor,gempa,kecelakaan,medis,lainnya',
            ],
            'deskripsi'     => ['required', 'string', 'min:10', 'max:1000'],
            'lat'           => ['required', 'numeric', 'between:-90,90'],
            'lng'           => ['required', 'numeric', 'between:-180,180'],
            'alamat_detail' => ['nullable', 'string', 'max:255'],
            'kota'          => ['nullable', 'in:bukittinggi,agam,padang_panjang'],
            'foto'          => ['nullable', 'array', 'max:3'],
            'foto.*'        => [
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120', // 5MB per foto
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tipe.required'      => 'Tipe laporan wajib dipilih.',
            'tipe.in'            => 'Tipe laporan tidak valid.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.min'      => 'Deskripsi minimal 10 karakter.',
            'lat.required'       => 'Lokasi (lat) wajib diisi.',
            'lng.required'       => 'Lokasi (lng) wajib diisi.',
            'foto.max'           => 'Maksimal 3 foto.',
            'foto.*.image'       => 'File harus berupa gambar.',
            'foto.*.mimes'       => 'Format foto harus jpg, jpeg, atau png.',
            'foto.*.max'         => 'Ukuran foto maksimal 5MB.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi gagal.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}