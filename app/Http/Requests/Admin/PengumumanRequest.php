<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PengumumanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'pengumuman.create' : 'pengumuman.update') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('pengumuman')?->id;

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('pengumumans', 'slug')->ignore($id)],
            'content' => ['nullable', 'string'],
            'picture' => ['nullable', 'string', 'max:255'],
            'publish_date' => ['nullable', 'date'],
            'aktif' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'aktif' => $this->boolean('aktif', true),
            'slug' => $this->slug ?: Str::slug($this->judul),
        ]);
    }
}
