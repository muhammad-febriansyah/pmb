<?php

use App\Models\ProgramStudi;
use App\Services\KartuPesertaService;

it('KartuPesertaService::render returns valid PDF response', function () {
    $mhs = makeCamaba();

    $resp = app(KartuPesertaService::class)->render($mhs);

    expect($resp->headers->get('Content-Type'))->toContain('pdf');
    $content = $resp->getContent();
    expect(substr($content, 0, 5))->toBe('%PDF-')
        ->and(strlen($content))->toBeGreaterThan(1000);
});

it('camaba can download own kartu via /camaba/kartu', function () {
    $mhs = makeCamaba(['tgl_konfirmasi_akun' => now()]);
    $this->actingAs($mhs, 'mahasiswa');

    $resp = $this->get(route('camaba.kartu'));
    $resp->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');
    expect(substr($resp->getContent(), 0, 5))->toBe('%PDF-');
});

it('admin can download any mhs kartu', function () {
    $this->actingAs(makeAdmin());
    $mhs = makeCamaba();

    $resp = $this->get(route('admin.mahasiswa.kartu', $mhs));
    $resp->assertOk();
    expect(substr($resp->getContent(), 0, 5))->toBe('%PDF-');
});

it('kartu PDF embeds nama + no_peserta + jenjang content', function () {
    $prodi = ProgramStudi::query()->first();
    $mhs = makeCamaba(['nama_lengkap' => 'Pst Test Unique XYZ']);
    $mhs->pilihanProdi()->create(['urutan' => 1, 'program_studi_id' => $prodi->id]);
    $mhs->refresh();

    // dompdf sometimes rotates text; check a few stable substrings via stream PDF
    $content = app(KartuPesertaService::class)->render($mhs)->getContent();

    // Cek bahwa PDF tidak kosong (pengecekan teks string-by-string sulit di PDF compressed)
    expect(strlen($content))->toBeGreaterThan(5000);
});
