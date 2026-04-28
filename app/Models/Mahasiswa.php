<?php

namespace App\Models;

use App\Models\Master\Agama;
use App\Models\Master\Darah;
use App\Models\Master\StatusNikah;
use App\Models\Master\WargaNegara;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'legacy_id', 'no_peserta', 'nim', 'nik', 'kip', 'nisn',
    'email', 'password', 'forget_key',
    'nama_lengkap', 'jenkel', 'telp', 'no_wa',
    'tempat_lahir', 'tanggal_lahir', 'tinggi', 'berat', 'foto', 'hobi',
    'agama_id', 'darah_id', 'status_nikah_id', 'warga_negara_id',
    'jenjang_studi_id', 'jalur_pendaftaran_id',
    'gelombang_daftar', 'tahun_ajaran', 'tgl_daftar',
    'block', 'user_konfirmasi_akun_id', 'tgl_konfirmasi_akun',
])]
#[Hidden(['password', 'remember_token', 'forget_key'])]
class Mahasiswa extends Authenticatable
{
    use Notifiable;

    protected $table = 'mahasiswa';

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tgl_daftar' => 'datetime',
            'tgl_konfirmasi_akun' => 'datetime',
            'block' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function agama(): BelongsTo
    {
        return $this->belongsTo(Agama::class);
    }

    public function darah(): BelongsTo
    {
        return $this->belongsTo(Darah::class);
    }

    public function statusNikah(): BelongsTo
    {
        return $this->belongsTo(StatusNikah::class);
    }

    public function wargaNegara(): BelongsTo
    {
        return $this->belongsTo(WargaNegara::class);
    }

    public function jenjangStudi(): BelongsTo
    {
        return $this->belongsTo(JenjangStudi::class);
    }

    public function jalurPendaftaran(): BelongsTo
    {
        return $this->belongsTo(JalurPendaftaran::class);
    }

    public function userKonfirmasiAkun(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_konfirmasi_akun_id');
    }

    public function alamat(): HasOne
    {
        return $this->hasOne(MahasiswaAlamat::class);
    }

    public function pendidikan(): HasOne
    {
        return $this->hasOne(MahasiswaPendidikan::class);
    }

    public function seleksi(): HasOne
    {
        return $this->hasOne(MahasiswaSeleksi::class);
    }

    public function keuangan(): HasOne
    {
        return $this->hasOne(MahasiswaKeuangan::class);
    }

    public function orangtua(): HasMany
    {
        return $this->hasMany(MahasiswaOrangtua::class);
    }

    public function pilihanProdi(): HasMany
    {
        return $this->hasMany(MahasiswaPilihanProdi::class)->orderBy('urutan');
    }
}
