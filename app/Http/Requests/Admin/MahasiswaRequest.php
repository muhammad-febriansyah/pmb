<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'mahasiswa.create' : 'mahasiswa.update') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('mahasiswa')?->id;
        $isCreate = $this->isMethod('post');

        return [
            // Identitas
            'no_peserta' => ['nullable', 'string', 'max:12', Rule::unique('mahasiswa', 'no_peserta')->ignore($id)],
            'nim' => ['nullable', 'string', 'max:20', Rule::unique('mahasiswa', 'nim')->ignore($id)],
            'nik' => ['nullable', 'string', 'max:25'],
            'kip' => ['nullable', 'string', 'max:25'],
            'nisn' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', Rule::unique('mahasiswa', 'email')->ignore($id)],
            'password' => [$isCreate ? 'required' : 'nullable', 'string', 'min:6', 'max:60'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jenkel' => ['nullable', 'in:L,P'],
            'telp' => ['nullable', 'string', 'max:16'],
            'no_wa' => ['nullable', 'string', 'max:16'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'tinggi' => ['nullable', 'string', 'max:5'],
            'berat' => ['nullable', 'string', 'max:5'],
            'hobi' => ['nullable', 'string', 'max:100'],
            'agama_id' => ['nullable', 'integer', 'exists:agamas,id'],
            'darah_id' => ['nullable', 'integer', 'exists:darahs,id'],
            'status_nikah_id' => ['nullable', 'integer', 'exists:status_nikahs,id'],
            'warga_negara_id' => ['nullable', 'integer', 'exists:warga_negaras,id'],
            'jenjang_studi_id' => ['nullable', 'integer', 'exists:jenjang_studis,id'],
            'jalur_pendaftaran_id' => ['nullable', 'integer', 'exists:jalur_pendaftarans,id'],
            'gelombang_daftar' => ['nullable', 'integer', 'min:1', 'max:99'],
            'tahun_ajaran' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'block' => ['boolean'],

            // Alamat
            'alamat_asal' => ['nullable', 'string', 'max:250'],
            'alamat_asal_kota_id' => ['nullable', 'integer', 'exists:wilayahs,id'],
            'alamat_asal_kelurahan' => ['nullable', 'string', 'max:100'],
            'alamat_asal_kodepos' => ['nullable', 'string', 'max:6'],
            'alamat_sekarang' => ['nullable', 'string', 'max:250'],
            'alamat_sekarang_kota_id' => ['nullable', 'integer', 'exists:wilayahs,id'],
            'domisili' => ['nullable', 'integer', 'in:1,2'],

            // Pendidikan
            'jenjang_pendidikan_id' => ['nullable', 'integer', 'exists:jenjang_pendidikans,id'],
            'smta_id' => ['nullable', 'integer', 'exists:smtas,id'],
            'jurusan_smta_id' => ['nullable', 'integer', 'exists:jurusan_smtas,id'],
            'alamat_sekolah_kota_id' => ['nullable', 'integer', 'exists:wilayahs,id'],
            'alamat_sekolah' => ['nullable', 'string', 'max:250'],
            'alamat_sekolah_kelurahan' => ['nullable', 'string', 'max:100'],
            'jurusan_pasca' => ['nullable', 'string', 'max:50'],
            'raport_matematika' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'raport_indonesia' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'raport_inggris' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tahun_lulus' => ['nullable', 'integer', 'min:1980', 'max:2100'],

            // Orangtua (nested - keys: ayah, ibu, wali)
            'orangtua' => ['nullable', 'array'],
            'orangtua.ayah.nama' => ['nullable', 'string', 'max:100'],
            'orangtua.ayah.status' => ['nullable', 'integer', 'in:1,2'],
            'orangtua.ayah.tanggal_wafat' => ['nullable', 'date'],
            'orangtua.ayah.pendidikan_id' => ['nullable', 'integer', 'exists:jenjang_pendidikans,id'],
            'orangtua.ayah.pekerjaan_id' => ['nullable', 'integer', 'exists:pekerjaans,id'],
            'orangtua.ayah.penghasilan_id' => ['nullable', 'integer', 'exists:penghasilans,id'],
            'orangtua.ayah.agama_id' => ['nullable', 'integer', 'exists:agamas,id'],
            'orangtua.ayah.alamat' => ['nullable', 'string', 'max:250'],
            'orangtua.ayah.kota_id' => ['nullable', 'integer', 'exists:wilayahs,id'],
            'orangtua.ayah.kelurahan' => ['nullable', 'string', 'max:100'],
            'orangtua.ayah.telp' => ['nullable', 'string', 'max:20'],
            'orangtua.ayah.tanggungan' => ['nullable', 'integer', 'min:0', 'max:99'],

            'orangtua.ibu.nama' => ['nullable', 'string', 'max:100'],
            'orangtua.ibu.status' => ['nullable', 'integer', 'in:1,2'],
            'orangtua.ibu.tanggal_wafat' => ['nullable', 'date'],
            'orangtua.ibu.pendidikan_id' => ['nullable', 'integer', 'exists:jenjang_pendidikans,id'],
            'orangtua.ibu.pekerjaan_id' => ['nullable', 'integer', 'exists:pekerjaans,id'],
            'orangtua.ibu.penghasilan_id' => ['nullable', 'integer', 'exists:penghasilans,id'],
            'orangtua.ibu.agama_id' => ['nullable', 'integer', 'exists:agamas,id'],
            'orangtua.ibu.alamat' => ['nullable', 'string', 'max:250'],
            'orangtua.ibu.kota_id' => ['nullable', 'integer', 'exists:wilayahs,id'],
            'orangtua.ibu.kelurahan' => ['nullable', 'string', 'max:100'],
            'orangtua.ibu.telp' => ['nullable', 'string', 'max:20'],

            'orangtua.wali.nama' => ['nullable', 'string', 'max:100'],
            'orangtua.wali.pendidikan_id' => ['nullable', 'integer', 'exists:jenjang_pendidikans,id'],
            'orangtua.wali.pekerjaan_id' => ['nullable', 'integer', 'exists:pekerjaans,id'],
            'orangtua.wali.penghasilan_id' => ['nullable', 'integer', 'exists:penghasilans,id'],
            'orangtua.wali.agama_id' => ['nullable', 'integer', 'exists:agamas,id'],
            'orangtua.wali.alamat' => ['nullable', 'string', 'max:250'],
            'orangtua.wali.kota_id' => ['nullable', 'integer', 'exists:wilayahs,id'],
            'orangtua.wali.kelurahan' => ['nullable', 'string', 'max:100'],
            'orangtua.wali.telp' => ['nullable', 'string', 'max:20'],

            // Pilihan prodi (keys: 1, 2)
            'pilihan_prodi' => ['nullable', 'array'],
            'pilihan_prodi.*' => ['nullable', 'integer', 'exists:program_studis,id'],

            // Keuangan
            'sumber_dana_id' => ['nullable', 'integer', 'exists:sumber_danas,id'],
            'biaya_kuliah' => ['nullable', 'integer', 'min:0', 'max:99'],
            'no_askes' => ['nullable', 'string', 'max:50'],
            'ukuran_jas' => ['nullable', 'string', 'max:5'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['block' => $this->boolean('block')]);
    }
}
