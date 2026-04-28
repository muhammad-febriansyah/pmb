<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class JalurPendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'jalur.create' : 'jalur.update') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'jenjang_studi_id' => ['nullable', 'integer', 'exists:jenjang_studis,id'],
            'nama' => ['required', 'string', 'max:100'],
            'subnama' => ['nullable', 'string', 'max:100'],
            'seo' => ['nullable', 'string', 'max:100'],
            'penjelasan' => ['nullable', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string'],
            'aktif' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif', true)]);
    }
}
