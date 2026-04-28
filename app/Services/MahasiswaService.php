<?php

namespace App\Services;

use App\Models\Mahasiswa;
use App\Models\MahasiswaAlamat;
use App\Models\MahasiswaKeuangan;
use App\Models\MahasiswaPendidikan;
use App\Models\MahasiswaPilihanProdi;
use App\Models\MahasiswaSeleksi;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaService
{
    public function query(): Builder
    {
        return Mahasiswa::query()
            ->with([
                'jenjangStudi:id,nama,singkatan',
                'jalurPendaftaran:id,nama',
                'seleksi:id,mahasiswa_id,status_seleksi,verifikasi_berkas,daftar_ulang,prodi_lulus_id',
                'seleksi.prodiLulus:id,nama,singkatan',
                'pilihanProdi.programStudi:id,nama,singkatan',
            ])
            ->select([
                'id', 'no_peserta', 'nim', 'nama_lengkap', 'email',
                'jenkel', 'jenjang_studi_id', 'jalur_pendaftaran_id',
                'gelombang_daftar', 'tahun_ajaran', 'tgl_daftar', 'block', 'created_at',
            ]);
    }

    /**
     * Update flag verifikasi berkas oleh petugas.
     */
    public function verifikasiBerkas(Mahasiswa $mhs, int $userId, bool $approved): void
    {
        DB::transaction(function () use ($mhs, $userId, $approved) {
            $seleksi = MahasiswaSeleksi::firstOrNew(['mahasiswa_id' => $mhs->id]);
            $seleksi->verifikasi_berkas = $approved;
            $seleksi->tgl_verifikasi_berkas = $approved ? now()->toDateString() : null;
            $seleksi->user_konfirmasi_verifikasi_berkas_id = $approved ? $userId : null;
            $seleksi->save();
        });
    }

    /**
     * Input hasil seleksi (lulus/tidak + prodi) oleh petugas.
     */
    public function inputSeleksi(Mahasiswa $mhs, int $userId, string $status, ?int $prodiLulusId): void
    {
        DB::transaction(function () use ($mhs, $userId, $status, $prodiLulusId) {
            $seleksi = MahasiswaSeleksi::firstOrNew(['mahasiswa_id' => $mhs->id]);
            $seleksi->status_seleksi = $status;
            $seleksi->prodi_lulus_id = $prodiLulusId;
            $seleksi->tgl_input_seleksi = now();
            $seleksi->user_input_seleksi_id = $userId;
            $seleksi->save();
        });
    }

    /**
     * Konfirmasi pembayaran/daftar ulang mahasiswa.
     */
    public function confirmDaftarUlang(Mahasiswa $mhs, int $userId, bool $status): void
    {
        DB::transaction(function () use ($mhs, $userId, $status) {
            $seleksi = MahasiswaSeleksi::firstOrNew(['mahasiswa_id' => $mhs->id]);
            $seleksi->daftar_ulang = $status;
            $seleksi->bayar_daftarulang = $status;
            $seleksi->daftar_ulang_tgl = $status ? now()->toDateString() : null;
            $seleksi->tgl_konfirmasi_daftar_ulang = $status ? now()->toDateString() : null;
            $seleksi->user_konfirmasi_daftar_ulang_id = $status ? $userId : null;
            $seleksi->save();
        });
    }

    /**
     * Generate VA + kode unik untuk daftar ulang. Idempoten: kalau sudah ada, return existing.
     * Set juga batas bayar (default +7 hari dari sekarang) bila belum di-set.
     */
    public function generateVADaftarUlang(Mahasiswa $mhs, ?int $batasHari = null): MahasiswaKeuangan
    {
        $batasHari ??= (int) Setting::getValue('du_batas_hari', 7);

        return DB::transaction(function () use ($mhs, $batasHari) {
            $keuangan = MahasiswaKeuangan::firstOrNew(['mahasiswa_id' => $mhs->id]);
            if (empty($keuangan->va)) {
                $keuangan->va = $this->generateUniqueVa($mhs);
                $keuangan->kode_unik = (string) random_int(100, 999);
            }
            $keuangan->save();

            if ($batasHari !== null) {
                $seleksi = MahasiswaSeleksi::firstOrNew(['mahasiswa_id' => $mhs->id]);
                if (! $seleksi->batas_bayar_daftarulang) {
                    $seleksi->batas_bayar_daftarulang = now()->addDays($batasHari);
                    $seleksi->save();
                }
            }

            return $keuangan->refresh();
        });
    }

    private function generateUniqueVa(Mahasiswa $mhs): string
    {
        // Format VA: prefix bank (5 digit) + tahun_ajaran (4 digit) + ID mhs zero-padded (5 digit)
        $prefix = '88810';
        $tahun = (string) ($mhs->tahun_ajaran ?? date('Y'));
        $id = str_pad((string) $mhs->id, 5, '0', STR_PAD_LEFT);

        return $prefix.$tahun.$id;
    }

    public function toggleBlock(Mahasiswa $mhs): Mahasiswa
    {
        $mhs->block = ! $mhs->block;
        $mhs->save();

        return $mhs;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createWithRelations(array $data): Mahasiswa
    {
        return DB::transaction(function () use ($data) {
            $mhs = Mahasiswa::create($this->extractMahasiswa($data));
            $this->saveRelations($mhs, $data);

            return $mhs;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateWithRelations(Mahasiswa $mhs, array $data): Mahasiswa
    {
        return DB::transaction(function () use ($mhs, $data) {
            $mhs->update($this->extractMahasiswa($data, isUpdate: true));
            $this->saveRelations($mhs, $data);

            return $mhs->refresh();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function extractMahasiswa(array $data, bool $isUpdate = false): array
    {
        $fields = [
            'no_peserta', 'nim', 'nik', 'kip', 'nisn',
            'email', 'nama_lengkap', 'jenkel', 'telp', 'no_wa',
            'tempat_lahir', 'tanggal_lahir', 'tinggi', 'berat', 'foto', 'hobi',
            'agama_id', 'darah_id', 'status_nikah_id', 'warga_negara_id',
            'jenjang_studi_id', 'jalur_pendaftaran_id',
            'gelombang_daftar', 'tahun_ajaran', 'tgl_daftar', 'block',
        ];

        $row = array_intersect_key($data, array_flip($fields));

        if (! empty($data['password'])) {
            $row['password'] = Hash::make($data['password']);
        } elseif (! $isUpdate) {
            $row['password'] = Hash::make(\Illuminate\Support\Str::random(12));
        }

        $row['tgl_daftar'] ??= now();

        return $row;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function saveRelations(Mahasiswa $mhs, array $data): void
    {
        MahasiswaAlamat::updateOrCreate(
            ['mahasiswa_id' => $mhs->id],
            $this->extract($data, ['alamat_asal', 'alamat_asal_kota_id', 'alamat_asal_kelurahan',
                'alamat_asal_kodepos', 'alamat_sekarang', 'alamat_sekarang_kota_id', 'domisili'])
        );

        MahasiswaPendidikan::updateOrCreate(
            ['mahasiswa_id' => $mhs->id],
            $this->extract($data, ['jenjang_pendidikan_id', 'smta_id', 'jurusan_smta_id',
                'alamat_sekolah_kota_id', 'alamat_sekolah', 'alamat_sekolah_kelurahan',
                'jurusan_pasca', 'raport_matematika', 'raport_indonesia', 'raport_inggris', 'tahun_lulus'])
        );

        MahasiswaKeuangan::updateOrCreate(
            ['mahasiswa_id' => $mhs->id],
            $this->extract($data, ['va', 'kode_unik', 'kode_refferal', 'kode_registrasi',
                'sumber_dana_id', 'biaya_kuliah', 'no_askes', 'keinginan', 'ukuran_jas', 'info_mengetahui'])
        );

        $mhs->orangtua()->delete();
        foreach (($data['orangtua'] ?? []) as $peran => $row) {
            if (empty($row['nama'])) {
                continue;
            }
            $mhs->orangtua()->create(array_merge($row, ['peran' => $peran]));
        }

        $mhs->pilihanProdi()->delete();
        foreach (($data['pilihan_prodi'] ?? []) as $urutan => $prodiId) {
            if (! $prodiId) {
                continue;
            }
            MahasiswaPilihanProdi::create([
                'mahasiswa_id' => $mhs->id,
                'urutan' => (int) $urutan,
                'program_studi_id' => (int) $prodiId,
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $keys
     * @return array<string, mixed>
     */
    private function extract(array $data, array $keys): array
    {
        return array_intersect_key($data, array_flip($keys));
    }
}
