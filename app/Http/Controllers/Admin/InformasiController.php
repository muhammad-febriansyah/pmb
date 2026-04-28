<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InformasiRequest;
use App\Models\Informasi;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class InformasiController extends Controller
{
    public function index()
    {
        return view('admin.informasi.index');
    }

    public function datatable()
    {
        $query = Informasi::query()
            ->with(['editor:id,name'])
            ->select(['id', 'judul', 'slug', 'publish_date', 'hits', 'editor_id', 'aktif', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('editor_name', fn (Informasi $r) => $r->editor?->name ?? '-')
            ->addColumn('aktif_label', fn (Informasi $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (Informasi $r) => view('admin.informasi.partials.action', ['row' => $r])->render())
            ->editColumn('publish_date', fn (Informasi $r) => $r->publish_date?->format('d M Y H:i') ?? '-')
            ->editColumn('created_at', fn (Informasi $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action', 'aktif_label'])
            ->toJson();
    }

    public function show(Informasi $informasi): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $informasi]);
    }

    public function store(InformasiRequest $request): JsonResponse
    {
        $row = Informasi::create($request->validated() + ['editor_id' => $request->user()->id]);

        return response()->json(['ok' => true, 'message' => "Informasi '{$row->judul}' dibuat."]);
    }

    public function update(InformasiRequest $request, Informasi $informasi): JsonResponse
    {
        $informasi->update($request->validated() + ['editor_id' => $request->user()->id]);

        return response()->json(['ok' => true, 'message' => 'Informasi diperbarui.']);
    }

    public function destroy(Informasi $informasi): JsonResponse
    {
        $informasi->delete();

        return response()->json(['ok' => true, 'message' => 'Informasi dihapus.']);
    }
}
