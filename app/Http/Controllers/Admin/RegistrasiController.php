<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Services\MahasiswaService;
use Yajra\DataTables\Facades\DataTables;

class RegistrasiController extends Controller
{
    public function __construct(private readonly MahasiswaService $service) {}

    public function index()
    {
        return view('admin.registrasi.index');
    }

    public function datatable()
    {
        return DataTables::eloquent($this->service->query())
            ->addColumn('jenjang_label', fn (Mahasiswa $m) => $m->jenjangStudi?->singkatan ?? '-')
            ->addColumn('jalur_label', fn (Mahasiswa $m) => $m->jalurPendaftaran?->nama ?? '-')
            ->addColumn('status_akun', fn (Mahasiswa $m) => $m->block
                ? '<span class="badge badge-danger">Terblokir</span>'
                : '<span class="badge badge-success">Aktif</span>')
            ->addColumn('action', fn (Mahasiswa $m) => '
                <div class="dropdown">
                    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="dw dw-more"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <a class="dropdown-item btn-detail-mhs" href="javascript:;" data-id="'.$m->id.'"><i class="dw dw-eye"></i> Detail</a>
                        <a class="dropdown-item btn-block-mhs" href="javascript:;" data-id="'.$m->id.'"><i class="dw dw-'.($m->block ? 'unlock' : 'lock').'"></i> '.($m->block ? 'Aktifkan' : 'Blokir').'</a>
                    </div>
                </div>')
            ->editColumn('created_at', fn (Mahasiswa $m) => $m->created_at?->format('d M Y H:i'))
            ->rawColumns(['action', 'status_akun'])
            ->toJson();
    }
}
