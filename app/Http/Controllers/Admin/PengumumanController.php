<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengumumanRequest;
use App\Models\Pengumuman;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class PengumumanController extends Controller
{
    public function index()
    {
        return view('admin.pengumuman.index');
    }

    public function datatable()
    {
        $query = Pengumuman::query()
            ->with(['editor:id,name'])
            ->select(['id', 'judul', 'slug', 'publish_date', 'hits', 'editor_id', 'aktif', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('editor_name', fn (Pengumuman $r) => $r->editor?->name ?? '-')
            ->addColumn('aktif_label', fn (Pengumuman $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (Pengumuman $r) => view('admin.pengumuman.partials.action', ['row' => $r])->render())
            ->editColumn('publish_date', fn (Pengumuman $r) => $r->publish_date?->format('d M Y H:i') ?? '-')
            ->editColumn('created_at', fn (Pengumuman $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action', 'aktif_label'])
            ->toJson();
    }

    public function show(Pengumuman $pengumuman): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $pengumuman]);
    }

    public function store(PengumumanRequest $request): JsonResponse
    {
        $row = Pengumuman::create($request->validated() + ['editor_id' => $request->user()->id]);

        return response()->json(['ok' => true, 'message' => "Pengumuman '{$row->judul}' dibuat."]);
    }

    public function update(PengumumanRequest $request, Pengumuman $pengumuman): JsonResponse
    {
        $pengumuman->update($request->validated() + ['editor_id' => $request->user()->id]);

        return response()->json(['ok' => true, 'message' => 'Pengumuman diperbarui.']);
    }

    public function destroy(Pengumuman $pengumuman): JsonResponse
    {
        $pengumuman->delete();

        return response()->json(['ok' => true, 'message' => 'Pengumuman dihapus.']);
    }
}
