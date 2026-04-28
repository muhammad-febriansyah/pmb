<?php

namespace App\Services;

use App\Models\Mahasiswa;
use App\Models\TpaAttempt;
use App\Models\User;
use App\Models\Wawancara;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StatistikService
{
    /**
     * @return array{
     *   total_mahasiswa: int,
     *   lulus: int,
     *   daftar_ulang: int,
     *   verifikasi_berkas: int,
     *   user_aktif: int
     * }
     */
    public function ringkasan(?int $tahunAjaran = null): array
    {
        $q = Mahasiswa::query();
        $qSeleksi = DB::table('mahasiswa_seleksi')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'mahasiswa_seleksi.mahasiswa_id');

        if ($tahunAjaran) {
            $q->where('tahun_ajaran', $tahunAjaran);
            $qSeleksi->where('mahasiswa.tahun_ajaran', $tahunAjaran);
        }

        return [
            'total_mahasiswa' => $q->count(),
            'lulus' => (clone $qSeleksi)->whereRaw('LOWER(mahasiswa_seleksi.status_seleksi) = ?', ['lulus'])->count(),
            'daftar_ulang' => (clone $qSeleksi)->where('mahasiswa_seleksi.daftar_ulang', true)->count(),
            'verifikasi_berkas' => (clone $qSeleksi)->where('mahasiswa_seleksi.verifikasi_berkas', true)->count(),
            'user_aktif' => User::where('block', false)->count(),
        ];
    }

    /**
     * Breakdown by jalur pendaftaran.
     *
     * @return array<int, array{label: string, jumlah: int}>
     */
    public function perJalur(?int $tahunAjaran = null): array
    {
        return Mahasiswa::query()
            ->selectRaw('jalur_pendaftarans.nama as label, count(mahasiswa.id) as jumlah')
            ->leftJoin('jalur_pendaftarans', 'jalur_pendaftarans.id', '=', 'mahasiswa.jalur_pendaftaran_id')
            ->when($tahunAjaran, fn ($q) => $q->where('mahasiswa.tahun_ajaran', $tahunAjaran))
            ->groupBy('jalur_pendaftarans.nama')
            ->orderByDesc('jumlah')
            ->get()
            ->map(fn ($r) => ['label' => $r->label ?: 'Tidak Diketahui', 'jumlah' => (int) $r->jumlah])
            ->all();
    }

    /**
     * Breakdown by program studi (pilihan pertama).
     *
     * @return array<int, array{label: string, jumlah: int}>
     */
    public function perProdi(?int $tahunAjaran = null): array
    {
        return DB::table('mahasiswa_pilihan_prodi')
            ->selectRaw('program_studis.singkatan as label, count(mahasiswa_pilihan_prodi.id) as jumlah')
            ->join('program_studis', 'program_studis.id', '=', 'mahasiswa_pilihan_prodi.program_studi_id')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'mahasiswa_pilihan_prodi.mahasiswa_id')
            ->where('mahasiswa_pilihan_prodi.urutan', 1)
            ->when($tahunAjaran, fn ($q) => $q->where('mahasiswa.tahun_ajaran', $tahunAjaran))
            ->groupBy('program_studis.singkatan')
            ->orderByDesc('jumlah')
            ->get()
            ->map(fn ($r) => ['label' => $r->label ?: 'Tidak Diketahui', 'jumlah' => (int) $r->jumlah])
            ->all();
    }

    /**
     * Breakdown by status seleksi.
     *
     * @return array<int, array{label: string, jumlah: int}>
     */
    public function perStatusSeleksi(?int $tahunAjaran = null): array
    {
        return DB::table('mahasiswa')
            ->selectRaw('coalesce(upper(mahasiswa_seleksi.status_seleksi), "BELUM") as label, count(mahasiswa.id) as jumlah')
            ->leftJoin('mahasiswa_seleksi', 'mahasiswa_seleksi.mahasiswa_id', '=', 'mahasiswa.id')
            ->when($tahunAjaran, fn ($q) => $q->where('mahasiswa.tahun_ajaran', $tahunAjaran))
            ->groupBy('label')
            ->orderByDesc('jumlah')
            ->get()
            ->map(fn ($r) => ['label' => $r->label, 'jumlah' => (int) $r->jumlah])
            ->all();
    }

    /**
     * Breakdown by jenjang.
     *
     * @return array<int, array{label: string, jumlah: int}>
     */
    public function perJenjang(?int $tahunAjaran = null): array
    {
        return Mahasiswa::query()
            ->selectRaw('jenjang_studis.singkatan as label, count(mahasiswa.id) as jumlah')
            ->leftJoin('jenjang_studis', 'jenjang_studis.id', '=', 'mahasiswa.jenjang_studi_id')
            ->when($tahunAjaran, fn ($q) => $q->where('mahasiswa.tahun_ajaran', $tahunAjaran))
            ->groupBy('jenjang_studis.singkatan')
            ->orderBy('jenjang_studis.singkatan')
            ->get()
            ->map(fn ($r) => ['label' => $r->label ?: 'Lain-lain', 'jumlah' => (int) $r->jumlah])
            ->all();
    }

    /**
     * Trend pendaftaran per bulan (12 bulan terakhir).
     *
     * @return array<int, array{label: string, jumlah: int}>
     */
    public function trendPendaftaran(?int $tahunAjaran = null): array
    {
        $rows = Mahasiswa::query()
            ->selectRaw("DATE_FORMAT(tgl_daftar, '%Y-%m') as bln, count(id) as jumlah")
            ->whereNotNull('tgl_daftar')
            ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
            ->groupBy('bln')
            ->orderBy('bln')
            ->get()
            ->keyBy('bln');

        // Always render last 12 months even if no data
        $result = [];
        for ($i = 11; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $result[] = [
                'label' => now()->subMonths($i)->translatedFormat('M Y'),
                'jumlah' => isset($rows[$key]) ? (int) $rows[$key]->jumlah : 0,
            ];
        }

        return $result;
    }

    /**
     * Daftar tahun ajaran yang ada di data, untuk dropdown filter.
     *
     * @return array<int, int>
     */
    public function tahunAjaranList(): array
    {
        return Mahasiswa::query()
            ->whereNotNull('tahun_ajaran')
            ->distinct()
            ->orderByDesc('tahun_ajaran')
            ->pluck('tahun_ajaran')
            ->map(fn ($v) => (int) $v)
            ->all();
    }

    /**
     * Funnel seleksi: jumlah pendaftar di setiap tahap.
     *
     * @return array<int, array{label: string, jumlah: int, icon: string}>
     */
    public function funnelSeleksi(?int $tahunAjaran = null): array
    {
        $base = DB::table('mahasiswa_seleksi')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'mahasiswa_seleksi.mahasiswa_id')
            ->when($tahunAjaran, fn ($q) => $q->where('mahasiswa.tahun_ajaran', $tahunAjaran));

        $total = Mahasiswa::query()
            ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
            ->count();

        return [
            ['label' => 'Mendaftar',        'jumlah' => $total,                                                                          'icon' => 'dw-user-1'],
            ['label' => 'Isi Formulir',     'jumlah' => (clone $base)->where('mahasiswa_seleksi.isi_formulir', true)->count(),           'icon' => 'dw-pen'],
            ['label' => 'Tes TPA',          'jumlah' => (clone $base)->where('mahasiswa_seleksi.tes_tpa', true)->count(),                'icon' => 'dw-edit'],
            ['label' => 'Wawancara',        'jumlah' => (clone $base)->where('mahasiswa_seleksi.jadwal_wawancara', true)->count(),       'icon' => 'dw-chat'],
            ['label' => 'Lulus Seleksi',    'jumlah' => (clone $base)->whereRaw('LOWER(mahasiswa_seleksi.status_seleksi) = ?', ['lulus'])->count(), 'icon' => 'dw-checked'],
            ['label' => 'Verifikasi Berkas', 'jumlah' => (clone $base)->where('mahasiswa_seleksi.verifikasi_berkas', true)->count(),      'icon' => 'dw-file'],
            ['label' => 'Daftar Ulang',     'jumlah' => (clone $base)->where('mahasiswa_seleksi.daftar_ulang', true)->count(),           'icon' => 'dw-crown'],
        ];
    }

    /**
     * Distribusi gender pendaftar.
     *
     * @return array{L: int, P: int}
     */
    public function distribusiGender(?int $tahunAjaran = null): array
    {
        $rows = Mahasiswa::query()
            ->selectRaw('jenkel, COUNT(*) as jumlah')
            ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
            ->groupBy('jenkel')
            ->pluck('jumlah', 'jenkel');

        return [
            'L' => (int) ($rows['L'] ?? 0),
            'P' => (int) ($rows['P'] ?? 0),
        ];
    }

    /**
     * Statistik nilai TPA.
     *
     * @return array{rata_rata: float, tertinggi: float, terendah: float, total: int, lulus: int}
     */
    public function statistikTpa(?int $tahunAjaran = null): array
    {
        $q = TpaAttempt::query()
            ->where('selesai', true)
            ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran));

        $nilaiMinimal = DB::table('tpa_settings')->where('aktif', true)->value('nilai_minimal') ?? 0;

        return [
            'rata_rata' => round((float) ($q->avg('nilai') ?? 0), 1),
            'tertinggi' => (float) ($q->max('nilai') ?? 0),
            'terendah' => (float) ($q->min('nilai') ?? 0),
            'total' => $q->count(),
            'lulus' => $q->where('nilai', '>=', $nilaiMinimal)->count(),
        ];
    }

    /**
     * 5 pendaftar terbaru.
     */
    public function pendaftarTerbaru(int $limit = 5): Collection
    {
        return Mahasiswa::query()
            ->select(['mahasiswa.id', 'mahasiswa.no_peserta', 'mahasiswa.nama_lengkap', 'mahasiswa.email', 'mahasiswa.tgl_daftar', 'mahasiswa.jenkel'])
            ->addSelect(['jalur_pendaftarans.nama as jalur', 'jenjang_studis.singkatan as jenjang'])
            ->leftJoin('jalur_pendaftarans', 'jalur_pendaftarans.id', '=', 'mahasiswa.jalur_pendaftaran_id')
            ->leftJoin('jenjang_studis', 'jenjang_studis.id', '=', 'mahasiswa.jenjang_studi_id')
            ->orderByDesc('mahasiswa.created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * 5 wawancara terbaru.
     */
    public function wawancaraTerbaru(int $limit = 5): Collection
    {
        return Wawancara::query()
            ->select(['wawancaras.*', 'mahasiswa.nama_lengkap', 'mahasiswa.no_peserta'])
            ->join('mahasiswa', 'mahasiswa.id', '=', 'wawancaras.mahasiswa_id')
            ->orderByDesc('wawancaras.jadwal_tanggal')
            ->limit($limit)
            ->get();
    }
}
