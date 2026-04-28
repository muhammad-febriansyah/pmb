<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class WilayahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'wilayah.create' : 'wilayah.update') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'level' => ['required', 'integer', 'in:1,2,3,4'],
            'dikti_code' => ['nullable', 'string', 'max:8'],
            'induk_dikti_code' => ['nullable', 'string', 'max:8', 'exists:wilayahs,dikti_code'],
            'kode_bps' => ['nullable', 'string', 'max:7'],
            'kode_dagri' => ['nullable', 'string', 'max:7'],
        ];
    }
}
