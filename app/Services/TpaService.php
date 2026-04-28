<?php

namespace App\Services;

use App\Models\Mahasiswa;
use App\Models\MahasiswaSeleksi;
use App\Models\TpaAttempt;
use App\Models\TpaSetting;
use App\Models\TpaSoal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TpaService
{
    public function querySoal(): Builder
    {
        return TpaSoal::query()
            ->select(['id', 'bobot', 'soal', 'jawaban', 'jml_benar', 'jml_salah', 'aktif', 'created_at']);
    }

    public function queryAttempt(): Builder
    {
        return TpaAttempt::query()
            ->with(['mahasiswa:id,no_peserta,nama_lengkap,email'])
            ->select(['id', 'mahasiswa_id', 'jml_benar', 'nilai', 'nilai_bobot',
                'tgl_mulai', 'tgl_selesai', 'tahun_ajaran', 'selesai']);
    }

    /**
     * Generate paket soal random untuk camaba sesuai jumlah soal di setting.
     */
    public function generateSoalUntuk(Mahasiswa $mhs): TpaAttempt
    {
        return DB::transaction(function () use ($mhs) {
            $setting = TpaSetting::current();
            $soalIds = TpaSoal::query()
                ->where('aktif', true)
                ->inRandomOrder()
                ->limit($setting->jumlah_soal)
                ->pluck('id')
                ->all();

            return TpaAttempt::create([
                'mahasiswa_id' => $mhs->id,
                'soal_ids' => $soalIds,
                'jawaban' => [],
                'tgl_mulai' => now(),
                'tahun_ajaran' => $mhs->tahun_ajaran,
                'selesai' => false,
            ]);
        });
    }

    /**
     * Hitung & simpan nilai dari peta jawaban.
     *
     * @param  array<int|string, string>  $jawaban  ['id_soal' => 'A']
     */
    public function selesaikan(TpaAttempt $attempt, array $jawaban): TpaAttempt
    {
        return DB::transaction(function () use ($attempt, $jawaban) {
            $soalMap = TpaSoal::query()
                ->whereIn('id', $attempt->soal_ids)
                ->get(['id', 'bobot', 'jawaban'])
                ->keyBy('id');

            $jmlBenar = 0;
            $totalBobot = 0;
            $bobotBenar = 0;

            foreach ($attempt->soal_ids as $soalId) {
                $soal = $soalMap->get($soalId);
                if (! $soal) {
                    continue;
                }
                $totalBobot += $soal->bobot;
                $jawabanCamaba = $jawaban[(string) $soalId] ?? $jawaban[(int) $soalId] ?? null;
                if ($jawabanCamaba && strtoupper($jawabanCamaba) === strtoupper($soal->jawaban)) {
                    $jmlBenar++;
                    $bobotBenar += $soal->bobot;
                }
            }

            $jumlahSoal = count($attempt->soal_ids);
            $attempt->update([
                'jawaban' => $jawaban,
                'jml_benar' => $jmlBenar,
                'nilai' => $jumlahSoal > 0 ? round(($jmlBenar / $jumlahSoal) * 100, 2) : 0,
                'nilai_bobot' => $totalBobot > 0 ? round(($bobotBenar / $totalBobot) * 100, 2) : 0,
                'tgl_selesai' => now(),
                'selesai' => true,
            ]);

            MahasiswaSeleksi::updateOrCreate(
                ['mahasiswa_id' => $attempt->mahasiswa_id],
                ['tes_tpa' => true]
            );

            return $attempt->refresh();
        });
    }

    public function toggleAktif(TpaSoal $soal): TpaSoal
    {
        $soal->aktif = ! $soal->aktif;
        $soal->save();

        return $soal;
    }

    /**
     * Cari attempt aktif (belum selesai) untuk camaba; null jika tidak ada.
     */
    public function attemptBerjalan(Mahasiswa $mhs): ?TpaAttempt
    {
        return TpaAttempt::query()
            ->where('mahasiswa_id', $mhs->id)
            ->where('selesai', false)
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Cari attempt terakhir (boleh selesai/belum) untuk camaba.
     */
    public function attemptTerakhir(Mahasiswa $mhs): ?TpaAttempt
    {
        return TpaAttempt::query()
            ->where('mahasiswa_id', $mhs->id)
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Sisa waktu attempt dalam detik. Negatif berarti sudah lewat batas.
     */
    public function sisaWaktuDetik(TpaAttempt $attempt, TpaSetting $setting): int
    {
        if (! $attempt->tgl_mulai) {
            return $setting->durasi_menit * 60;
        }
        $deadline = $attempt->tgl_mulai->copy()->addMinutes($setting->durasi_menit);

        return (int) now()->diffInSeconds($deadline, false);
    }

    /**
     * Simpan jawaban parsial tanpa menutup attempt (auto-save).
     *
     * @param  array<int|string, string>  $jawaban
     */
    public function simpanJawabanParsial(TpaAttempt $attempt, array $jawaban): void
    {
        $attempt->update(['jawaban' => $jawaban]);
    }
}
