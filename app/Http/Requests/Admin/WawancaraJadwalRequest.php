<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class WawancaraJadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'wawancara.create' : 'wawancara.update') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'mahasiswa_id' => [$this->isMethod('post') ? 'required' : 'nullable', 'integer', 'exists:mahasiswa,id'],
            'jadwal_tanggal' => ['required', 'date'],
            'via' => ['required', 'string', 'in:ONLINE,OFFLINE'],
        ];
    }
}
