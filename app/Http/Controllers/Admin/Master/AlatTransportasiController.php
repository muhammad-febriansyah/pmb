<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlatTransportasiRequest;
use App\Models\Master\AlatTransportasi;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class AlatTransportasiController extends Controller
{
    public function index()
    {
        return view('admin.master.alat_transportasi.index');
    }

    public function datatable()
    {
        $query = AlatTransportasi::query()
            ->select(['id', 'dikti_code', 'nama', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('action', fn (AlatTransportasi $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'alat_transportasi', 'editClass' => 'btn-edit-alat-transportasi', 'deleteClass' => 'btn-delete-alat-transportasi',
            ])->render())
            ->editColumn('created_at', fn (AlatTransportasi $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action'])
            ->toJson();
    }

    public function show(AlatTransportasi $alatTransportasi): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $alatTransportasi]);
    }

    public function store(AlatTransportasiRequest $request): JsonResponse
    {
        $row = AlatTransportasi::create($request->validated());

        return response()->json(['ok' => true, 'message' => "Alat Transportasi {$row->nama} dibuat."]);
    }

    public function update(AlatTransportasiRequest $request, AlatTransportasi $alatTransportasi): JsonResponse
    {
        $alatTransportasi->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Alat Transportasi diperbarui.']);
    }

    public function destroy(AlatTransportasi $alatTransportasi): JsonResponse
    {
        $alatTransportasi->delete();

        return response()->json(['ok' => true, 'message' => 'Alat Transportasi dihapus.']);
    }
}
