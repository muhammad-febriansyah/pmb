<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JenisTinggalRequest;
use App\Models\Master\JenisTinggal;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class JenisTinggalController extends Controller
{
    public function index()
    {
        return view('admin.master.jenis_tinggal.index');
    }

    public function datatable()
    {
        $query = JenisTinggal::query()
            ->select(['id', 'dikti_code', 'nama', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('action', fn (JenisTinggal $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'jenis_tinggal', 'editClass' => 'btn-edit-jenis-tinggal', 'deleteClass' => 'btn-delete-jenis-tinggal',
            ])->render())
            ->editColumn('created_at', fn (JenisTinggal $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action'])
            ->toJson();
    }

    public function show(JenisTinggal $jenisTinggal): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $jenisTinggal]);
    }

    public function store(JenisTinggalRequest $request): JsonResponse
    {
        $row = JenisTinggal::create($request->validated());

        return response()->json(['ok' => true, 'message' => "Jenis Tinggal {$row->nama} dibuat."]);
    }

    public function update(JenisTinggalRequest $request, JenisTinggal $jenisTinggal): JsonResponse
    {
        $jenisTinggal->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Jenis Tinggal diperbarui.']);
    }

    public function destroy(JenisTinggal $jenisTinggal): JsonResponse
    {
        $jenisTinggal->delete();

        return response()->json(['ok' => true, 'message' => 'Jenis Tinggal dihapus.']);
    }
}
