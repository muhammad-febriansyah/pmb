<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WawancaraJadwalRequest;
use App\Models\Mahasiswa;
use App\Models\Wawancara;
use App\Services\WawancaraService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class WawancaraController extends Controller
{
    public function __construct(private readonly WawancaraService $service) {}

    public function index()
    {
        return view('admin.wawancara.index', [
            'tahunAjaranList' => Mahasiswa::query()
                ->whereNotNull('tahun_ajaran')
                ->distinct()
                ->orderByDesc('tahun_ajaran')
                ->pluck('tahun_ajaran'),
        ]);
    }

    public function datatable(Request $request)
    {
        $query = $this->service->query()
            ->when($request->query('tahun_ajaran'), fn ($q, $v) => $q->where('tahun_ajaran', $v))
            ->when($request->query('via'), fn ($q, $v) => $q->where('via', $v))
            ->when($request->query('status') === 'selesai', fn ($q) => $q->where('selesai', true))
            ->when($request->query('status') === 'belum', fn ($q) => $q->where('selesai', false));

        return DataTables::eloquent($query)
            ->addColumn('no_peserta', fn (Wawancara $r) => $r->mahasiswa?->no_peserta ?? '-')
            ->addColumn('nama', fn (Wawancara $r) => $r->mahasiswa?->nama_lengkap ?? '-')
            ->addColumn('email', fn (Wawancara $r) => $r->mahasiswa?->email ?? '-')
            ->addColumn('jenjang', fn (Wawancara $r) => $r->mahasiswa?->jenjangStudi?->singkatan ?? '-')
            ->addColumn('jalur', fn (Wawancara $r) => $r->mahasiswa?->jalurPendaftaran?->nama ?? '-')
            ->addColumn('penilai', fn (Wawancara $r) => $r->userPenilai?->name ?? '-')
            ->addColumn('status_label', fn (Wawancara $r) => $r->selesai
                ? '<span class="badge badge-success">Selesai</span>'
                : '<span class="badge badge-warning">Terjadwal</span>')
            ->addColumn('via_label', fn (Wawancara $r) => $r->via
                ? '<span class="badge badge-'.($r->via === 'ONLINE' ? 'info' : 'secondary').'">'.$r->via.'</span>'
                : '-')
            ->addColumn('action', fn (Wawancara $r) => view('admin.wawancara.partials.action', ['row' => $r])->render())
            ->editColumn('jadwal_tanggal', fn (Wawancara $r) => $r->jadwal_tanggal?->format('d M Y'))
            ->editColumn('tanggal_penilaian', fn (Wawancara $r) => $r->tanggal_penilaian?->format('d M Y'))
            ->editColumn('nilai', fn (Wawancara $r) => $r->nilai !== null ? $r->nilai : '-')
            ->rawColumns(['action', 'status_label', 'via_label'])
            ->toJson();
    }

    public function show(Wawancara $wawancara): JsonResponse
    {
        $wawancara->load(['mahasiswa:id,no_peserta,nama_lengkap,email', 'userPenilai:id,name']);

        return response()->json(['ok' => true, 'data' => $wawancara]);
    }

    public function store(WawancaraJadwalRequest $request): JsonResponse
    {
        $data = $request->validated();
        $mhs = Mahasiswa::findOrFail($data['mahasiswa_id']);

        $existing = Wawancara::where('mahasiswa_id', $mhs->id)->exists();
        if ($existing) {
            return response()->json([
                'ok' => false,
                'message' => 'Mahasiswa ini sudah punya jadwal wawancara. Edit jadwal yang ada.',
            ], 422);
        }

        $this->service->jadwalkan($mhs, $data['jadwal_tanggal'], $data['via']);

        return response()->json(['ok' => true, 'message' => 'Jadwal wawancara dibuat.']);
    }

    public function update(WawancaraJadwalRequest $request, Wawancara $wawancara): JsonResponse
    {
        $data = $request->validated();
        $wawancara->update([
            'jadwal_tanggal' => $data['jadwal_tanggal'],
            'via' => $data['via'],
        ]);

        return response()->json(['ok' => true, 'message' => 'Jadwal wawancara diperbarui.']);
    }

    public function inputNilai(Request $request, Wawancara $wawancara): JsonResponse
    {
        if (! $request->user()->can('wawancara.update')) {
            abort(403);
        }

        $data = $request->validate([
            'nilai' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->service->inputNilai($wawancara, $data['nilai'], $data['catatan'] ?? null, $request->user()->id);

        return response()->json(['ok' => true, 'message' => 'Nilai wawancara tersimpan.']);
    }

    public function destroy(Wawancara $wawancara): JsonResponse
    {
        $this->service->batalkan($wawancara);

        return response()->json(['ok' => true, 'message' => 'Jadwal wawancara dibatalkan.']);
    }
}
