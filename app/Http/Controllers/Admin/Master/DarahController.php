<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DarahRequest;
use App\Models\Master\Darah;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class DarahController extends Controller
{
    public function index()
    {
        return view('admin.master.darah.index');
    }

    public function datatable()
    {
        $query = Darah::query()
            ->select(['id', 'golongan', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('action', fn (Darah $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'darah', 'editClass' => 'btn-edit-darah', 'deleteClass' => 'btn-delete-darah',
            ])->render())
            ->editColumn('created_at', fn (Darah $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action'])
            ->toJson();
    }

    public function show(Darah $darah): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $darah]);
    }

    public function store(DarahRequest $request): JsonResponse
    {
        $row = Darah::create($request->validated());

        return response()->json(['ok' => true, 'message' => "Golongan Darah {$row->golongan} dibuat."]);
    }

    public function update(DarahRequest $request, Darah $darah): JsonResponse
    {
        $darah->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Golongan Darah diperbarui.']);
    }

    public function destroy(Darah $darah): JsonResponse
    {
        $darah->delete();

        return response()->json(['ok' => true, 'message' => 'Golongan Darah dihapus.']);
    }
}
