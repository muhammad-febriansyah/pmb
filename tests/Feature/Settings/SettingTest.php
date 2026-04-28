<?php

use App\Models\Mahasiswa;
use App\Models\Setting;

it('Setting::getValue uses cache (single query for repeated reads)', function () {
    Setting::flushCache();
    Setting::setValue('test_key', 'hello', 'general');

    \DB::flushQueryLog();
    \DB::enableQueryLog();
    Setting::getValue('test_key');
    Setting::getValue('test_key');
    Setting::getValue('test_key');
    $queries = \DB::getQueryLog();
    \DB::disableQueryLog();

    // Hanya 1 query (yang pertama load + cache); call selanjutnya hit cache.
    expect(count($queries))->toBeLessThanOrEqual(1);
});

it('Setting::setValue saves and invalidates cache', function () {
    Setting::setValue('my_test_setting', 'aaa', 'config');
    expect(Setting::getValue('my_test_setting'))->toBe('aaa');

    Setting::setValue('my_test_setting', 'bbb', 'config');
    expect(Setting::getValue('my_test_setting'))->toBe('bbb');
});

it('Setting::getValue returns default when key missing', function () {
    expect(Setting::getValue('nonexistent_xx_'.uniqid(), 'fallback'))->toBe('fallback');
});

it('camaba register is gated by camaba_registration setting', function () {
    Setting::setValue('camaba_registration', 'N');

    $this->get(route('camaba.register'))
        ->assertOk()
        ->assertSee('Pendaftaran Ditutup');

    $this->post(route('camaba.register.attempt'), [
        'nama_lengkap' => 'X',
        'email' => 'x'.uniqid().'@test.x',
        'no_wa' => '0811',
        'password' => 'rahasia12',
        'password_confirmation' => 'rahasia12',
        'jenjang_studi_id' => \App\Models\JenjangStudi::query()->first()->id,
        'jalur_pendaftaran_id' => \App\Models\JalurPendaftaran::query()->first()->id,
    ])->assertSessionHasErrors('email');

    // Re-open
    Setting::setValue('camaba_registration', 'Y');
    $this->get(route('camaba.register'))
        ->assertOk()
        ->assertDontSee('Pendaftaran Ditutup');
});

it('camaba register uses tahun_ajaran_aktif & gelombang_aktif from setting', function () {
    Setting::setValue('tahun_ajaran_aktif', '2027', 'config');
    Setting::setValue('gelombang_aktif', '3', 'config');
    Setting::setValue('camaba_registration', 'Y');

    $email = 'gelombang-'.uniqid().'@test.x';
    $this->post(route('camaba.register.attempt'), [
        'nama_lengkap' => 'X',
        'email' => $email,
        'no_wa' => '0811',
        'password' => 'rahasia12',
        'password_confirmation' => 'rahasia12',
        'jenjang_studi_id' => \App\Models\JenjangStudi::query()->first()->id,
        'jalur_pendaftaran_id' => \App\Models\JalurPendaftaran::query()->first()->id,
    ])->assertRedirect();

    $mhs = Mahasiswa::where('email', $email)->first();
    expect((int) $mhs->tahun_ajaran)->toBe(2027)
        ->and((int) $mhs->gelombang_daftar)->toBe(3);
});

it('generateVADaftarUlang uses du_batas_hari from setting when not specified', function () {
    Setting::setValue('du_batas_hari', '14', 'daftar_ulang');
    $service = app(\App\Services\MahasiswaService::class);
    $mhs = makeCamaba();

    $service->generateVADaftarUlang($mhs);

    $seleksi = \App\Models\MahasiswaSeleksi::where('mahasiswa_id', $mhs->id)->first();
    expect($seleksi->batas_bayar_daftarulang)->not->toBeNull();
    // Within ~14 days from now (allow some slack)
    $diffDays = abs($seleksi->batas_bayar_daftarulang->diffInDays(now()));
    expect($diffDays)->toBeGreaterThan(13)->toBeLessThan(15);
});

it('admin can update setting via POST', function () {
    $this->actingAs(makeAdmin());

    $this->post(route('admin.setting.update'), [
        'web_name' => 'New Institusi Name',
        'panitia_wa' => '08999999999',
    ])->assertOk()->assertJson(['ok' => true]);

    expect(Setting::getValue('web_name'))->toBe('New Institusi Name')
        ->and(Setting::getValue('panitia_wa'))->toBe('08999999999');
});
