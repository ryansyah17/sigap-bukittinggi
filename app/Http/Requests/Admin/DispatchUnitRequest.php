<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class DispatchUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('officer')->check();
    }

    public function rules(): array
    {
        return [
            'unit_type' => [
                'required',
                'in:App\Models\AmbulanceUnit,App\Models\FireUnit',
            ],
            'unit_id'   => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'unit_type.required' => 'Tipe unit wajib dipilih.',
            'unit_id.required'   => 'Unit wajib dipilih.',
        ];
    }
}