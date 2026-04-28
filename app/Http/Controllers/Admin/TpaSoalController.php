<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TpaSoalRequest;
use App\Models\TpaSoal;
use App\Services\TpaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class TpaSoalController extends Controller
{
    public function __construct(private readonly TpaService $service) {}

    public function index()
    {
        return view('admin.tpa.soal.index');
    }

    public function datatable()
    {
        return DataTables::eloquent($this->service->querySoal())
            ->addColumn('soal_preview', fn (TpaSoal $r) => Str::limit(strip_tags($r->soal), 80))
            ->addColumn('aktif_label', fn (TpaSoal $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (TpaSoal $r) => view('admin.tpa.soal.partials.action', ['row' => $r])->render())
            ->editColumn('created_at', fn (TpaSoal $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action', 'aktif_label', 'soal_preview'])
            ->toJson();
    }

    public function show(TpaSoal $soal): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $soal]);
    }

    public function store(TpaSoalRequest $request): JsonResponse
    {
        TpaSoal::create($request->validated());

        return response()->json(['ok' => true, 'message' => 'Soal berhasil ditambahkan.']);
    }

    public function update(TpaSoalRequest $request, TpaSoal $soal): JsonResponse
    {
        $soal->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Soal berhasil diperbarui.']);
    }

    public function destroy(TpaSoal $soal): JsonResponse
    {
        $soal->delete();

        return response()->json(['ok' => true, 'message' => 'Soal dihapus.']);
    }

    public function toggleAktif(TpaSoal $soal): JsonResponse
    {
        $s = $this->service->toggleAktif($soal);

        return response()->json([
            'ok' => true,
            'message' => $s->aktif ? 'Soal diaktifkan.' : 'Soal dinonaktifkan.',
        ]);
    }
}
