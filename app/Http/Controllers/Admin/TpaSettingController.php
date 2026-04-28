<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TpaSetting;
use App\Models\TpaSoal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TpaSettingController extends Controller
{
    public function index()
    {
        return view('admin.tpa.setting.index', [
            'setting' => TpaSetting::current(),
            'soalAktif' => TpaSoal::query()->where('aktif', true)->count(),
            'soalTotal' => TpaSoal::query()->count(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'jumlah_soal' => ['required', 'integer', 'min:1', 'max:200'],
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:600'],
            'nilai_minimal' => ['required', 'numeric', 'min:0', 'max:100'],
            'aktif' => ['boolean'],
            'info' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['aktif'] = $request->boolean('aktif');

        $setting = TpaSetting::current();
        $setting->update($data);

        return response()->json(['ok' => true, 'message' => 'Pengaturan TPA disimpan.']);
    }
}
