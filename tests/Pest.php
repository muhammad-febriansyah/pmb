<?php

use App\Models\JalurPendaftaran;
use App\Models\JenjangStudi;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
| Pakai DatabaseTransactions agar test rollback otomatis tanpa truncate
| data MySQL existing (611 mahasiswa, 50 soal TPA, dll).
*/

pest()
    ->extend(TestCase::class)
    ->use(DatabaseTransactions::class)
    ->in('Feature');

pest()
    ->extend(TestCase::class)
    ->use(DatabaseTransactions::class)
    ->in('Unit');

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

/**
 * Buat user admin yang punya role superadmin.
 */
function makeAdmin(string $email = 'admin-test@example.com'): User
{
    $user = User::firstOrCreate(
        ['email' => $email],
        ['name' => 'Admin Test', 'username' => 'admin_test', 'password' => Hash::make('admin123')]
    );
    if (! $user->hasRole('superadmin')) {
        $user->assignRole('superadmin');
    }

    return $user;
}

/**
 * Buat camaba baru dengan email random.
 */
function makeCamaba(array $overrides = []): Mahasiswa
{
    $jenjang = JenjangStudi::query()->first();
    $jalur = JalurPendaftaran::query()->first();

    return Mahasiswa::create(array_merge([
        'email' => 'camaba-'.uniqid().'@example.test',
        'password' => Hash::make('secret'),
        'nama_lengkap' => 'Camaba Test',
        'no_peserta' => 'TST'.substr((string) microtime(true), -8),
        'tahun_ajaran' => (int) date('Y'),
        'tgl_daftar' => now(),
        'jenjang_studi_id' => $jenjang?->id,
        'jalur_pendaftaran_id' => $jalur?->id,
        'block' => false,
    ], $overrides));
}
