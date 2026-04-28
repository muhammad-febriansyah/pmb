<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'mahasiswa_id',
    'isi_formulir', 'tes_tpa', 'input_raport', 'jadwal_wawancara',
    'isi_berkas', 'verifikasi_berkas', 'bayar_daftarulang',
    'daftar_ulang', 'ambil_data_siska',
    'tgl_isi_formulir', 'tgl_isi_berkas', 'batas_bayar_daftarulang',
    'tgl_konfirmasi_daftar_ulang', 'daftar_ulang_tgl', 'tgl_verifikasi_berkas',
    'status_seleksi', 'prodi_lulus_id', 'tgl_input_seleksi',
    'user_input_seleksi_id', 'user_konfirmasi_daftar_ulang_id',
    'user_konfirmasi_verifikasi_berkas_id',
])]
class MahasiswaSeleksi extends Model
{
    protected $table = 'mahasiswa_seleksi';

    protected function casts(): array
    {
        return [
            'isi_formulir' => 'boolean',
            'tes_tpa' => 'boolean',
            'input_raport' => 'boolean',
            'jadwal_wawancara' => 'boolean',
            'isi_berkas' => 'boolean',
            'verifikasi_berkas' => 'boolean',
            'bayar_daftarulang' => 'boolean',
            'daftar_ulang' => 'boolean',
            'ambil_data_siska' => 'boolean',
            'tgl_isi_formulir' => 'date',
            'tgl_isi_berkas' => 'date',
            'batas_bayar_daftarulang' => 'datetime',
            'tgl_konfirmasi_daftar_ulang' => 'date',
            'daftar_ulang_tgl' => 'date',
            'tgl_verifikasi_berkas' => 'date',
            'tgl_input_seleksi' => 'datetime',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function prodiLulus(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'prodi_lulus_id');
    }

    public function userInputSeleksi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_input_seleksi_id');
    }
}
