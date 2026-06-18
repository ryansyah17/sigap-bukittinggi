<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BloodRequestStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nama_pasien'    => ['required', 'string', 'max:100'],
            'golongan'       => ['required', 'in:A,B,AB,O'],
            'rhesus'         => ['required', 'in:+,-'],
            'jumlah_kantong' => ['required', 'integer', 'min:1', 'max:99'],
            'rs_tujuan'      => ['required', 'string', 'max:100'],
            'alasan'         => ['nullable', 'string', 'max:500'],
            'urgency'        => ['nullable', 'in:normal,mendesak,kritis'],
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