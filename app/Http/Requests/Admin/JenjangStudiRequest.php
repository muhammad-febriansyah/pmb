<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JenjangStudiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'jenjang.create' : 'jenjang.update') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('jenjang')?->id;

        return [
            'kode' => ['nullable', 'string', 'max:5', Rule::unique('jenjang_studis', 'kode')->ignore($id)],
            'singkatan' => ['nullable', 'string', 'max:5'],
            'nama' => ['required', 'string', 'max:50'],
            'aktif' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif', true)]);
    }
}
