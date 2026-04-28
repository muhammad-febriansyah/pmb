<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('auth.login');
    }

    public function attempt(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $user = User::where($field, $data['login'])->first();

        if (! $user || $user->block) {
            throw ValidationException::withMessages([
                'login' => 'Akun tidak ditemukan atau diblokir.',
            ]);
        }

        if (! $this->passwordMatches($user, $data['password'])) {
            throw ValidationException::withMessages([
                'login' => 'Kombinasi username/password salah.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $target = $request->session()->pull('url.intended', route('admin.dashboard'));

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'redirect' => $target]);
        }

        return redirect($target);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }


    private function passwordMatches(User $user, string $plain): bool
    {
        // Cek MD5 legacy DULU sebelum Hash::check, karena Hash::check bisa throw
        // RuntimeException kalau hash bukan format bcrypt.
        if ($this->isLegacyMd5($user->password) && hash_equals($user->password, md5($plain))) {
            $user->forceFill(['password' => Hash::make($plain)])->save();

            return true;
        }

        return Hash::check($plain, $user->password);
    }

    private function isLegacyMd5(string $hash): bool
    {
        return strlen($hash) === 32 && ctype_xdigit($hash);
    }
}
