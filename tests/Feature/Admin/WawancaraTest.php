<?php

use App\Models\MahasiswaSeleksi;
use App\Models\Wawancara;
use App\Services\WawancaraService;

beforeEach(function () {
    $this->actingAs(makeAdmin());
});

it('WawancaraService::jadwalkan creates wawancara + flags seleksi', function () {
    $service = app(WawancaraService::class);
    $mhs = makeCamaba();

    $w = $service->jadwalkan($mhs, '2026-06-15', 'OFFLINE');

    expect($w)->toBeInstanceOf(Wawancara::class)
        ->and($w->mahasiswa_id)->toBe($mhs->id)
        ->and($w->jadwal_tanggal->format('Y-m-d'))->toBe('2026-06-15')
        ->and($w->via)->toBe('OFFLINE');

    $seleksi = MahasiswaSeleksi::where('mahasiswa_id', $mhs->id)->first();
    expect($seleksi->jadwal_wawancara)->toBeTrue();
});

it('WawancaraService::jadwalkan is idempotent (updateOrCreate)', function () {
    $service = app(WawancaraService::class);
    $mhs = makeCamaba();

    $w1 = $service->jadwalkan($mhs, '2026-06-15', 'OFFLINE');
    $w2 = $service->jadwalkan($mhs, '2026-06-20', 'ONLINE');

    expect($w1->id)->toBe($w2->id)
        ->and($w2->via)->toBe('ONLINE')
        ->and($w2->jadwal_tanggal->format('Y-m-d'))->toBe('2026-06-20');

    expect(Wawancara::where('mahasiswa_id', $mhs->id)->count())->toBe(1);
});

it('WawancaraService::inputNilai sets selesai + nilai + penilai', function () {
    $service = app(WawancaraService::class);
    $admin = makeAdmin();
    $mhs = makeCamaba();
    $w = $service->jadwalkan($mhs, '2026-06-15', 'OFFLINE');

    $w = $service->inputNilai($w, 85, 'Bagus.', $admin->id);

    expect($w->selesai)->toBeTrue()
        ->and($w->nilai)->toBe(85)
        ->and($w->user_penilai_id)->toBe($admin->id)
        ->and($w->tanggal_penilaian)->not->toBeNull();
});

it('WawancaraService::batalkan deletes wawancara + unflags seleksi', function () {
    $service = app(WawancaraService::class);
    $mhs = makeCamaba();
    $w = $service->jadwalkan($mhs, '2026-06-15', 'OFFLINE');
    $wId = $w->id;

    $service->batalkan($w);

    expect(Wawancara::find($wId))->toBeNull()
        ->and(MahasiswaSeleksi::where('mahasiswa_id', $mhs->id)->first()->jadwal_wawancara)->toBeFalse();
});

it('admin POST wawancara/store creates jadwal', function () {
    $mhs = makeCamaba();

    $this->postJson(route('admin.wawancara.store'), [
        'mahasiswa_id' => $mhs->id,
        'jadwal_tanggal' => '2026-06-15',
        'via' => 'OFFLINE',
    ])->assertOk();

    expect(Wawancara::where('mahasiswa_id', $mhs->id)->exists())->toBeTrue();
});

it('admin POST wawancara/store rejects duplicate for same mhs', function () {
    $mhs = makeCamaba();
    Wawancara::create(['mahasiswa_id' => $mhs->id, 'jadwal_tanggal' => '2026-06-15', 'via' => 'OFFLINE']);

    $this->postJson(route('admin.wawancara.store'), [
        'mahasiswa_id' => $mhs->id,
        'jadwal_tanggal' => '2026-06-20',
        'via' => 'ONLINE',
    ])->assertStatus(422)
        ->assertJson(['ok' => false]);
});

it('admin POST input-nilai sets nilai + selesai', function () {
    $mhs = makeCamaba();
    $w = Wawancara::create(['mahasiswa_id' => $mhs->id, 'jadwal_tanggal' => '2026-06-15', 'via' => 'OFFLINE']);

    $this->postJson(route('admin.wawancara.input-nilai', $w), [
        'nilai' => 80,
        'catatan' => 'OK',
    ])->assertOk();

    $w->refresh();
    expect($w->nilai)->toBe(80)
        ->and($w->selesai)->toBeTrue();
});
