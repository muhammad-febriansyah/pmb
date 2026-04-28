<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MahasiswaRequest;
use App\Models\JalurPendaftaran;
use App\Models\JenjangStudi;
use App\Models\JurusanSmta;
use App\Models\Mahasiswa;
use App\Models\Master\Agama;
use App\Models\Master\Darah;
use App\Models\Master\JenjangPendidikan;
use App\Models\Master\Pekerjaan;
use App\Models\Master\Penghasilan;
use App\Models\Master\StatusNikah;
use App\Models\Master\SumberDana;
use App\Models\Master\WargaNegara;
use App\Models\ProgramStudi;
use App\Services\MahasiswaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class MahasiswaController extends Controller
{
    public function __construct(private readonly MahasiswaService $service) {}

    public function index()
    {
        return view('admin.mahasiswa.index', [
            'prodiList' => ProgramStudi::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function create()
    {
        return view('admin.mahasiswa.form', $this->formData());
    }

    public function store(MahasiswaRequest $request): JsonResponse
    {
        $mhs = $this->service->createWithRelations($request->validated());

        return response()->json([
            'ok' => true,
            'message' => 'Mahasiswa berhasil ditambahkan.',
            'redirect' => route('admin.mahasiswa.index'),
            'data' => ['id' => $mhs->id],
        ]);
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['alamat', 'pendidikan', 'keuangan', 'orangtua', 'pilihanProdi']);

        return view('admin.mahasiswa.form', $this->formData($mahasiswa));
    }

    public function update(MahasiswaRequest $request, Mahasiswa $mahasiswa): JsonResponse
    {
        $this->service->updateWithRelations($mahasiswa, $request->validated());

        return response()->json([
            'ok' => true,
            'message' => 'Data mahasiswa berhasil diperbarui.',
            'redirect' => route('admin.mahasiswa.index'),
        ]);
    }

    public function datatable()
    {
        return DataTables::eloquent($this->service->query())
            ->addColumn('jenjang_label', fn (Mahasiswa $m) => $m->jenjangStudi?->singkatan ?? '-')
            ->addColumn('jalur_label', fn (Mahasiswa $m) => $m->jalurPendaftaran?->nama ?? '-')
            ->addColumn('prodi_pilihan', fn (Mahasiswa $m) => $m->pilihanProdi
                ->map(fn ($p) => $p->programStudi?->singkatan ?? $p->programStudi?->nama)
                ->filter()->implode(', ') ?: '-')
            ->addColumn('status_label', fn (Mahasiswa $m) => $this->statusBadge($m))
            ->addColumn('konfirmasi_label', fn (Mahasiswa $m) => $m->tgl_konfirmasi_akun
                ? '<span class="badge badge-success"><i class="dw dw-check"></i> Aktif</span>'
                : '<span class="badge badge-warning">Belum Aktif</span>')
            ->addColumn('action', fn (Mahasiswa $m) => view('admin.mahasiswa.partials.action', ['row' => $m])->render())
            ->editColumn('tgl_daftar', fn (Mahasiswa $m) => $m->tgl_daftar?->format('d M Y'))
            ->rawColumns(['action', 'status_label', 'konfirmasi_label'])
            ->toJson();
    }

    public function show(Mahasiswa $mahasiswa): JsonResponse
    {
        $mahasiswa->load([
            'jenjangStudi:id,nama,singkatan',
            'jalurPendaftaran:id,nama',
            'agama:id,nama',
            'darah:id,golongan',
            'statusNikah:id,nama',
            'wargaNegara:id,nama',
            'alamat',
            'pendidikan.smta:id,nama',
            'pendidikan.jurusanSmta:id,nama',
            'orangtua.pekerjaan:id,nama',
            'orangtua.penghasilan:id,nama',
            'pilihanProdi.programStudi:id,nama,singkatan',
            'seleksi.prodiLulus:id,nama,singkatan',
            'keuangan.sumberDana:id,nama',
        ]);

        return response()->json(['ok' => true, 'data' => $mahasiswa]);
    }

    public function toggleBlock(Mahasiswa $mahasiswa): JsonResponse
    {
        $m = $this->service->toggleBlock($mahasiswa);

        return response()->json([
            'ok' => true,
            'message' => $m->block ? 'Mahasiswa diblokir.' : 'Mahasiswa diaktifkan.',
        ]);
    }

    public function konfirmasiAkun(Request $request, Mahasiswa $mahasiswa): JsonResponse
    {
        if ($mahasiswa->tgl_konfirmasi_akun) {
            return response()->json(['ok' => false, 'message' => 'Akun sudah aktif sebelumnya.'], 422);
        }

        $mahasiswa->update([
            'tgl_konfirmasi_akun' => now(),
            'user_konfirmasi_akun_id' => $request->user()->id,
        ]);

        return response()->json(['ok' => true, 'message' => 'Akun '.$mahasiswa->nama_lengkap.' berhasil diaktifkan.']);
    }

    public function verifikasiBerkas(Request $request, Mahasiswa $mahasiswa): JsonResponse
    {
        $data = $request->validate(['approved' => ['required', 'boolean']]);
        $this->service->verifikasiBerkas($mahasiswa, $request->user()->id, (bool) $data['approved']);

        return response()->json([
            'ok' => true,
            'message' => $data['approved'] ? 'Berkas terverifikasi.' : 'Verifikasi berkas dicabut.',
        ]);
    }

    public function impersonate(Mahasiswa $mahasiswa): RedirectResponse
    {
        session([
            'impersonating' => true,
            'impersonating_admin_id' => auth()->id(),
        ]);

        Auth::guard('mahasiswa')->login($mahasiswa);

        return redirect()->route('camaba.dashboard');
    }

    public function inputSeleksi(Request $request, Mahasiswa $mahasiswa): JsonResponse
    {
        $data = $request->validate([
            'status_seleksi' => ['required', 'string', 'in:LULUS,TIDAK,CADANGAN'],
            'prodi_lulus_id' => ['nullable', 'integer', 'exists:program_studis,id'],
        ]);

        $this->service->inputSeleksi(
            $mahasiswa,
            $request->user()->id,
            $data['status_seleksi'],
            $data['prodi_lulus_id'] ?? null
        );

        return response()->json(['ok' => true, 'message' => 'Hasil seleksi tersimpan.']);
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(?Mahasiswa $mahasiswa = null): array
    {
        return [
            'isEdit' => (bool) $mahasiswa,
            'mahasiswa' => $mahasiswa,
            'agamaList' => Agama::orderBy('nama')->get(['id', 'nama']),
            'darahList' => Darah::orderBy('id')->get(['id', 'golongan']),
            'statusNikahList' => StatusNikah::orderBy('id')->get(['id', 'nama']),
            'wargaNegaraList' => WargaNegara::orderBy('nama')->get(['id', 'nama']),
            'jenjangPendidikanList' => JenjangPendidikan::orderBy('id')->get(['id', 'nama']),
            'pekerjaanList' => Pekerjaan::orderBy('nama')->get(['id', 'nama']),
            'penghasilanList' => Penghasilan::orderBy('id')->get(['id', 'nama']),
            'sumberDanaList' => SumberDana::orderBy('id')->get(['id', 'nama']),
            'jurusanSmtaList' => JurusanSmta::orderBy('nama')->get(['id', 'nama']),
            'jenjangStudiList' => JenjangStudi::orderBy('nama')->get(['id', 'nama']),
            'jalurList' => JalurPendaftaran::orderBy('nama')->get(['id', 'nama']),
            'prodiList' => ProgramStudi::orderBy('nama')->get(['id', 'nama']),
        ];
    }

    private function statusBadge(Mahasiswa $m): string
    {
        $s = $m->seleksi;
        if (! $s || ! $s->status_seleksi) {
            return '<span class="badge badge-secondary">Belum Diseleksi</span>';
        }
        $map = [
            'LULUS' => 'badge-success',
            'TIDAK' => 'badge-danger',
            'CADANGAN' => 'badge-warning',
        ];
        $cls = $map[$s->status_seleksi] ?? 'badge-info';

        return "<span class=\"badge {$cls}\">{$s->status_seleksi}</span>";
    }
}
