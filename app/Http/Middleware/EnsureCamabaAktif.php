<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pastikan akun camaba sudah aktif (sudah konfirmasi pembayaran formulir) sebelum
 * akses tahap 3+ (login OK tapi tahap berikutnya butuh akun aktif).
 */
class EnsureCamabaAktif
{
    public function handle(Request $request, Closure $next): Response
    {
        $mhs = $request->user('mahasiswa');

        if (! $mhs) {
            return redirect()->route('camaba.login');
        }

        if ($mhs->tgl_konfirmasi_akun === null) {
            return redirect()
                ->route('camaba.dashboard')
                ->with('flash_warning', 'Akun Anda belum aktif. Silakan selesaikan pembayaran formulir terlebih dahulu.');
        }

        return $next($request);
    }
}
