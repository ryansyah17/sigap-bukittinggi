<?php

namespace App\Http\Requests\Admin\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateOfficerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('officer')->user()?->isSuperAdmin();
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'nama'      => ['required', 'string', 'min:3', 'max:100'],
            'email'     => ['required', 'email', "unique:officers,email,{$id}"],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
            'instansi'  => ['required', 'in:pmi,rs,puskesmas,damkar,bpbd,superadmin'],
            'jabatan'   => ['nullable', 'string', 'max:100'],
            'nomor_hp'  => ['nullable', 'string', 'max:15'],
            'unit_id'   => ['nullable', 'integer'],
            'unit_type' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}