<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProgramStudiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'prodi.create' : 'prodi.update') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kode_dikti' => ['nullable', 'string', 'max:10'],
            'fakultas_id' => ['nullable', 'integer', 'exists:fakultas,id'],
            'jenjang_studi_id' => ['nullable', 'integer', 'exists:jenjang_studis,id'],
            'nama' => ['required', 'string', 'max:150'],
            'singkatan' => ['nullable', 'string', 'max:150'],
            'urutan' => ['nullable', 'string', 'max:5'],
            'biaya_pendaftaran' => ['nullable', 'integer', 'min:0'],
            'biaya_pra_akademik' => ['nullable', 'integer', 'min:0'],
            'biaya_spp' => ['nullable', 'integer', 'min:0'],
            'biaya_sks' => ['nullable', 'integer', 'min:0'],
            'biaya_seragam' => ['nullable', 'integer', 'min:0'],
            'biaya_registrasi_krs' => ['nullable', 'integer', 'min:0'],
            'jml_sks' => ['nullable', 'integer', 'min:0', 'max:300'],
            'krs_paket' => ['boolean'],
            'aktif' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'aktif' => $this->boolean('aktif', true),
            'krs_paket' => $this->boolean('krs_paket'),
        ]);
    }
}
