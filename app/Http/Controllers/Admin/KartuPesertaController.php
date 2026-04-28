<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Services\KartuPesertaService;

class KartuPesertaController extends Controller
{
    public function __construct(private readonly KartuPesertaService $service) {}

    public function show(Mahasiswa $mahasiswa)
    {
        return $this->service->render($mahasiswa);
    }
}
