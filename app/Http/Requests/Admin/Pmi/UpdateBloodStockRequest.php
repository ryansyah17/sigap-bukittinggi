<?php

namespace App\Http\Requests\Admin\Pmi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateBloodStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('officer')->check();
    }

    public function rules(): array
    {
        return [
            'jumlah_kantong' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function messages(): array
    {
        return [
            'jumlah_kantong.required' => 'Jumlah kantong wajib diisi.',
            'jumlah_kantong.integer'  => 'Jumlah kantong harus angka.',
            'jumlah_kantong.min'      => 'Jumlah kantong tidak boleh negatif.',
        ];
    }
}