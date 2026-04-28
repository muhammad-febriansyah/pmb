<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WilayahRequest;
use App\Models\Wilayah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class WilayahController extends Controller
{
    public function index()
    {
        return view('admin.wilayah.index', [
            'propinsiList' => Wilayah::propinsi()->orderBy('nama')->get(['dikti_code', 'nama']),
        ]);
    }

    public function datatable(Request $request)
    {
        $query = Wilayah::query()
            ->with(['induk:dikti_code,nama'])
            ->select(['id', 'dikti_code', 'induk_dikti_code', 'nama', 'level', 'created_at']);

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('induk_dikti_code')) {
            $query->where('induk_dikti_code', $request->induk_dikti_code);
        }

        return DataTables::eloquent($query)
            ->addColumn('level_label', function (Wilayah $r) {
                return match ($r->level) {
                    1 => '<span class="badge badge-dark">Negara</span>',
                    2 => '<span class="badge badge-primary">Propinsi</span>',
                    3 => '<span class="badge badge-info">Kab/Kota</span>',
                    4 => '<span class="badge badge-success">Kecamatan</span>',
                    default => '<span class="badge badge-secondary">Unknown</span>',
                };
            })
            ->addColumn('induk_nama', fn (Wilayah $r) => $r->induk?->nama ?? '-')
            ->addColumn('action', fn (Wilayah $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'wilayah', 'editClass' => 'btn-edit-wilayah', 'deleteClass' => 'btn-delete-wilayah',
            ])->render())
            ->editColumn('created_at', fn (Wilayah $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action', 'level_label'])
            ->toJson();
    }

    public function getSub(Request $request): JsonResponse
    {
        $request->validate(['induk_dikti_code' => 'required|string']);

        $data = Wilayah::where('induk_dikti_code', $request->induk_dikti_code)
            ->orderBy('nama')
            ->get(['id', 'dikti_code', 'nama']);

        return response()->json(['ok' => true, 'data' => $data]);
    }

    public function show(Wilayah $wilayah): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $wilayah]);
    }

    public function store(WilayahRequest $request): JsonResponse
    {
        Wilayah::create($request->validated());

        return response()->json(['ok' => true, 'message' => 'Wilayah berhasil ditambahkan.']);
    }

    public function update(WilayahRequest $request, Wilayah $wilayah): JsonResponse
    {
        $wilayah->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Wilayah berhasil diperbarui.']);
    }

    public function destroy(Wilayah $wilayah): JsonResponse
    {
        if ($wilayah->turunans()->exists()) {
            abort(422, 'Tidak dapat menghapus wilayah yang memiliki data turunan.');
        }

        $wilayah->delete();

        return response()->json(['ok' => true, 'message' => 'Wilayah berhasil dihapus.']);
    }
}
