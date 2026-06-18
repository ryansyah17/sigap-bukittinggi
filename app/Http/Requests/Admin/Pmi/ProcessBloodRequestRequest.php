<?php

namespace App\Http\Requests\Admin\Pmi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ProcessBloodRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('officer')->check();
    }

    public function rules(): array
    {
        return [
            'catatan_pmi' => ['nullable', 'string', 'max:500'],
        ];
    }
}