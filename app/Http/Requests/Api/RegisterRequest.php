<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nik'       => [
                'required',
                'string',
                'size:16',
                'unique:users,nik',
                'regex:/^[0-9]+$/',
            ],
            'nama'      => ['required', 'string', 'min:3', 'max:100'],
            'nomor_hp'  => [
                'required',
                'string',
                'min:10',
                'max:15',
                'unique:users,nomor_hp',
                'regex:/^(\+62|62|0)[0-9]{8,13}$/',
            ],
            'password'  => ['required', 'string', 'min:6', 'confirmed'],
            'alamat'    => ['nullable', 'string', 'max:255'],
            'rt'        => ['nullable', 'string', 'max:5'],
            'rw'        => ['nullable', 'string', 'max:5'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kota'      => ['nullable', 'in:bukittinggi,agam,padang_panjang'],
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required'      => 'NIK wajib diisi.',
            'nik.size'          => 'NIK harus 16 digit.',
            'nik.unique'        => 'NIK sudah terdaftar.',
            'nik.regex'         => 'NIK hanya boleh angka.',
            'nama.required'     => 'Nama wajib diisi.',
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'nomor_hp.unique'   => 'Nomor HP sudah terdaftar.',
            'nomor_hp.regex'    => 'Format nomor HP tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
            'kota.in'           => 'Kota tidak valid.',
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