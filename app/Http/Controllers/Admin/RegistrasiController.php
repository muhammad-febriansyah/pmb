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
            ->addColumn('status_akun', function (Mahasiswa $m) {
                if ($m->block) {
                    return '<span class="badge badge-danger">Terblokir</span>';
                }
                if (! $m->tgl_konfirmasi_akun) {
                    return '<span class="badge badge-warning"><i class="dw dw-clock mr-1"></i>Menunggu Konfirmasi</span>';
                }

                return '<span class="badge badge-success"><i class="dw dw-check mr-1"></i>Aktif</span>';
            })
            ->addColumn('action', function (Mahasiswa $m) {
                $konfirmasiBtn = ! $m->tgl_konfirmasi_akun && ! $m->block
                    ? '<a class="dropdown-item btn-konfirmasi-akun text-success" href="javascript:;" data-id="'.$m->id.'" data-nama="'.e($m->nama_lengkap).'"><i class="dw dw-check"></i> Konfirmasi Pembayaran</a>'
                    : '';

                return '
                <div class="dropdown">
                    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="dw dw-more"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <a class="dropdown-item btn-detail-mhs" href="javascript:;" data-id="'.$m->id.'"><i class="dw dw-eye"></i> Detail</a>
                        '.$konfirmasiBtn.'
                        <a class="dropdown-item btn-block-mhs" href="javascript:;" data-id="'.$m->id.'"><i class="dw dw-'.($m->block ? 'unlock' : 'lock').'"></i> '.($m->block ? 'Pulihkan' : 'Blokir').'</a>
                    </div>
                </div>';
            })
            ->editColumn('created_at', fn (Mahasiswa $m) => $m->created_at?->format('d M Y H:i'))
            ->rawColumns(['action', 'status_akun'])
            ->toJson();
    }
}
