<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllGrouped();

        return view('admin.setting.index', compact('settings'));
    }

    public function update(Request $request): JsonResponse
    {
        DB::transaction(function () use ($request) {
            Setting::all()->each(function (Setting $setting) use ($request) {
                $key = $setting->options;

                if ($request->hasFile($key)) {
                    $path = $request->file($key)->store('settings', 'public');
                    $setting->value = basename($path);
                    $setting->save();
                } elseif ($request->exists($key)) {
                    $setting->value = $request->input($key) ?? '';
                    $setting->save();
                }
            });
        });

        return response()->json([
            'ok' => true,
            'message' => 'Pengaturan aplikasi berhasil diperbarui.',
        ]);
    }
}
