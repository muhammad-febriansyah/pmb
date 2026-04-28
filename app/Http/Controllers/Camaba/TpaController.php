<?php

namespace App\Http\Controllers\Camaba;

use App\Http\Controllers\Controller;
use App\Models\TpaAttempt;
use App\Models\TpaSetting;
use App\Models\TpaSoal;
use App\Services\TpaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TpaController extends Controller
{
    public function __construct(private readonly TpaService $service) {}

    public function intro(Request $request)
    {
        $mhs = $request->user('mahasiswa');
        $setting = TpaSetting::current();
        $terakhir = $this->service->attemptTerakhir($mhs);

        // Sudah selesai → langsung ke hasil
        if ($terakhir?->selesai) {
            return redirect()->route('camaba.tpa.hasil');
        }

        // Ada attempt berjalan → resume
        if ($terakhir && ! $terakhir->selesai) {
            return redirect()->route('camaba.tpa.test');
        }

        return view('camaba.tpa.intro', [
            'setting' => $setting,
            'soalAktif' => TpaSoal::query()->where('aktif', true)->count(),
        ]);
    }

    public function start(Request $request): RedirectResponse
    {
        $mhs = $request->user('mahasiswa');
        $setting = TpaSetting::current();

        if (! $setting->aktif) {
            return back()->with('flash_warning', 'Tes TPA sedang ditutup oleh panitia.');
        }

        if ($this->service->attemptTerakhir($mhs)) {
            return redirect()->route('camaba.tpa.test');
        }

        $this->service->generateSoalUntuk($mhs);

        return redirect()->route('camaba.tpa.test');
    }

    public function test(Request $request)
    {
        $mhs = $request->user('mahasiswa');
        $attempt = $this->service->attemptBerjalan($mhs);

        if (! $attempt) {
            $terakhir = $this->service->attemptTerakhir($mhs);
            if ($terakhir?->selesai) {
                return redirect()->route('camaba.tpa.hasil');
            }

            return redirect()->route('camaba.tpa.intro');
        }

        $setting = TpaSetting::current();
        $sisa = $this->service->sisaWaktuDetik($attempt, $setting);

        // Auto-submit jika waktu sudah habis
        if ($sisa <= 0) {
            $this->service->selesaikan($attempt, $attempt->jawaban ?? []);

            return redirect()->route('camaba.tpa.hasil')
                ->with('flash_warning', 'Waktu pengerjaan sudah habis, jawaban Anda otomatis disimpan.');
        }

        $soalList = TpaSoal::query()
            ->whereIn('id', $attempt->soal_ids)
            ->get(['id', 'soal', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e'])
            ->keyBy('id');

        // Ordered by soal_ids order (bukan by id)
        $soalOrdered = collect($attempt->soal_ids)
            ->map(fn ($id) => $soalList->get($id))
            ->filter()
            ->values();

        return view('camaba.tpa.test', [
            'attempt' => $attempt,
            'setting' => $setting,
            'soalList' => $soalOrdered,
            'sisaDetik' => $sisa,
            'jawaban' => $attempt->jawaban ?? [],
        ]);
    }

    public function jawab(Request $request): JsonResponse
    {
        $mhs = $request->user('mahasiswa');
        $attempt = $this->service->attemptBerjalan($mhs);

        if (! $attempt) {
            return response()->json(['ok' => false, 'message' => 'Tidak ada tes berjalan.'], 422);
        }

        $data = $request->validate([
            'jawaban' => ['required', 'array'],
            'jawaban.*' => ['nullable', 'string', 'in:A,B,C,D,E'],
        ]);

        $this->service->simpanJawabanParsial($attempt, $data['jawaban']);

        return response()->json([
            'ok' => true,
            'sisa_detik' => $this->service->sisaWaktuDetik($attempt, TpaSetting::current()),
        ]);
    }

    public function submit(Request $request): JsonResponse
    {
        $mhs = $request->user('mahasiswa');
        $attempt = $this->service->attemptBerjalan($mhs);

        if (! $attempt) {
            return response()->json(['ok' => false, 'message' => 'Tidak ada tes berjalan.'], 422);
        }

        $data = $request->validate([
            'jawaban' => ['nullable', 'array'],
            'jawaban.*' => ['nullable', 'string', 'in:A,B,C,D,E'],
        ]);

        $this->service->selesaikan($attempt, $data['jawaban'] ?? ($attempt->jawaban ?? []));

        return response()->json([
            'ok' => true,
            'message' => 'Tes selesai. Mengarahkan ke halaman hasil...',
            'redirect' => route('camaba.tpa.hasil'),
        ]);
    }

    public function hasil(Request $request)
    {
        $mhs = $request->user('mahasiswa');
        $attempt = $this->service->attemptTerakhir($mhs);

        if (! $attempt) {
            return redirect()->route('camaba.tpa.intro');
        }

        if (! $attempt->selesai) {
            return redirect()->route('camaba.tpa.test');
        }

        $setting = TpaSetting::current();
        $lulus = (float) $attempt->nilai >= (float) $setting->nilai_minimal;

        return view('camaba.tpa.hasil', [
            'attempt' => $attempt,
            'setting' => $setting,
            'lulus' => $lulus,
            'jumlahSoal' => count($attempt->soal_ids),
        ]);
    }
}
