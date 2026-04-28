<?php

namespace App\Http\Controllers\Camaba;

use App\Http\Controllers\Controller;
use App\Models\JalurPendaftaran;
use App\Models\JenjangStudi;
use App\Models\Mahasiswa;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('camaba.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $mhs = Mahasiswa::where('email', $data['email'])->first();
        if (! $mhs || $mhs->block) {
            throw ValidationException::withMessages([
                'email' => 'Akun tidak ditemukan atau diblokir.',
            ]);
        }

        if (! $this->passwordMatches($mhs, $data['password'])) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        Auth::guard('mahasiswa')->login($mhs, $request->boolean('remember'));
        $request->session()->regenerate();

        $target = $request->session()->pull('url.intended', route('camaba.dashboard'));

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'redirect' => $target]);
        }

        return redirect($target);
    }

    public function showRegister()
    {
        if (! $this->registrationOpen()) {
            return view('camaba.auth.registration-closed', [
                'panitiaWa' => Setting::getValue('panitia_wa'),
                'panitiaEmail' => Setting::getValue('panitia_email'),
            ]);
        }

        return view('camaba.auth.register', [
            'jenjangList' => JenjangStudi::query()->orderBy('nama')->get(['id', 'nama']),
            'jalurList' => JalurPendaftaran::query()->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function register(Request $request)
    {
        if (! $this->registrationOpen()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Pendaftaran sedang ditutup.'], 403);
            }

            return back()->withErrors(['email' => 'Pendaftaran sedang ditutup.']);
        }

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('mahasiswa', 'email')],
            'password' => ['required', 'string', 'min:6', 'max:60', 'confirmed'],
            'jenjang_studi_id' => ['required', 'integer', 'exists:jenjang_studis,id'],
            'jalur_pendaftaran_id' => ['required', 'integer', 'exists:jalur_pendaftarans,id'],
            'no_wa' => ['required', 'string', 'max:16'],
        ]);

        $mhs = Mahasiswa::create([
            ...$data,
            'tahun_ajaran' => (int) Setting::getValue('tahun_ajaran_aktif', date('Y')),
            'gelombang_daftar' => (int) Setting::getValue('gelombang_aktif', 1),
            'tgl_daftar' => now(),
            'no_peserta' => $this->generateNoPeserta(),
            'block' => false,
        ]);

        Auth::guard('mahasiswa')->login($mhs);
        $request->session()->regenerate();

        $request->session()->flash('flash_success', 'Akun berhasil dibuat. Lanjutkan dengan pembayaran formulir.');

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'redirect' => route('camaba.dashboard'),
                'no_peserta' => $mhs->no_peserta,
            ]);
        }

        return redirect()->route('camaba.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('mahasiswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('camaba.login');
    }

    public function impersonateExit(Request $request)
    {
        Auth::guard('mahasiswa')->logout();
        session()->forget(['impersonating', 'impersonating_admin_id']);

        return redirect()->route('admin.mahasiswa.index');
    }

    private function passwordMatches(Mahasiswa $mhs, string $plain): bool
    {
        // Cek MD5 legacy DULU sebelum Hash::check, karena Hash::check bisa throw
        // RuntimeException kalau hash bukan format bcrypt.
        if ($this->isLegacyMd5($mhs->password) && hash_equals($mhs->password, md5($plain))) {
            $mhs->forceFill(['password' => Hash::make($plain)])->save();

            return true;
        }

        return Hash::check($plain, $mhs->password);
    }

    private function isLegacyMd5(string $hash): bool
    {
        return strlen($hash) === 32 && ctype_xdigit($hash);
    }

    private function registrationOpen(): bool
    {
        return Setting::getValue('camaba_registration', 'Y') === 'Y';
    }

    /**
     * Format: YY + tahun ajaran 2 digit + sequence 8 digit incremental.
     */
    private function generateNoPeserta(): string
    {
        $prefix = date('y');
        $last = Mahasiswa::query()
            ->where('no_peserta', 'like', $prefix.'%')
            ->orderByDesc('no_peserta')
            ->value('no_peserta');

        $seq = $last ? ((int) substr($last, 2)) + 1 : 1;

        return $prefix.str_pad((string) $seq, 8, '0', STR_PAD_LEFT);
    }
}
