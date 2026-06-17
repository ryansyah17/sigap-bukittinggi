<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('officer')->check();
    }

    public function rules(): array
    {
        return [
            'status'           => [
                'required',
                'in:diverifikasi,diproses,selesai,ditolak',
            ],
            'catatan_petugas'  => ['nullable', 'string', 'max:500'],
        ];
    }
}