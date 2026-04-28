<?php

namespace App\Http\Controllers\Admin;

use App\Exports\MahasiswaExport;
use App\Http\Controllers\Controller;
use App\Models\JalurPendaftaran;
use App\Models\JenjangStudi;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index()
    {
        return view('admin.laporan.index', [
            'tahunList' => Mahasiswa::distinct()->orderByDesc('tahun_ajaran')->pluck('tahun_ajaran'),
            'jalurList' => JalurPendaftaran::where('aktif', true)->orderBy('nama')->get(['id', 'nama']),
            'jenjangList' => JenjangStudi::where('aktif', true)->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function exportExcel(Request $request)
    {
        $tahun = $request->integer('tahun_ajaran') ?: null;
        $jalur = $request->integer('jalur_id') ?: null;
        $jenjang = $request->integer('jenjang_id') ?: null;
        $status = $request->string('status_seleksi') ?: null;

        $filename = 'Laporan_Camaba_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new MahasiswaExport($tahun, $jalur, $jenjang, $status), $filename);
    }
}
