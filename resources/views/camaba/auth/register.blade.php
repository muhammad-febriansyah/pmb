@extends('layouts.auth-camaba')

@section('title', 'Daftar Camaba')
@section('card-class', 'wide')

@section('brand-title')
    Mulai <em>perjalananmu</em> jadi mahasiswa baru.
@endsection

@section('brand-lead')
    Buat akun camaba dalam 5 menit. Anda akan menerima nomor peserta unik dan akses penuh ke portal pendaftaran.
@endsection

@section('form')
    <div class="af-head">
        <div class="step-indicator">
            <div class="s active"></div>
            <div class="s"></div>
            <div class="s"></div>
            <div class="s"></div>
            <div class="s"></div>
            <div class="s"></div>
            <div class="s"></div>
        </div>
        <span class="af-eyebrow">Tahap 1 dari 7 · Buat Akun</span>
        <h1 class="af-title">Buat akun pendaftaran</h1>
        <p class="af-sub">Lengkapi data berikut untuk memulai. Pastikan email &amp; nomor WhatsApp aktif karena akan digunakan untuk verifikasi.</p>
    </div>

    <form id="registerForm" action="{{ route('camaba.register.attempt') }}" method="POST" novalidate>
        @csrf

        <div class="field">
            <label for="nama_lengkap">Nama Lengkap <span class="req">*</span></label>
            <div class="input-wrap has-icon">
                <span class="ic-l"><svg class="icon"><use href="#i-user"/></svg></span>
                <input type="text" id="nama_lengkap" name="nama_lengkap" required maxlength="100"
                    value="{{ old('nama_lengkap') }}"
                    placeholder="Sesuai KTP / Akta lahir"
                    autocomplete="name">
            </div>
            <small class="help">Tulis nama lengkap tanpa gelar, sesuai dokumen resmi.</small>
            <small class="err-msg"></small>
        </div>

        <div class="form-row cols-2">
            <div class="field" style="margin-bottom:0;">
                <label for="email">Email Aktif <span class="req">*</span></label>
                <div class="input-wrap has-icon">
                    <span class="ic-l"><svg class="icon"><use href="#i-mail"/></svg></span>
                    <input type="email" id="email" name="email" required maxlength="255"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email">
                </div>
                <small class="err-msg"></small>
            </div>

            <div class="field" style="margin-bottom:0;">
                <label for="no_wa">No. WhatsApp <span class="req">*</span></label>
                <div class="input-wrap has-icon">
                    <span class="ic-l"><svg class="icon"><use href="#i-phone"/></svg></span>
                    <input type="tel" id="no_wa" name="no_wa" required maxlength="16"
                        value="{{ old('no_wa') }}"
                        placeholder="08xxxxxxxxxx"
                        autocomplete="tel"
                        inputmode="numeric">
                </div>
                <small class="err-msg"></small>
            </div>
        </div>

        <div style="height:14px;"></div>

        <div class="form-row cols-2">
            <div class="field" style="margin-bottom:0;">
                <label for="password">Password <span class="req">*</span></label>
                <div class="input-wrap has-icon has-toggle">
                    <span class="ic-l"><svg class="icon"><use href="#i-lock"/></svg></span>
                    <input type="password" id="password" name="password" required minlength="6" maxlength="60"
                        placeholder="Minimal 6 karakter"
                        autocomplete="new-password">
                    <button type="button" class="pw-toggle" data-target="#password" aria-label="Tampilkan password">
                        <svg class="icon icon-eye"><use href="#i-eye"/></svg>
                        <svg class="icon icon-eye-off"><use href="#i-eye-off"/></svg>
                    </button>
                </div>
                <small class="err-msg"></small>
            </div>

            <div class="field" style="margin-bottom:0;">
                <label for="password_confirmation">Konfirmasi Password <span class="req">*</span></label>
                <div class="input-wrap has-icon has-toggle">
                    <span class="ic-l"><svg class="icon"><use href="#i-lock"/></svg></span>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6" maxlength="60"
                        placeholder="Ulangi password Anda"
                        autocomplete="new-password">
                    <button type="button" class="pw-toggle" data-target="#password_confirmation" aria-label="Tampilkan password">
                        <svg class="icon icon-eye"><use href="#i-eye"/></svg>
                        <svg class="icon icon-eye-off"><use href="#i-eye-off"/></svg>
                    </button>
                </div>
                <small class="err-msg"></small>
            </div>
        </div>

        <div style="height:14px;"></div>

        <div class="form-row cols-2">
            <div class="field" style="margin-bottom:0;">
                <label for="jenjang_studi_id">Jenjang Studi <span class="req">*</span></label>
                <select id="jenjang_studi_id" name="jenjang_studi_id" required>
                    <option value="">— Pilih jenjang —</option>
                    @foreach ($jenjangList as $j)
                        <option value="{{ $j->id }}" @selected(old('jenjang_studi_id') == $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
                <small class="err-msg"></small>
            </div>

            <div class="field" style="margin-bottom:0;">
                <label for="jalur_pendaftaran_id">Jalur Pendaftaran <span class="req">*</span></label>
                <select id="jalur_pendaftaran_id" name="jalur_pendaftaran_id" required>
                    <option value="">— Pilih jalur —</option>
                    @foreach ($jalurList as $j)
                        <option value="{{ $j->id }}" @selected(old('jalur_pendaftaran_id') == $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
                <small class="err-msg"></small>
            </div>
        </div>

        <div style="height:24px;"></div>

        <div class="check-row" style="margin-bottom:18px;">
            <label class="check">
                <input type="checkbox" id="agree" required>
                <span class="box"></span>
                Saya menyetujui data yang saya isi adalah benar
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            <span class="spinner"></span>
            <span class="btn-label">Daftarkan Akun Saya</span>
            <svg class="icon icon-arrow-r"><use href="#i-arrow-r"/></svg>
        </button>
    </form>

    <div class="auth-foot">
        Sudah punya akun camaba?
        <a href="{{ route('camaba.login') }}">Masuk di sini</a>
    </div>
@endsection

@push('scripts')
<script>
    const regForm = document.getElementById('registerForm');
    const agreeBox = document.getElementById('agree');

    regForm.addEventListener('submit', (ev) => {
        if (!agreeBox.checked) {
            ev.preventDefault();
            ev.stopImmediatePropagation();
            Swal.fire({
                icon: 'warning',
                title: 'Belum disetujui',
                text: 'Centang persetujuan untuk melanjutkan.',
                confirmButtonColor: '#0d7c3f',
            });
        }
    }, true);

    ajaxAuthForm(regForm, {
        onSuccess(data) {
            Swal.fire({
                icon: 'success',
                title: 'Akun berhasil dibuat',
                html: data.no_peserta
                    ? `Nomor peserta Anda: <b>${data.no_peserta}</b><br><small>Mengalihkan ke dashboard...</small>`
                    : 'Mengalihkan ke dashboard...',
                timer: 1800,
                showConfirmButton: false,
                timerProgressBar: true,
            }).then(() => {
                window.location.href = data.redirect || '{{ route('camaba.dashboard') }}';
            });
        }
    });
</script>
@endpush
