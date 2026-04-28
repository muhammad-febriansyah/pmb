<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StatistikService;

class DashboardController extends Controller
{
    public function __construct(private readonly StatistikService $statistik) {}

    public function __invoke()
    {
        return view('admin.dashboard', [
            'ringkasan' => $this->statistik->ringkasan(),
            'trendPendaftaran' => $this->statistik->trendPendaftaran(),
            'perJalur' => $this->statistik->perJalur(),
        ]);
    }
}
