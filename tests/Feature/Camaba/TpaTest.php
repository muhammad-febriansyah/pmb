<?php

use App\Models\TpaAttempt;
use App\Models\TpaSetting;
use App\Models\TpaSoal;
use App\Services\TpaService;

beforeEach(function () {
    // Pastikan ada bank soal aktif untuk test
    expect(TpaSoal::query()->where('aktif', true)->count())
        ->toBeGreaterThan(0, 'Pastikan importer TPA legacy sudah dijalankan.');
});

it('TpaService::generateSoalUntuk creates an attempt with shuffled soal_ids', function () {
    $service = app(TpaService::class);
    $mhs = makeCamaba();
    $setting = TpaSetting::current();

    $attempt = $service->generateSoalUntuk($mhs);

    expect($attempt)->toBeInstanceOf(TpaAttempt::class)
        ->and($attempt->mahasiswa_id)->toBe($mhs->id)
        ->and($attempt->selesai)->toBeFalse()
        ->and($attempt->tgl_mulai)->not->toBeNull();

    $soalIds = $attempt->soal_ids;
    $expected = min($setting->jumlah_soal, TpaSoal::where('aktif', true)->count());
    expect(count($soalIds))->toBe($expected);
});

it('TpaService::selesaikan calculates score correctly', function () {
    $service = app(TpaService::class);
    $mhs = makeCamaba();
    $attempt = $service->generateSoalUntuk($mhs);

    // Dapatkan kunci jawaban benar dari soal yang diberikan
    $soalMap = TpaSoal::query()
        ->whereIn('id', $attempt->soal_ids)
        ->get(['id', 'jawaban'])
        ->keyBy('id');

    // Jawab semua benar
    $jawaban = [];
    foreach ($soalMap as $id => $soal) {
        $jawaban[(string) $id] = $soal->jawaban;
    }

    $service->selesaikan($attempt, $jawaban);
    $attempt->refresh();

    expect($attempt->selesai)->toBeTrue()
        ->and($attempt->jml_benar)->toBe(count($attempt->soal_ids))
        ->and((float) $attempt->nilai)->toBe(100.0)
        ->and($mhs->fresh()->seleksi?->tes_tpa)->toBeTrue();
});

it('TpaService::selesaikan handles partial answers', function () {
    $service = app(TpaService::class);
    $mhs = makeCamaba();
    $attempt = $service->generateSoalUntuk($mhs);

    // Jawab 1 soal saja
    $firstSoalId = $attempt->soal_ids[0];
    $kunci = TpaSoal::find($firstSoalId)->jawaban;
    $service->selesaikan($attempt, [(string) $firstSoalId => $kunci]);
    $attempt->refresh();

    expect($attempt->jml_benar)->toBe(1)
        ->and((float) $attempt->nilai)->toBeGreaterThan(0)
        ->and((float) $attempt->nilai)->toBeLessThan(100);
});

it('TPA intro redirects to hasil if mhs already finished', function () {
    $mhs = makeCamaba(['tgl_konfirmasi_akun' => now()]);
    $service = app(TpaService::class);
    $attempt = $service->generateSoalUntuk($mhs);
    $service->selesaikan($attempt, []);

    $this->actingAs($mhs, 'mahasiswa')
        ->get(route('camaba.tpa.intro'))
        ->assertRedirect(route('camaba.tpa.hasil'));
});

it('TPA test page redirects to intro if no attempt exists', function () {
    $mhs = makeCamaba(['tgl_konfirmasi_akun' => now()]);

    $this->actingAs($mhs, 'mahasiswa')
        ->get(route('camaba.tpa.test'))
        ->assertRedirect(route('camaba.tpa.intro'));
});

it('TPA hasil page redirects to intro if no attempt yet', function () {
    $mhs = makeCamaba(['tgl_konfirmasi_akun' => now()]);

    $this->actingAs($mhs, 'mahasiswa')
        ->get(route('camaba.tpa.hasil'))
        ->assertRedirect(route('camaba.tpa.intro'));
});

it('TPA POST start creates attempt and redirects', function () {
    $mhs = makeCamaba(['tgl_konfirmasi_akun' => now()]);
    TpaSetting::current()->update(['aktif' => true]);

    $this->actingAs($mhs, 'mahasiswa')
        ->post(route('camaba.tpa.start'))
        ->assertRedirect(route('camaba.tpa.test'));

    expect(TpaAttempt::where('mahasiswa_id', $mhs->id)->exists())->toBeTrue();
});

it('TPA jawab AJAX saves partial answer', function () {
    $mhs = makeCamaba(['tgl_konfirmasi_akun' => now()]);
    $service = app(TpaService::class);
    $attempt = $service->generateSoalUntuk($mhs);

    $soalId = $attempt->soal_ids[0];
    $this->actingAs($mhs, 'mahasiswa')
        ->postJson(route('camaba.tpa.jawab'), [
            'jawaban' => [(string) $soalId => 'A'],
        ])
        ->assertOk()
        ->assertJson(['ok' => true]);

    $attempt->refresh();
    expect($attempt->jawaban[(string) $soalId])->toBe('A');
});
