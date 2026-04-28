<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FakultasRequest;
use App\Models\Fakultas;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class FakultasController extends Controller
{
    public function index()
    {
        return view('admin.master.fakultas.index');
    }

    public function datatable()
    {
        $query = Fakultas::query()
            ->withCount('programStudis as program_studis_count');

        return DataTables::eloquent($query)
            ->addColumn('program_studis_count', fn (Fakultas $r) => $r->program_studis_count)
            ->addColumn('aktif_label', fn (Fakultas $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (Fakultas $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'fakultas', 'editClass' => 'btn-edit-fakultas', 'deleteClass' => 'btn-delete-fakultas',
            ])->render())
            ->editColumn('created_at', fn (Fakultas $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action', 'aktif_label'])
            ->toJson();
    }

    public function show(Fakultas $fakulta): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $fakulta]);
    }

    public function store(FakultasRequest $request): JsonResponse
    {
        $row = Fakultas::create($request->validated());

        return response()->json(['ok' => true, 'message' => "Fakultas {$row->nama} dibuat."]);
    }

    public function update(FakultasRequest $request, Fakultas $fakulta): JsonResponse
    {
        $fakulta->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Fakultas diperbarui.']);
    }

    public function destroy(Fakultas $fakulta): JsonResponse
    {
        if ($fakulta->programStudis()->exists()) {
            abort(422, 'Tidak bisa menghapus, masih ada program studi terkait.');
        }
        $fakulta->delete();

        return response()->json(['ok' => true, 'message' => 'Fakultas dihapus.']);
    }
}
