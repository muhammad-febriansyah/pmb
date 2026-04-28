@extends('layouts.admin')

@section('title', 'Pengaturan Aplikasi')

@push('styles')
<style>
    /* ── Tab nav ── */
    .setting-tabs {
        border-bottom: 1px solid #e9ecef;
        flex-wrap: nowrap;
        overflow-x: auto;
        padding: 0 24px;
    }
    .setting-tabs .nav-link {
        display: flex; align-items: center; gap: 8px;
        padding: 14px 16px;
        border: none; border-radius: 0;
        border-bottom: 2px solid transparent;
        color: #6c757d; font-weight: 500;
        white-space: nowrap; position: relative; bottom: -1px;
        transition: color .15s;
    }
    .setting-tabs .nav-link:hover { color: #343a40; background: transparent; }
    .setting-tabs .nav-link.active { color: var(--pmb-primary); border-bottom-color: var(--pmb-primary); background: transparent; }
    .setting-tabs .tab-icon {
        width: 26px; height: 26px; border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; flex-shrink: 0;
    }
    .setting-tabs .tab-label { font-size: 13px; }

    /* ── Tab content ── */
    .setting-tab-body { padding: 28px 24px; }
    .setting-tab-body .tab-pane > .row { margin: 0 -10px; }
    .setting-tab-body .tab-pane > .row > [class*="col-"] { padding: 0 10px; }

    /* ── Field labels ── */
    .setting-tab-body .form-group > label {
        font-size: 13px; font-weight: 600; color: #343a40; margin-bottom: 5px;
    }
    .field-hint { font-size: 11.5px; color: #6c757d; margin-top: 3px; line-height: 1.4; }

    /* ── Toggle ── */
    .yn-wrap { padding-top: 6px; }
    .yn-wrap .custom-control-label { font-size: 13.5px; cursor: pointer; }

    /* ── Password / sensitive ── */
    .pw-wrap { position: relative; }
    .pw-wrap .form-control { padding-right: 42px; }
    .btn-pw-toggle {
        position: absolute; right: 0; top: 0; bottom: 0; width: 42px;
        background: transparent; border: none; color: #adb5bd;
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: color .15s;
    }
    .btn-pw-toggle:hover { color: #495057; }

    /* ── Image upload ── */
    .img-current {
        display: flex; align-items: center; gap: 12px;
        background: #f8f9fa; border: 1px solid #e9ecef;
        border-radius: 8px; padding: 10px 14px; margin-bottom: 10px;
    }
    .img-current-thumb {
        width: 56px; height: 56px; object-fit: contain;
        border-radius: 6px; background: #fff;
        border: 1px solid #dee2e6; padding: 4px; flex-shrink: 0;
    }
    .img-current-info { flex: 1; min-width: 0; }
    .img-current-name { font-size: 13px; font-weight: 600; color: #495057; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .img-current-label { font-size: 11px; color: #adb5bd; }
    .img-drop-zone {
        position: relative; border: 2px dashed #dee2e6;
        border-radius: 8px; padding: 24px 16px; text-align: center;
        cursor: pointer; transition: border-color .2s, background .2s;
        background: #fff; overflow: hidden;
    }
    .img-drop-zone:hover,
    .img-drop-zone.drag-over { border-color: var(--pmb-primary); background: #f0fdf4; }
    .img-drop-zone input[type="file"] {
        position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
    }
    .img-drop-icon { font-size: 28px; color: #adb5bd; margin-bottom: 8px; }
    .img-drop-title { font-size: 13px; font-weight: 600; color: #495057; }
    .img-drop-sub { font-size: 11.5px; color: #adb5bd; margin-top: 3px; }
    .img-selected-preview { display: none; flex-direction: column; align-items: center; gap: 8px; }
    .img-selected-preview img { max-height: 100px; max-width: 100%; object-fit: contain; border-radius: 6px; border: 1px solid #dee2e6; }
    .img-selected-preview .btn-img-clear { font-size: 11px; color: #dc3545; background: none; border: none; cursor: pointer; text-decoration: underline; padding: 0; }
    .img-drop-zone.has-preview .img-drop-placeholder { display: none; }
    .img-drop-zone.has-preview .img-selected-preview { display: flex; }

    /* ── Footer ── */
    .setting-footer {
        display: flex; align-items: center; justify-content: flex-end; gap: 16px;
        padding: 16px 24px;
        border-top: 1px solid #e9ecef;
        background: #fafafa;
        border-radius: 0 0 8px 8px;
    }
    .setting-footer .footer-hint {
        margin-right: auto; font-size: 13px; color: #6c757d;
    }
</style>
@endpush

@section('content')
@php
$labels = [
    'web_name'            => 'Nama Website',
    'web_url'             => 'URL Website',
    'web_meta'            => 'Meta Deskripsi',
    'web_keyword'         => 'Meta Keywords',
    'web_owner'           => 'Pemilik / Instansi',
    'email'               => 'Email Resmi',
    'telephone'           => 'No. Telepon',
    'whatsapp'            => 'WhatsApp',
    'address'             => 'Alamat',
    'geocode'             => 'Koordinat Maps',
    'tahun_ajaran_aktif'  => 'Tahun Ajaran Aktif',
    'gelombang_aktif'     => 'Gelombang Aktif',
    'camaba_registration' => 'Buka Pendaftaran Camaba',
    'maintenance'         => 'Mode Maintenance',
    'comment'             => 'Fitur Komentar',
    'item_per_page'       => 'Item per Halaman',
    'google_analytics'    => 'Google Analytics ID',
    'recaptcha_sitekey'   => 'reCAPTCHA Site Key',
    'recaptcha_secretkey' => 'reCAPTCHA Secret Key',
    'du_batas_hari'        => 'Batas Hari Pembayaran',
    'du_bank_nama'         => 'Nama Bank',
    'du_bank_atas_nama'    => 'Atas Nama Rekening',
    'du_bank_no_rekening'  => 'Nomor Rekening',
    'du_bank_foto'         => 'Foto / Logo Bank',
    'du_info_pembayaran'   => 'Info Pembayaran',
    'panitia_nama'        => 'Nama Panitia PMB',
    'panitia_wa'          => 'WhatsApp Panitia',
    'panitia_email'       => 'Email Panitia',
    'sekretariat_alamat'  => 'Alamat Sekretariat',
    'sekretariat_jam'     => 'Jam Operasional',
    'favicon'             => 'Favicon',
    'logo'                => 'Logo Utama',
    'img_medium'          => 'Ukuran Gambar Medium',
    'country'             => 'Negara',
    'region_state'        => 'Provinsi / Wilayah',
    'timezone'            => 'Timezone',
    'mail_protocol'       => 'Protokol Email',
    'mail_hostname'       => 'SMTP Hostname',
    'mail_port'           => 'SMTP Port',
    'mail_username'       => 'SMTP Username',
    'mail_password'       => 'SMTP Password',
    'mail_sender_name'    => 'Nama Pengirim',
    'mail_sender_email'   => 'Email Pengirim',
];

$hints = [
    'web_url'             => 'URL lengkap termasuk https://',
    'web_meta'            => 'Deskripsi singkat untuk SEO, ±160 karakter',
    'web_keyword'         => 'Kata kunci dipisahkan koma',
    'geocode'             => 'Format: latitude:-5.xxx, longitude:119.xxx',
    'camaba_registration' => 'Y = pendaftaran terbuka untuk umum',
    'maintenance'         => 'Y = situs tampilkan halaman maintenance',
    'comment'             => 'Y = fitur komentar diaktifkan',
    'tahun_ajaran_aktif'  => 'Tahun ajaran yang sedang berjalan',
    'gelombang_aktif'     => 'Gelombang penerimaan yang sedang aktif',
    'du_batas_hari'       => 'Jumlah hari batas waktu pembayaran daftar ulang',
    'du_bank_no_rekening' => 'Nomor rekening tujuan transfer',
    'du_bank_foto'        => 'PNG/JPG, logo atau foto kartu ATM bank',
    'recaptcha_sitekey'   => 'Dari Google reCAPTCHA Admin Console',
    'recaptcha_secretkey' => 'Kunci rahasia — jangan dibagikan',
    'img_medium'          => 'Format: WIDTHxHEIGHT, cth: 640x480',
    'sekretariat_jam'     => 'Cth: Senin–Jumat, 08.00–15.00 WITA',
    'favicon'             => 'PNG/ICO, disarankan 32×32 px',
    'logo'                => 'PNG/SVG transparan, lebar maks 300 px',
];

$types = [
    'camaba_registration' => 'toggle',
    'maintenance'         => 'toggle',
    'comment'             => 'toggle',
    'tahun_ajaran_aktif'  => 'number',
    'gelombang_aktif'     => 'number',
    'du_batas_hari'       => 'number',
    'item_per_page'       => 'number',
    'mail_port'           => 'number',
    'email'               => 'email',
    'panitia_email'       => 'email',
    'mail_sender_email'   => 'email',
    'web_url'             => 'url',
    'du_info_pembayaran'  => 'textarea',
    'du_bank_foto'        => 'image',
    'address'             => 'textarea',
    'sekretariat_alamat'  => 'textarea',
    'web_meta'            => 'textarea',
    'web_keyword'         => 'textarea',
    'mail_password'       => 'password',
    'recaptcha_secretkey' => 'password',
];

// col class per field type
$colMap = [
    'toggle'   => 'col-md-4',
    'number'   => 'col-md-3',
    'textarea' => 'col-12',
    'email'    => 'col-md-6',
    'url'      => 'col-md-8',
    'password' => 'col-md-6',
    'text'     => 'col-md-6',
    'image'    => 'col-md-4',
];

$groupConfig = [
    'general'      => ['label' => 'Informasi Umum',   'icon' => 'dw-information'],
    'config'       => ['label' => 'Konfigurasi',      'icon' => 'dw-menu'],
    'daftar_ulang' => ['label' => 'Daftar Ulang',     'icon' => 'dw-money'],
    'kontak'       => ['label' => 'Kontak & Panitia', 'icon' => 'dw-user-3'],
    'image'        => ['label' => 'Media & Gambar',   'icon' => 'dw-file-3'],
    'local'        => ['label' => 'Lokalisasi',       'icon' => 'dw-map-1'],
    'mail'         => ['label' => 'Email',            'icon' => 'dw-add-file'],
];

$hidden = ['web_url'];
$firstGroup = $settings->keys()->first();
@endphp

<div class="title pb-20">
    <h2 class="h3 mb-0">Pengaturan Aplikasi</h2>
</div>

<div class="card-box p-0" style="border-radius:10px; overflow:hidden">
    <form id="form-setting">
        @csrf

        {{-- Tab nav --}}
        <ul class="nav setting-tabs" role="tablist">
            @foreach ($settings as $group => $items)
                @php $cfg = $groupConfig[$group] ?? ['label' => ucfirst(str_replace('_', ' ', $group)), 'icon' => 'dw-information']; @endphp
                <li class="nav-item">
                    <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                       data-toggle="tab"
                       href="#tab-{{ $group }}"
                       role="tab">
                        <span class="tab-icon" style="background:#f1f5f9; color:#64748b;">
                            <i class="dw {{ $cfg['icon'] }}"></i>
                        </span>
                        <span class="tab-label">{{ $cfg['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Tab panes --}}
        <div class="tab-content setting-tab-body">
            @foreach ($settings as $group => $items)
                @php $isImg = $group === 'image'; @endphp
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                     id="tab-{{ $group }}"
                     role="tabpanel">

                    @if ($isImg)
                        <div class="row">
                            @foreach ($items as $item)
                                <div class="col-md-4 form-group">
                                    <label>{{ $labels[$item->options] ?? ucwords(str_replace('_', ' ', $item->options)) }}</label>
                                    @include('admin.setting.partials.img-field', ['item' => $item])
                                    @if (isset($hints[$item->options]))
                                        <p class="field-hint">{{ $hints[$item->options] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="row">
                            @foreach ($items as $item)
                                @if (in_array($item->options, $hidden)) @continue @endif
                                @php
                                    $ft    = $types[$item->options] ?? 'text';
                                    $label = $labels[$item->options] ?? ucwords(str_replace('_', ' ', $item->options));
                                    $hint  = $hints[$item->options] ?? null;
                                    $col   = $colMap[$ft] ?? 'col-md-6';
                                @endphp
                                <div class="{{ $col }} form-group">
                                    <label>{{ $label }}</label>

                                    @if ($ft === 'toggle')
                                        <div class="yn-wrap">
                                            <input type="hidden" name="{{ $item->options }}" value="N">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox"
                                                       class="custom-control-input"
                                                       id="tog-{{ $item->options }}"
                                                       name="{{ $item->options }}"
                                                       value="Y"
                                                       {{ $item->value === 'Y' ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="tog-{{ $item->options }}">
                                                    {{ $item->value === 'Y' ? 'Aktif' : 'Nonaktif' }}
                                                </label>
                                            </div>
                                        </div>

                                    @elseif ($ft === 'textarea')
                                        <textarea name="{{ $item->options }}" class="form-control" rows="3">{{ $item->value }}</textarea>

                                    @elseif ($ft === 'password')
                                        <div class="pw-wrap">
                                            <input type="password"
                                                   name="{{ $item->options }}"
                                                   class="form-control"
                                                   value="{{ $item->value }}"
                                                   autocomplete="new-password">
                                            <button type="button" class="btn-pw-toggle">
                                                <i class="dw dw-eye"></i>
                                            </button>
                                        </div>

                                    @elseif ($ft === 'image')
                                        @include('admin.setting.partials.img-field', ['item' => $item])

                                    @else
                                        <input type="{{ $ft }}"
                                               name="{{ $item->options }}"
                                               class="form-control"
                                               value="{{ $item->value }}"
                                               {{ $ft === 'number' ? 'min="0"' : '' }}>
                                    @endif

                                    @if ($hint)
                                        <p class="field-hint">{{ $hint }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Footer --}}
        <div class="setting-footer">
            <span class="footer-hint">
                <i class="dw dw-information mr-1"></i>
                Perubahan langsung berlaku setelah disimpan.
            </span>
            <button type="submit" class="btn btn-primary px-5">
                <i class="dw dw-checked mr-2"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    /* Toggle label */
    $(document).on('change', '.custom-control-input', function () {
        $(this).closest('.custom-control').find('.custom-control-label')
            .text(this.checked ? 'Aktif' : 'Nonaktif');
    });

    /* Password toggle */
    $(document).on('click', '.btn-pw-toggle', function () {
        const $inp = $(this).siblings('input');
        $inp.attr('type', $inp.attr('type') === 'text' ? 'password' : 'text');
        $(this).find('i').toggleClass('dw-eye dw-hide');
    });

    /* Image preview */
    $(document).on('change', '.img-file-input', function () {
        const file  = this.files[0];
        const $zone = $(this).closest('.img-drop-zone');
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            $zone.find('.img-selected-preview img').attr('src', e.target.result);
            $zone.addClass('has-preview');
        };
        reader.readAsDataURL(file);
    });

    /* Clear image */
    $(document).on('click', '.btn-img-clear', function (e) {
        e.preventDefault(); e.stopPropagation();
        const $zone = $(this).closest('.img-drop-zone');
        $zone.find('.img-file-input').val('');
        $zone.find('.img-selected-preview img').attr('src', '');
        $zone.removeClass('has-preview');
    });

    /* Drag-over highlight */
    $(document).on('dragover dragleave', '.img-drop-zone', function (e) {
        e.preventDefault();
        $(this).toggleClass('drag-over', e.type === 'dragover');
    });

    /* AJAX submit via FormData (supports file uploads) */
    $('#form-setting').on('submit', function (e) {
        e.preventDefault();
        const fd   = new FormData(this);
        const $btn = $(this).find('[type="submit"]').add($('[type="submit"][form="form-setting"]'));
        const old  = $btn.first().html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span> Menyimpan...');

        $.ajax({
            url: '{{ route('admin.setting.update') }}',
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: res => {
                $btn.prop('disabled', false).html(old);
                if (res.ok) swalToast('success', res.message);
            },
            error: xhr => {
                $btn.prop('disabled', false).html(old);
                handleAjaxError(xhr);
            },
        });
    });
});
</script>
@endpush
