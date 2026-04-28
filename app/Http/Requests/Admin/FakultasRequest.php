<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FakultasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'fakultas.create' : 'fakultas.update') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('fakulta')?->id ?? $this->route('fakultas')?->id;

        return [
            'kode' => ['nullable', 'string', 'max:5', Rule::unique('fakultas', 'kode')->ignore($id)],
            'nama' => ['required', 'string', 'max:100'],
            'aktif' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif', true)]);
    }
}
