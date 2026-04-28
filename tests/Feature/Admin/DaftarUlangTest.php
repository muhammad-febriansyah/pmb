<?php

use App\Models\MahasiswaSeleksi;
use App\Models\ProgramStudi;

beforeEach(function () {
    $this->actingAs(makeAdmin());
});

it('GET admin/daftar-ulang renders OK', function () {
    $this->get(route('admin.daftarulang.index'))->assertOk();
});

it('admin generate VA returns VA + kode unik in response', function () {
    $mhs = makeCamaba(['tahun_ajaran' => 2026]);

    $res = $this->postJson(route('admin.daftarulang.generate-va', $mhs), ['batas_hari' => 7])
        ->assertOk()
        ->assertJson(['ok' => true]);

    $va = $res->json('data.va');
    $kodeUnik = $res->json('data.kode_unik');
    expect($va)->toMatch('/^88810\d{4}\d{5}$/')
        ->and($kodeUnik)->toMatch('/^\d{3}$/');

    expect($mhs->fresh()->keuangan?->va)->toBe($va);
});

it('admin confirm DU sets daftar_ulang flag', function () {
    $mhs = makeCamaba();
    $prodi = ProgramStudi::query()->first();
    MahasiswaSeleksi::create([
        'mahasiswa_id' => $mhs->id,
        'status_seleksi' => 'LULUS',
        'prodi_lulus_id' => $prodi->id,
    ]);

    $this->postJson(route('admin.daftarulang.confirm', $mhs), ['status' => 1])
        ->assertOk()
        ->assertJson(['ok' => true]);

    expect($mhs->fresh()->seleksi->daftar_ulang)->toBeTrue();
});

it('admin DU datatable lists only LULUS peserta', function () {
    $lulusMhs = makeCamaba();
    MahasiswaSeleksi::create([
        'mahasiswa_id' => $lulusMhs->id,
        'status_seleksi' => 'LULUS',
    ]);

    $tidakMhs = makeCamaba();
    MahasiswaSeleksi::create([
        'mahasiswa_id' => $tidakMhs->id,
        'status_seleksi' => 'TIDAK',
    ]);

    $res = $this->getJson(route('admin.daftarulang.datatable').'?draw=1&start=0&length=1000')
        ->assertOk();

    $ids = collect($res->json('data'))->pluck('id')->all();
    expect($ids)->toContain($lulusMhs->id)
        ->not->toContain($tidakMhs->id);
});
