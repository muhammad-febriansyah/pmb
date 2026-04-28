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
        $data = $request->except(['_token']);
        
        DB::transaction(function () use ($data) {
            foreach ($data as $option => $value) {
                Setting::where('options', $option)->update(['value' => $value]);
            }
        });

        return response()->json([
            'ok' => true,
            'message' => 'Pengaturan aplikasi berhasil diperbarui.'
        ]);
    }
}
