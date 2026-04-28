<?php

namespace App\Http\Controllers\Camaba;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Wawancara;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    public function pembayaran(Request $request)
    {
        $mhs = $request->user('mahasiswa');
        $mhs->loadMissing(['keuangan', 'jenjangStudi:id,nama,singkatan', 'jalurPendaftaran:id,nama']);

        $settings = Setting::cached();

        return view('camaba.info.pembayaran', [
            'mhs' => $mhs,
            'keuangan' => $mhs->keuangan,
            'aktif' => $mhs->tgl_konfirmasi_akun !== null,
            'settings' => $settings,
        ]);
    }

    public function wawancara(Request $request)
    {
        $mhs = $request->user('mahasiswa');
        $wawancara = Wawancara::where('mahasiswa_id', $mhs->id)
            ->with('userPenilai:id,name')
            ->first();

        return view('camaba.info.wawancara', [
            'mhs' => $mhs,
            'wawancara' => $wawancara,
        ]);
    }

    public function seleksi(Request $request)
    {
        $mhs = $request->user('mahasiswa');
        $mhs->loadMissing([
            'seleksi.prodiLulus:id,nama,singkatan',
            'pilihanProdi.programStudi:id,nama,singkatan',
        ]);

        return view('camaba.info.seleksi', [
            'mhs' => $mhs,
            'seleksi' => $mhs->seleksi,
        ]);
    }

    public function verifikasiBerkas(Request $request)
    {
        $mhs = $request->user('mahasiswa');
        $mhs->loadMissing(['seleksi.prodiLulus:id,nama,singkatan']);

        return view('camaba.info.verifikasi-berkas', [
            'mhs' => $mhs,
            'seleksi' => $mhs->seleksi,
        ]);
    }

    public function daftarUlang(Request $request)
    {
        $mhs = $request->user('mahasiswa');
        $mhs->loadMissing([
            'seleksi.prodiLulus:id,nama,singkatan',
            'keuangan',
        ]);

        return view('camaba.info.daftar-ulang', [
            'mhs' => $mhs,
            'seleksi' => $mhs->seleksi,
            'keuangan' => $mhs->keuangan,
        ]);
    }
}
