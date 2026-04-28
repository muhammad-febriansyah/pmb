<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JalurPendaftaranRequest;
use App\Models\JalurPendaftaran;
use App\Models\JenjangStudi;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class JalurPendaftaranController extends Controller
{
    public function index()
    {
        return view('admin.master.jalur.index', [
            'jenjangList' => JenjangStudi::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function datatable()
    {
        $query = JalurPendaftaran::query()
            ->with(['jenjangStudi:id,nama,singkatan'])
            ->select(['id', 'jenjang_studi_id', 'nama', 'subnama', 'seo', 'penjelasan', 'aktif']);

        return DataTables::eloquent($query)
            ->addColumn('jenjang_label', fn (JalurPendaftaran $r) => $r->jenjangStudi?->singkatan ?? '-')
            ->addColumn('aktif_label', fn (JalurPendaftaran $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (JalurPendaftaran $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'jalur', 'editClass' => 'btn-edit-jalur', 'deleteClass' => 'btn-delete-jalur',
            ])->render())
            ->rawColumns(['action', 'aktif_label'])
            ->toJson();
    }

    public function show(JalurPendaftaran $jalur): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $jalur]);
    }

    public function store(JalurPendaftaranRequest $request): JsonResponse
    {
        $row = JalurPendaftaran::create($request->validated());

        return response()->json(['ok' => true, 'message' => "Jalur {$row->nama} dibuat."]);
    }

    public function update(JalurPendaftaranRequest $request, JalurPendaftaran $jalur): JsonResponse
    {
        $jalur->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Jalur diperbarui.']);
    }

    public function destroy(JalurPendaftaran $jalur): JsonResponse
    {
        $jalur->delete();

        return response()->json(['ok' => true, 'message' => 'Jalur dihapus.']);
    }
}
