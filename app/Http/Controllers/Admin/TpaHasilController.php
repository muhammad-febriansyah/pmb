<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TpaAttempt;
use App\Models\TpaSoal;
use App\Services\TpaService;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class TpaHasilController extends Controller
{
    public function __construct(private readonly TpaService $service) {}

    public function index()
    {
        return view('admin.tpa.hasil.index');
    }

    public function datatable()
    {
        return DataTables::eloquent($this->service->queryAttempt())
            ->addColumn('nama', fn (TpaAttempt $r) => $r->mahasiswa?->nama_lengkap ?? '-')
            ->addColumn('no_peserta', fn (TpaAttempt $r) => $r->mahasiswa?->no_peserta ?? '-')
            ->addColumn('email', fn (TpaAttempt $r) => $r->mahasiswa?->email ?? '-')
            ->addColumn('durasi', function (TpaAttempt $r) {
                $detik = $r->durasiDetik();
                if ($detik === null) {
                    return '-';
                }
                $menit = intdiv($detik, 60);
                $sisa = $detik % 60;

                return sprintf('%d:%02d', $menit, $sisa);
            })
            ->addColumn('status_label', fn (TpaAttempt $r) => $r->selesai
                ? '<span class="badge badge-success">Selesai</span>'
                : '<span class="badge badge-warning">Berjalan</span>')
            ->editColumn('tgl_mulai', fn (TpaAttempt $r) => $r->tgl_mulai?->format('d M Y H:i'))
            ->editColumn('tgl_selesai', fn (TpaAttempt $r) => $r->tgl_selesai?->format('d M Y H:i'))
            ->addColumn('action', fn (TpaAttempt $r) => '<a class="btn btn-sm btn-info btn-detail-attempt" href="javascript:;" data-id="'.$r->id.'"><i class="dw dw-eye"></i> Detail</a>')
            ->rawColumns(['action', 'status_label'])
            ->toJson();
    }

    public function show(TpaAttempt $attempt): JsonResponse
    {
        $attempt->load('mahasiswa:id,no_peserta,nama_lengkap,email');

        $soalMap = TpaSoal::query()
            ->whereIn('id', $attempt->soal_ids)
            ->get(['id', 'soal', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e', 'jawaban', 'bobot'])
            ->keyBy('id');

        $detail = [];
        foreach ($attempt->soal_ids as $soalId) {
            $soal = $soalMap->get($soalId);
            if (! $soal) {
                continue;
            }
            $jawabanCamaba = $attempt->jawaban[(string) $soalId] ?? null;
            $detail[] = [
                'id' => $soal->id,
                'soal' => $soal->soal,
                'opsi' => $soal->opsiArray(),
                'jawaban_benar' => $soal->jawaban,
                'jawaban_camaba' => $jawabanCamaba,
                'benar' => $jawabanCamaba && strtoupper($jawabanCamaba) === strtoupper($soal->jawaban),
                'bobot' => $soal->bobot,
            ];
        }

        return response()->json([
            'ok' => true,
            'data' => [
                'attempt' => $attempt,
                'soal_detail' => $detail,
            ],
        ]);
    }
}
