@extends('layouts.auth-camaba')

@section('title', 'Masuk Portal Camaba')

@section('brand-title')
    Selamat datang <em>kembali</em>, calon pemimpin masa depan.
@endsection

@section('brand-lead')
    Masuk ke portal camaba untuk lanjut ke tahap berikutnya — pengisian biodata, tes TPA, wawancara, hingga daftar ulang.
@endsection

@section('form')
    <div class="af-head">
        <span class="af-eyebrow">Portal Camaba</span>
        <h1 class="af-title">Masuk ke akun Anda</h1>
        <p class="af-sub">Lanjutkan proses pendaftaran tepat di mana Anda meninggalkannya.</p>
    </div>

    <form id="loginForm" action="{{ route('camaba.login.attempt') }}" method="POST" novalidate>
        @csrf

        <div class="field">
            <label for="email">Email <span class="req">*</span></label>
            <div class="input-wrap has-icon">
                <span class="ic-l"><svg class="icon"><use href="#i-mail"/></svg></span>
                <input type="email" id="email" name="email" required autofocus
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="email">
            </div>
            <small class="err-msg"></small>
        </div>

        <div class="field">
            <label for="password">
                <span>Password <span class="req">*</span></span>
                <span class="hint">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pmb->panitia_wa ?? '6281144441965') }}" target="_blank">Lupa password?</a>
                </span>
            </label>
            <div class="input-wrap has-icon has-toggle">
                <span class="ic-l"><svg class="icon"><use href="#i-lock"/></svg></span>
                <input type="password" id="password" name="password" required
                    placeholder="Masukkan password Anda"
                    autocomplete="current-password">
                <button type="button" class="pw-toggle" data-target="#password" aria-label="Tampilkan password">
                    <svg class="icon icon-eye"><use href="#i-eye"/></svg>
                    <svg class="icon icon-eye-off"><use href="#i-eye-off"/></svg>
                </button>
            </div>
            <small class="err-msg"></small>
        </div>

        <div class="check-row">
            <label class="check">
                <input type="checkbox" name="remember" value="1">
                <span class="box"></span>
                Ingat saya di perangkat ini
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            <span class="spinner"></span>
            <span class="btn-label">Masuk Sekarang</span>
            <svg class="icon icon-arrow-r"><use href="#i-arrow-r"/></svg>
        </button>
    </form>

    <div class="auth-foot">
        Belum punya akun camaba?
        <a href="{{ route('camaba.register') }}">Daftar di sini</a>
    </div>
@endsection

@push('scripts')
<script>
    ajaxAuthForm(document.getElementById('loginForm'), {
        onSuccess(data) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil masuk',
                text: 'Mengalihkan ke dashboard...',
                timer: 900,
                showConfirmButton: false,
                timerProgressBar: true,
            }).then(() => {
                window.location.href = data.redirect || '{{ route('camaba.dashboard') }}';
            });
        }
    });
</script>
@endpush
