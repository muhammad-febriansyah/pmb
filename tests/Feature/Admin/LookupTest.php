<?php

use App\Models\Smta;
use App\Models\Wilayah;

beforeEach(function () {
    $this->actingAs(makeAdmin());
});

it('GET admin/lookup/smta returns matching schools by name', function () {
    Smta::query()->where('aktif', false)->update(['aktif' => true]);
    $sample = Smta::query()->where('aktif', true)->first();

    $needle = mb_substr($sample->nama, 0, min(4, mb_strlen($sample->nama)));

    $res = $this->getJson(route('admin.lookup.smta', ['q' => $needle]))
        ->assertOk()
        ->assertJsonStructure(['results' => [['id', 'text']]]);

    expect(count($res->json('results')))->toBeGreaterThan(0);
});

it('GET admin/lookup/wilayah filters by level', function () {
    // level 2 = kab/kota berdasarkan data sebenarnya
    $kabKota = Wilayah::query()->where('level', 2)->first();
    expect($kabKota)->not->toBeNull('Tidak ada wilayah level 2 (kab/kota) — apakah importer wilayah sudah jalan?');

    $needle = mb_substr($kabKota->nama, max(0, mb_strpos($kabKota->nama, ' ') ?: 0), 4);

    $res = $this->getJson(route('admin.lookup.wilayah', ['q' => trim($needle), 'level' => 2]))
        ->assertOk()
        ->assertJsonStructure(['results' => [['id', 'text']]]);

    expect(count($res->json('results')))->toBeGreaterThan(0);
});

it('GET admin/lookup/mahasiswa searches by no_peserta / nama / email', function () {
    $mhs = makeCamaba(['nama_lengkap' => 'Searchable Camaba '.uniqid()]);

    $res = $this->getJson(route('admin.lookup.mahasiswa', ['q' => 'Searchable']))
        ->assertOk();

    $ids = collect($res->json('results'))->pluck('id')->all();
    expect($ids)->toContain($mhs->id);
});

it('camaba lookup endpoints work for active camaba', function () {
    auth()->logout();
    $this->actingAs(makeCamaba(['tgl_konfirmasi_akun' => now()]), 'mahasiswa');

    $this->getJson(route('camaba.lookup.smta', ['q' => 'a']))->assertOk();
    $this->getJson(route('camaba.lookup.wilayah', ['q' => 'a', 'level' => 2]))->assertOk();
});

it('camaba lookup blocked for camaba without aktif status', function () {
    auth()->logout();
    $this->actingAs(makeCamaba(['tgl_konfirmasi_akun' => null]), 'mahasiswa');

    $this->get(route('camaba.lookup.smta', ['q' => 'a']))
        ->assertRedirect(route('camaba.dashboard'));
});
