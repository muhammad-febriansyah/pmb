<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'menu.create' : 'menu.update') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'group_id' => ['required', 'integer', 'exists:menu_groups,id'],
            'parent_id' => ['nullable', 'integer', 'exists:menus,id'],
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'route_name' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255'],
            'permission_name' => ['nullable', 'string', 'max:255', 'exists:permissions,name'],
            'position' => ['nullable', 'integer', 'min:0'],
            'target' => ['nullable', 'in:_self,_blank'],
            'active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'active' => $this->boolean('active', true),
            'parent_id' => $this->parent_id ?: null,
        ]);
    }
}
