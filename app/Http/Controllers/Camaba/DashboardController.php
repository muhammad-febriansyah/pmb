<?php

namespace App\Http\Controllers\Camaba;

use App\Http\Controllers\Controller;
use App\Models\TpaAttempt;
use App\Models\TpaSetting;
use App\Models\Wawancara;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $mhs = $request->user('mahasiswa');

        $mhs->loadMissing(['seleksi', 'keuangan', 'jenjangStudi:id,nama,singkatan', 'jalurPendaftaran:id,nama']);

        $tpaTerakhir = TpaAttempt::query()
            ->where('mahasiswa_id', $mhs->id)
            ->orderByDesc('id')
            ->first();

        $wawancara = Wawancara::query()
            ->where('mahasiswa_id', $mhs->id)
            ->first();

        $tpaSetting = TpaSetting::current();
        $seleksi = $mhs->seleksi;

        $tahapan = $this->buildTahapan($mhs, $tpaTerakhir, $wawancara, $seleksi, $tpaSetting);

        return view('camaba.dashboard', [
            'mhs' => $mhs,
            'tahapan' => $tahapan,
            'tpaTerakhir' => $tpaTerakhir,
            'wawancara' => $wawancara,
            'tpaSetting' => $tpaSetting,
            'seleksi' => $seleksi,
        ]);
    }

    /**
     * @return array<int, array{nomor: int, judul: string, status: string, deskripsi: string, action_label?: ?string, action_url?: ?string}>
     */
    private function buildTahapan($mhs, ?TpaAttempt $tpa, ?Wawancara $wawancara, $seleksi, TpaSetting $tpaSetting): array
    {
        $akunAktif = $mhs->tgl_konfirmasi_akun !== null;
        $tpaSelesai = $tpa?->selesai === true;
        $tpaLulus = $tpa && (float) $tpa->nilai >= (float) $tpaSetting->nilai_minimal;
        $wawancaraAda = $wawancara !== null;
        $wawancaraSelesai = $wawancara?->selesai === true;
        $statusSeleksi = $seleksi?->status_seleksi;
        $verifBerkas = $seleksi?->verifikasi_berkas === true;

        return [
            [
                'nomor' => 1,
                'judul' => 'Buat Akun',
                'status' => 'done',
                'deskripsi' => 'Akun sudah dibuat sesuai jenjang studi yang dipilih.',
            ],
            [
                'nomor' => 2,
                'judul' => 'Pembayaran Formulir',
                'status' => $akunAktif ? 'done' : 'active',
                'deskripsi' => $akunAktif
                    ? 'Akun aktif sejak '.$mhs->tgl_konfirmasi_akun?->format('d M Y')
                    : 'Lakukan pembayaran ke nomor rekening bank yang dikirim ke email Anda. Setelah pembayaran terkonfirmasi panitia, akun akan diaktifkan.',
                'action_label' => $akunAktif ? null : 'Lihat Info Pembayaran',
                'action_url' => $akunAktif ? null : route('camaba.pembayaran'),
            ],
            [
                'nomor' => 3,
                'judul' => 'Login & Lengkapi Biodata',
                'status' => $akunAktif ? 'done' : 'pending',
                'deskripsi' => $akunAktif
                    ? 'Anda sudah berhasil login.'
                    : 'Setelah pembayaran terkonfirmasi, Anda bisa login dan melengkapi biodata.',
                'action_label' => $akunAktif ? 'Edit Biodata' : null,
                'action_url' => $akunAktif ? route('camaba.biodata') : null,
            ],
            [
                'nomor' => 4,
                'judul' => 'Tes TPA',
                'status' => $tpaSelesai ? 'done' : ($akunAktif && $tpaSetting->aktif ? 'active' : 'pending'),
                'deskripsi' => $tpaSelesai
                    ? "Selesai. Nilai Anda: <strong>{$tpa->nilai}</strong> (".($tpaLulus ? 'Lulus' : 'Tidak lulus').", minimal {$tpaSetting->nilai_minimal})"
                    : ($tpaSetting->aktif
                        ? "Tes terdiri dari {$tpaSetting->jumlah_soal} soal selama {$tpaSetting->durasi_menit} menit. Nilai minimal: {$tpaSetting->nilai_minimal}"
                        : 'Tes TPA sedang ditutup oleh panitia.'),
                'action_label' => $akunAktif && $tpaSetting->aktif && ! $tpaSelesai ? 'Mulai Tes' : null,
                'action_url' => $akunAktif && $tpaSetting->aktif && ! $tpaSelesai ? route('camaba.tpa.intro') : null,
            ],
            [
                'nomor' => 5,
                'judul' => 'Wawancara',
                'status' => $wawancaraSelesai ? 'done' : ($wawancaraAda ? 'active' : 'pending'),
                'deskripsi' => $wawancaraSelesai
                    ? "Selesai. Nilai wawancara: <strong>{$wawancara->nilai}</strong>"
                    : ($wawancaraAda
                        ? "Jadwal: <strong>{$wawancara->jadwal_tanggal?->format('d M Y')}</strong> via <strong>{$wawancara->via}</strong>"
                        : 'Belum ada jadwal. Panitia akan menjadwalkan setelah Anda lulus TPA.'),
                'action_label' => $wawancaraAda && ! $wawancaraSelesai ? 'Lihat Jadwal' : null,
                'action_url' => $wawancaraAda && ! $wawancaraSelesai ? route('camaba.wawancara') : null,
            ],
            [
                'nomor' => 6,
                'judul' => 'Pengumuman Seleksi',
                'status' => $statusSeleksi ? 'done' : 'pending',
                'deskripsi' => $statusSeleksi
                    ? "Hasil seleksi: <strong>{$statusSeleksi}</strong>".(($prodi = $seleksi?->prodiLulus?->nama) ? " — Prodi: {$prodi}" : '')
                    : 'Hasil seleksi belum diumumkan. Pantau halaman ini secara berkala.',
                'action_label' => $statusSeleksi ? 'Lihat Detail' : null,
                'action_url' => $statusSeleksi ? route('camaba.seleksi') : null,
            ],
            [
                'nomor' => 7,
                'judul' => 'Verifikasi Berkas',
                'status' => $verifBerkas ? 'done' : ($statusSeleksi === 'LULUS' ? 'active' : 'pending'),
                'deskripsi' => $verifBerkas
                    ? 'Berkas sudah diverifikasi panitia. Selamat — proses pendaftaran Anda selesai!'
                    : ($statusSeleksi === 'LULUS'
                        ? 'Datang langsung ke kampus dengan membawa berkas asli untuk diverifikasi panitia PMB.'
                        : 'Verifikasi berkas hanya untuk peserta yang dinyatakan LULUS.'),
            ],
        ];
    }
}
