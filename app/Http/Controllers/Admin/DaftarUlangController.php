<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Services\MahasiswaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DaftarUlangController extends Controller
{
    public function __construct(private readonly MahasiswaService $service) {}

    public function index()
    {
        return view('admin.daftar_ulang.index');
    }

    public function datatable()
    {
        $query = $this->service->query()
            ->with(['keuangan:id,mahasiswa_id,va,kode_unik'])
            ->whereHas('seleksi', fn ($q) => $q->where('status_seleksi', 'LULUS'));

        return DataTables::eloquent($query)
            ->addColumn('jenjang_label', fn (Mahasiswa $m) => $m->jenjangStudi?->singkatan ?? '-')
            ->addColumn('jalur_label', fn (Mahasiswa $m) => $m->jalurPendaftaran?->nama ?? '-')
            ->addColumn('prodi_lulus_label', fn (Mahasiswa $m) => $m->seleksi?->prodiLulus?->nama ?? '-')
            ->addColumn('va_label', fn (Mahasiswa $m) => $m->keuangan?->va
                ? '<code>'.$m->keuangan->va.'</code>'.($m->keuangan->kode_unik ? '<br><small class="text-muted">+'.$m->keuangan->kode_unik.'</small>' : '')
                : '<span class="text-muted">—</span>')
            ->addColumn('batas_bayar', fn (Mahasiswa $m) => $m->seleksi?->batas_bayar_daftarulang?->format('d M Y') ?? '-')
            ->addColumn('daftar_ulang_label', fn (Mahasiswa $m) => ($m->seleksi?->daftar_ulang ?? false)
                ? '<span class="badge badge-success">Selesai</span>'
                : '<span class="badge badge-warning">Belum</span>')
            ->addColumn('action', fn (Mahasiswa $m) => view('admin.daftar_ulang.partials.action', ['row' => $m])->render())
            ->rawColumns(['action', 'daftar_ulang_label', 'va_label'])
            ->toJson();
    }

    public function generateVa(Request $request, Mahasiswa $mahasiswa): JsonResponse
    {
        $batasHari = $request->filled('batas_hari') ? (int) $request->input('batas_hari') : null;
        $keuangan = $this->service->generateVADaftarUlang($mahasiswa, $batasHari);

        return response()->json([
            'ok' => true,
            'message' => 'VA & kode unik berhasil dibuat.',
            'data' => ['va' => $keuangan->va, 'kode_unik' => $keuangan->kode_unik],
        ]);
    }

    public function confirm(Request $request, Mahasiswa $mahasiswa): JsonResponse
    {
        $data = $request->validate(['status' => ['required', 'boolean']]);
        $this->service->confirmDaftarUlang($mahasiswa, $request->user()->id, (bool) $data['status']);

        return response()->json([
            'ok' => true,
            'message' => $data['status'] ? 'Daftar ulang berhasil dikonfirmasi.' : 'Konfirmasi daftar ulang dicabut.',
        ]);
    }
}
