<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Services\MahasiswaService;
use Yajra\DataTables\Facades\DataTables;

class HasilSeleksiController extends Controller
{
    public function __construct(private readonly MahasiswaService $service) {}

    public function index()
    {
        return view('admin.hasil_seleksi.index', [
            'prodiList' => ProgramStudi::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function datatable()
    {
        $query = $this->service->query()
            ->whereHas('seleksi', fn ($q) => $q->where('verifikasi_berkas', true));

        return DataTables::eloquent($query)
            ->addColumn('jenjang_label', fn (Mahasiswa $m) => $m->jenjangStudi?->singkatan ?? '-')
            ->addColumn('jalur_label', fn (Mahasiswa $m) => $m->jalurPendaftaran?->nama ?? '-')
            ->addColumn('status_seleksi_label', function (Mahasiswa $m) {
                $status = $m->seleksi?->status_seleksi;
                $map = ['LULUS' => 'success', 'TIDAK' => 'danger', 'CADANGAN' => 'warning'];
                $cls = $map[$status] ?? 'secondary';
                return '<span class="badge badge-'.$cls.'">'.($status ?: 'Belum').'</span>';
            })
            ->addColumn('prodi_lulus_label', fn (Mahasiswa $m) => $m->seleksi?->prodiLulus?->nama ?? '-')
            ->addColumn('action', fn (Mahasiswa $m) => '
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-info btn-detail-mhs" data-id="'.$m->id.'"><i class="dw dw-eye"></i></button>
                    <button type="button" class="btn btn-primary btn-seleksi-mhs" data-id="'.$m->id.'"><i class="dw dw-checked"></i> Input</button>
                </div>')
            ->rawColumns(['action', 'status_seleksi_label'])
            ->toJson();
    }
}
