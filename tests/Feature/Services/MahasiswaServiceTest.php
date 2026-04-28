<?php

use App\Models\Mahasiswa;
use App\Models\MahasiswaSeleksi;
use App\Models\ProgramStudi;
use App\Services\MahasiswaService;

it('createWithRelations creates mahasiswa + alamat + pendidikan + orangtua + pilihan prodi atomically', function () {
    $service = app(MahasiswaService::class);
    $prodi = ProgramStudi::query()->first();

    $data = [
        'email' => 'reg-test-'.uniqid().'@example.test',
        'nama_lengkap' => 'Test Service Create',
        'password' => 'secret123',
        'jenkel' => 'L',
        'tinggi' => '170',
        // alamat
        'alamat_asal' => 'Jl. Test No. 1',
        'alamat_asal_kelurahan' => 'Kelurahan A',
        // pendidikan
        'tahun_lulus' => 2020,
        'raport_matematika' => 85.5,
        // orangtua nested
        'orangtua' => [
            'ayah' => ['nama' => 'Bapak Test', 'telp' => '08111111111'],
            'ibu' => ['nama' => 'Ibu Test'],
        ],
        // pilihan prodi
        'pilihan_prodi' => [
            1 => $prodi->id,
        ],
    ];

    $mhs = $service->createWithRelations($data);

    expect($mhs)->toBeInstanceOf(Mahasiswa::class)
        ->and($mhs->nama_lengkap)->toBe('Test Service Create')
        ->and($mhs->alamat?->alamat_asal)->toBe('Jl. Test No. 1')
        ->and((int) $mhs->pendidikan?->tahun_lulus)->toBe(2020)
        ->and((float) $mhs->pendidikan?->raport_matematika)->toBe(85.5)
        ->and($mhs->orangtua->where('peran', 'ayah')->first()?->nama)->toBe('Bapak Test')
        ->and($mhs->orangtua->where('peran', 'ibu')->first()?->nama)->toBe('Ibu Test')
        ->and($mhs->pilihanProdi->where('urutan', 1)->first()?->program_studi_id)->toBe($prodi->id);
});

it('updateWithRelations updates main + replaces orangtua + replaces pilihan prodi', function () {
    $service = app(MahasiswaService::class);
    $mhs = makeCamaba();
    $prodiA = ProgramStudi::query()->first();
    $prodiB = ProgramStudi::query()->where('id', '!=', $prodiA->id)->first();

    // First save: ayah only, pilihan A
    $service->updateWithRelations($mhs, [
        'orangtua' => ['ayah' => ['nama' => 'Ayah Lama']],
        'pilihan_prodi' => [1 => $prodiA->id],
    ]);
    $mhs->refresh();
    expect($mhs->orangtua->pluck('peran')->all())->toBe(['ayah'])
        ->and($mhs->pilihanProdi->pluck('program_studi_id')->all())->toBe([$prodiA->id]);

    // Second save: ibu only (no ayah), pilihan B (no A)
    $service->updateWithRelations($mhs, [
        'orangtua' => ['ibu' => ['nama' => 'Ibu Baru']],
        'pilihan_prodi' => [2 => $prodiB->id],
    ]);
    $mhs->refresh();
    expect($mhs->orangtua->pluck('peran')->all())->toBe(['ibu'])
        ->and($mhs->pilihanProdi->pluck('program_studi_id')->all())->toBe([$prodiB->id]);
});

it('confirmDaftarUlang sets daftar_ulang flag + bayar + tgl + user', function () {
    $service = app(MahasiswaService::class);
    $admin = makeAdmin();
    $mhs = makeCamaba();

    $service->confirmDaftarUlang($mhs, $admin->id, true);

    $seleksi = MahasiswaSeleksi::where('mahasiswa_id', $mhs->id)->first();
    expect($seleksi)->not->toBeNull()
        ->and($seleksi->daftar_ulang)->toBeTrue()
        ->and($seleksi->bayar_daftarulang)->toBeTrue()
        ->and($seleksi->daftar_ulang_tgl)->not->toBeNull()
        ->and($seleksi->user_konfirmasi_daftar_ulang_id)->toBe($admin->id);

    // Cabut konfirmasi
    $service->confirmDaftarUlang($mhs, $admin->id, false);
    $seleksi->refresh();
    expect($seleksi->daftar_ulang)->toBeFalse()
        ->and($seleksi->daftar_ulang_tgl)->toBeNull()
        ->and($seleksi->user_konfirmasi_daftar_ulang_id)->toBeNull();
});

it('generateVADaftarUlang creates VA + kode_unik + batas bayar idempotently', function () {
    $service = app(MahasiswaService::class);
    $mhs = makeCamaba(['tahun_ajaran' => 2026]);

    $k1 = $service->generateVADaftarUlang($mhs, 7);
    expect($k1->va)->toMatch('/^88810\d{4}\d{5}$/')
        ->and($k1->kode_unik)->toMatch('/^\d{3}$/');

    // Re-call should be idempotent (same VA, same batas)
    $k2 = $service->generateVADaftarUlang($mhs, 7);
    expect($k2->va)->toBe($k1->va)
        ->and($k2->kode_unik)->toBe($k1->kode_unik);

    $seleksi = MahasiswaSeleksi::where('mahasiswa_id', $mhs->id)->first();
    expect($seleksi->batas_bayar_daftarulang)->not->toBeNull();
});

it('verifikasiBerkas sets flag + tgl + user, can also be revoked', function () {
    $service = app(MahasiswaService::class);
    $admin = makeAdmin();
    $mhs = makeCamaba();

    $service->verifikasiBerkas($mhs, $admin->id, true);
    $seleksi = MahasiswaSeleksi::where('mahasiswa_id', $mhs->id)->first();
    expect($seleksi->verifikasi_berkas)->toBeTrue()
        ->and($seleksi->user_konfirmasi_verifikasi_berkas_id)->toBe($admin->id);

    $service->verifikasiBerkas($mhs, $admin->id, false);
    $seleksi->refresh();
    expect($seleksi->verifikasi_berkas)->toBeFalse()
        ->and($seleksi->user_konfirmasi_verifikasi_berkas_id)->toBeNull();
});

it('inputSeleksi sets status + prodi lulus + petugas', function () {
    $service = app(MahasiswaService::class);
    $admin = makeAdmin();
    $mhs = makeCamaba();
    $prodi = ProgramStudi::query()->first();

    $service->inputSeleksi($mhs, $admin->id, 'LULUS', $prodi->id);
    $seleksi = MahasiswaSeleksi::where('mahasiswa_id', $mhs->id)->first();

    expect($seleksi->status_seleksi)->toBe('LULUS')
        ->and($seleksi->prodi_lulus_id)->toBe($prodi->id)
        ->and($seleksi->user_input_seleksi_id)->toBe($admin->id);
});

it('toggleBlock flips block flag', function () {
    $service = app(MahasiswaService::class);
    $mhs = makeCamaba(['block' => false]);

    $service->toggleBlock($mhs);
    expect($mhs->fresh()->block)->toBeTrue();

    $service->toggleBlock($mhs);
    expect($mhs->fresh()->block)->toBeFalse();
});
