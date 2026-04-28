<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Services\MahasiswaService;
use Yajra\DataTables\Facades\DataTables;

class VerifikasiBerkasController extends Controller
{
    public function __construct(private readonly MahasiswaService $service) {}

    public function index()
    {
        return view('admin.verifikasi_berkas.index');
    }

    public function datatable()
    {
        $query = $this->service->query()
            ->whereHas('seleksi', fn ($q) => $q->where('isi_berkas', true));

        return DataTables::eloquent($query)
            ->addColumn('jenjang_label', fn (Mahasiswa $m) => $m->jenjangStudi?->singkatan ?? '-')
            ->addColumn('jalur_label', fn (Mahasiswa $m) => $m->jalurPendaftaran?->nama ?? '-')
            ->addColumn('verif_label', fn (Mahasiswa $m) => ($m->seleksi?->verifikasi_berkas ?? false)
                ? '<span class="badge badge-success">Terverifikasi</span>'
                : '<span class="badge badge-warning">Belum Verif</span>')
            ->addColumn('action', function (Mahasiswa $m) {
                $verif = $m->seleksi?->verifikasi_berkas ?? false;
                $btnClass = $verif ? 'btn-danger' : 'btn-primary';
                $btnText = $verif ? 'Batal Verif' : 'Verifikasi';
                $approved = $verif ? 0 : 1;

                return '
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-info btn-detail-mhs" data-id="'.$m->id.'"><i class="dw dw-eye"></i></button>
                    <button type="button" class="btn '.$btnClass.' btn-verifikasi-mhs" data-id="'.$m->id.'" data-approved="'.$approved.'">'.$btnText.'</button>
                </div>';
            })
            ->rawColumns(['action', 'verif_label'])
            ->toJson();
    }
}
