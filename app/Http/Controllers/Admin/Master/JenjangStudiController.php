<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JenjangStudiRequest;
use App\Models\JenjangStudi;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class JenjangStudiController extends Controller
{
    public function index()
    {
        return view('admin.master.jenjang.index');
    }

    public function datatable()
    {
        $query = JenjangStudi::query()
            ->withCount('programStudis');

        return DataTables::eloquent($query)
            ->addColumn('program_studis_count', fn (JenjangStudi $r) => $r->program_studis_count)
            ->addColumn('aktif_label', fn (JenjangStudi $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (JenjangStudi $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'jenjang', 'editClass' => 'btn-edit-jenjang', 'deleteClass' => 'btn-delete-jenjang',
            ])->render())
            ->editColumn('created_at', fn (JenjangStudi $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action', 'aktif_label'])
            ->toJson();
    }

    public function show(JenjangStudi $jenjang): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $jenjang]);
    }

    public function store(JenjangStudiRequest $request): JsonResponse
    {
        $row = JenjangStudi::create($request->validated());

        return response()->json(['ok' => true, 'message' => "Jenjang {$row->nama} dibuat."]);
    }

    public function update(JenjangStudiRequest $request, JenjangStudi $jenjang): JsonResponse
    {
        $jenjang->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Jenjang diperbarui.']);
    }

    public function destroy(JenjangStudi $jenjang): JsonResponse
    {
        if ($jenjang->programStudis()->exists()) {
            abort(422, 'Tidak bisa menghapus, masih ada program studi terkait.');
        }
        $jenjang->delete();

        return response()->json(['ok' => true, 'message' => 'Jenjang dihapus.']);
    }
}
