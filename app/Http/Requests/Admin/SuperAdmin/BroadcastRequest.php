<?php

namespace App\Http\Requests\Admin\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class BroadcastRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('officer')->check();
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:100'],
            'pesan' => ['required', 'string', 'max:500'],
            'tipe'  => ['required', 'in:bencana,evakuasi,informasi,peringatan'],
            'area'  => ['required', 'in:bukittinggi,agam,padang_panjang,semua'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul wajib diisi.',
            'pesan.required' => 'Pesan wajib diisi.',
            'tipe.required'  => 'Tipe broadcast wajib dipilih.',
            'area.required'  => 'Area tujuan wajib dipilih.',
        ];
    }
}