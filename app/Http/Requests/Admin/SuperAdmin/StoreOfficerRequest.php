<?php

namespace App\Http\Requests\Admin\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreOfficerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('officer')->user()?->isSuperAdmin();
    }

    public function rules(): array
    {
        return [
            'nama'      => ['required', 'string', 'min:3', 'max:100'],
            'email'     => ['required', 'email', 'unique:officers,email'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
            'instansi'  => ['required', 'in:pmi,rs,puskesmas,damkar,bpbd,superadmin'],
            'jabatan'   => ['nullable', 'string', 'max:100'],
            'nomor_hp'  => ['nullable', 'string', 'max:15'],
            'unit_id'   => ['nullable', 'integer'],
            'unit_type' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'instansi.required' => 'Instansi wajib dipilih.',
        ];
    }
}