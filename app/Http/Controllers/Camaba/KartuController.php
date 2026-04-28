<?php

namespace App\Http\Controllers\Camaba;

use App\Http\Controllers\Controller;
use App\Services\KartuPesertaService;
use Illuminate\Http\Request;

class KartuController extends Controller
{
    public function __construct(private readonly KartuPesertaService $service) {}

    public function __invoke(Request $request)
    {
        return $this->service->render($request->user('mahasiswa'));
    }
}
