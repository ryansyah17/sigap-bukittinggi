<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nomor_hp'  => [
                'required',
                'string',
                'regex:/^(\+62|62|0)[0-9]{8,13}$/',
            ],
            'password'  => ['required', 'string'],
            'fcm_token' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'nomor_hp.regex'    => 'Format nomor HP tidak valid.',
            'password.required' => 'Password wajib diisi.',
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