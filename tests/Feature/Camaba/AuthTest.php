<?php

use App\Models\JalurPendaftaran;
use App\Models\JenjangStudi;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Hash;

it('camaba register creates a new mahasiswa with auto-generated no_peserta', function () {
    $jenjang = JenjangStudi::query()->first();
    $jalur = JalurPendaftaran::query()->first();

    $email = 'register-test-'.uniqid().'@example.test';

    $this->post(route('camaba.register.attempt'), [
        'nama_lengkap' => 'Camaba Register Test',
        'email' => $email,
        'no_wa' => '08111111111',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
        'jenjang_studi_id' => $jenjang->id,
        'jalur_pendaftaran_id' => $jalur->id,
    ])->assertRedirect(route('camaba.dashboard'));

    $mhs = Mahasiswa::where('email', $email)->first();
    expect($mhs)->not->toBeNull()
        ->and($mhs->nama_lengkap)->toBe('Camaba Register Test')
        ->and($mhs->no_peserta)->toMatch('/^\d{2}\d{8}$/')
        ->and(Hash::check('rahasia123', $mhs->password))->toBeTrue()
        ->and(auth('mahasiswa')->id())->toBe($mhs->id);
});

it('camaba register rejects duplicate email', function () {
    $existing = makeCamaba();
    $jenjang = JenjangStudi::query()->first();
    $jalur = JalurPendaftaran::query()->first();

    $this->post(route('camaba.register.attempt'), [
        'nama_lengkap' => 'X',
        'email' => $existing->email,
        'no_wa' => '08111',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
        'jenjang_studi_id' => $jenjang->id,
        'jalur_pendaftaran_id' => $jalur->id,
    ])->assertSessionHasErrors('email');
});

it('camaba can login with bcrypt password', function () {
    $mhs = makeCamaba(['password' => Hash::make('mypass123')]);

    $this->post(route('camaba.login.attempt'), [
        'email' => $mhs->email,
        'password' => 'mypass123',
    ])->assertRedirect(route('camaba.dashboard'));

    expect(auth('mahasiswa')->id())->toBe($mhs->id);
});

it('camaba login rejects wrong password', function () {
    $mhs = makeCamaba(['password' => Hash::make('correct')]);

    $this->post(route('camaba.login.attempt'), [
        'email' => $mhs->email,
        'password' => 'wrong',
    ])->assertSessionHasErrors('email');

    expect(auth('mahasiswa')->check())->toBeFalse();
});

it('camaba login with legacy MD5 hash auto-rehashes to bcrypt', function () {
    $plain = 'oldpass123';
    $mhs = makeCamaba();
    // Bypass model 'hashed' cast — set raw MD5 langsung via DB seperti data legacy
    \DB::table('mahasiswa')->where('id', $mhs->id)->update(['password' => md5($plain)]);

    $this->post(route('camaba.login.attempt'), [
        'email' => $mhs->email,
        'password' => $plain,
    ])->assertRedirect(route('camaba.dashboard'));

    $mhs->refresh();
    expect(auth('mahasiswa')->id())->toBe($mhs->id)
        ->and($mhs->password)->not->toBe(md5($plain))
        ->and(Hash::check($plain, $mhs->password))->toBeTrue();
});

it('blocked camaba cannot login', function () {
    $mhs = makeCamaba(['password' => Hash::make('xx'), 'block' => true]);

    $this->post(route('camaba.login.attempt'), [
        'email' => $mhs->email,
        'password' => 'xx',
    ])->assertSessionHasErrors('email');
});

it('logout invalidates session', function () {
    $mhs = makeCamaba();
    $this->actingAs($mhs, 'mahasiswa');

    $this->post(route('camaba.logout'))->assertRedirect(route('camaba.login'));
    expect(auth('mahasiswa')->check())->toBeFalse();
});

it('guest accessing /camaba/dashboard redirects to camaba login (not admin login)', function () {
    $this->get(route('camaba.dashboard'))->assertRedirect(route('camaba.login'));
});
