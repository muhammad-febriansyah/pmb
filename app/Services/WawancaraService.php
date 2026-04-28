<?php

namespace App\Services;

use App\Models\Mahasiswa;
use App\Models\MahasiswaSeleksi;
use App\Models\Wawancara;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class WawancaraService
{
    public function query(): Builder
    {
        return Wawancara::query()
            ->with([
                'mahasiswa:id,no_peserta,nama_lengkap,email,tahun_ajaran,jenjang_studi_id,jalur_pendaftaran_id',
                'mahasiswa.jenjangStudi:id,singkatan',
                'mahasiswa.jalurPendaftaran:id,nama',
                'userPenilai:id,name',
            ])
            ->select(['id', 'mahasiswa_id', 'jadwal_tanggal', 'via',
                'tanggal_penilaian', 'selesai', 'nilai',
                'user_penilai_id', 'tahun_ajaran']);
    }

    public function jadwalkan(Mahasiswa $mhs, string $tanggal, string $via): Wawancara
    {
        return DB::transaction(function () use ($mhs, $tanggal, $via) {
            $wawancara = Wawancara::updateOrCreate(
                ['mahasiswa_id' => $mhs->id],
                [
                    'jadwal_tanggal' => $tanggal,
                    'via' => $via,
                    'tahun_ajaran' => $mhs->tahun_ajaran,
                ]
            );

            MahasiswaSeleksi::updateOrCreate(
                ['mahasiswa_id' => $mhs->id],
                ['jadwal_wawancara' => true]
            );

            return $wawancara;
        });
    }

    public function inputNilai(Wawancara $wawancara, int $nilai, ?string $catatan, int $userPenilaiId): Wawancara
    {
        $wawancara->update([
            'nilai' => $nilai,
            'catatan' => $catatan,
            'user_penilai_id' => $userPenilaiId,
            'tanggal_penilaian' => now()->toDateString(),
            'selesai' => true,
        ]);

        return $wawancara->refresh();
    }

    public function batalkan(Wawancara $wawancara): void
    {
        $wawancara->delete();
        MahasiswaSeleksi::where('mahasiswa_id', $wawancara->mahasiswa_id)
            ->update(['jadwal_wawancara' => false]);
    }
}
