<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StatusNikahRequest;
use App\Models\Master\StatusNikah;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class StatusNikahController extends Controller
{
    public function index()
    {
        return view('admin.master.status_nikah.index');
    }

    public function datatable()
    {
        $query = StatusNikah::query()
            ->select(['id', 'nama', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('action', fn (StatusNikah $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'status_nikah', 'editClass' => 'btn-edit-status-nikah', 'deleteClass' => 'btn-delete-status-nikah',
            ])->render())
            ->editColumn('created_at', fn (StatusNikah $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action'])
            ->toJson();
    }

    public function show(StatusNikah $statusNikah): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $statusNikah]);
    }

    public function store(StatusNikahRequest $request): JsonResponse
    {
        $row = StatusNikah::create($request->validated());

        return response()->json(['ok' => true, 'message' => "Status Nikah {$row->nama} dibuat."]);
    }

    public function update(StatusNikahRequest $request, StatusNikah $statusNikah): JsonResponse
    {
        $statusNikah->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Status Nikah diperbarui.']);
    }

    public function destroy(StatusNikah $statusNikah): JsonResponse
    {
        $statusNikah->delete();

        return response()->json(['ok' => true, 'message' => 'Status Nikah dihapus.']);
    }
}
