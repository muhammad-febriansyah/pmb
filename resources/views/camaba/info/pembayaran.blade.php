@extends('layouts.camaba')

@section('title', 'Pembayaran Formulir')

@push('styles')
<style>
    /* ── Page header ── */
    .page-header-block {
        display: flex; align-items: flex-start; justify-content: space-between;
        flex-wrap: wrap; gap: 12px; margin-bottom: 24px;
    }
    .page-header-block h2 { font-size: 22px; font-weight: 700; color: var(--pmb-text); margin: 0 0 4px; }
    .page-header-block .subtitle { font-size: 13.5px; color: var(--pmb-text-3); margin: 0; }
    .step-pill {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 2px 10px; border-radius: 5px; font-size: 11.5px; font-weight: 500;
        background: #f1f5f9; color: var(--pmb-text-3); border: 1px solid var(--pmb-border);
    }

    /* ── Status banner ── */
    .status-banner {
        border-radius: 14px; padding: 18px 24px;
        display: flex; align-items: flex-start; gap: 16px;
        margin-bottom: 24px;
    }
    .status-banner.pending { background: #fffbeb; border: 1.5px solid #fde68a; }
    .status-banner.success { background: var(--pmb-primary-softer); border: 1.5px solid #bbf7d0; }
    .status-icon {
        width: 44px; height: 44px; border-radius: 50%; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
    }
    .status-banner.pending .status-icon { background: #fef3c7; color: #d97706; }
    .status-banner.success .status-icon { background: var(--pmb-primary-soft); color: var(--pmb-primary); }
    .status-body { flex: 1; min-width: 0; }
    .status-body strong { display: block; font-size: 15px; font-weight: 700; margin-bottom: 3px; }
    .status-banner.pending strong { color: #92400e; }
    .status-banner.success strong { color: var(--pmb-primary); }
    .status-body p { margin: 0; font-size: 13.5px; color: var(--pmb-text-2); line-height: 1.5; }

    /* ── Bank card ── */
    .bank-card {
        background: #fff; border: 1.5px solid var(--pmb-border);
        border-radius: 14px; overflow: hidden; margin-bottom: 20px;
    }
    .bank-card-header {
        background: #f8fafc; border-bottom: 1px solid var(--pmb-border);
        padding: 12px 22px; display: flex; align-items: center; gap: 10px;
    }
    .bank-card-header span { font-size: 13px; font-weight: 600; color: var(--pmb-text-2); }
    .bank-card-header i { color: #64748b !important; }
    .bank-card-body { padding: 22px; }
    .bank-logo-wrap {
        display: flex; align-items: center; gap: 20px; flex-wrap: wrap;
        padding-bottom: 18px; margin-bottom: 18px;
        border-bottom: 1px solid var(--pmb-border);
    }
    .bank-logo-wrap img { max-height: 48px; max-width: 130px; object-fit: contain; }
    .bank-logo-wrap .bank-name-wrap .bank-label { font-size: 11.5px; color: var(--pmb-text-3); margin-bottom: 2px; }
    .bank-logo-wrap .bank-name-wrap strong { font-size: 16px; font-weight: 700; color: var(--pmb-text); }
    .account-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media (max-width: 480px) { .account-grid { grid-template-columns: 1fr; } }
    .account-field label { font-size: 11.5px; color: var(--pmb-text-3); display: block; margin-bottom: 3px; }
    .account-field .value { font-size: 20px; font-weight: 700; color: var(--pmb-text); letter-spacing: 0.04em; line-height: 1.2; }
    .account-field .value.sm { font-size: 15px; }

    /* ── Instruction steps ── */
    .how-section { background: #fff; border: 1.5px solid var(--pmb-border); border-radius: 14px; padding: 22px; margin-bottom: 20px; }
    .how-section-title { font-size: 14px; font-weight: 700; color: var(--pmb-text); margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
    .how-steps { display: flex; flex-direction: column; gap: 12px; }
    .how-step { display: flex; gap: 14px; align-items: flex-start; }
    .how-num {
        width: 28px; height: 28px; border-radius: 50%; flex-shrink: 0;
        background: var(--pmb-primary); color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; margin-top: 1px;
    }
    .how-text { flex: 1; font-size: 13.5px; color: var(--pmb-text-2); line-height: 1.55; padding-top: 3px; }
    .how-text strong { color: var(--pmb-text); }

    /* ── Data card ── */
    .data-card { background: #fff; border: 1.5px solid var(--pmb-border); border-radius: 14px; padding: 22px; margin-bottom: 20px; }
    .data-card-title { font-size: 14px; font-weight: 700; color: var(--pmb-text); margin-bottom: 16px; }
    .data-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media (max-width: 480px) { .data-grid { grid-template-columns: 1fr; } }
    .data-field label { font-size: 11.5px; color: var(--pmb-text-3); display: block; margin-bottom: 2px; }
    .data-field strong { font-size: 14px; color: var(--pmb-text); }

    /* ── Contact row ── */
    .contact-row { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
    .btn-wa {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 20px; border-radius: 10px; font-size: 13.5px; font-weight: 600;
        background: #25d366; color: #fff; border: none; text-decoration: none;
        transition: background 0.2s;
    }
    .btn-wa:hover { background: #1ebe5d; color: #fff; }
    .btn-back {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 20px; border-radius: 10px; font-size: 13.5px; font-weight: 500;
        background: #fff; color: var(--pmb-text-2);
        border: 1.5px solid var(--pmb-border); text-decoration: none;
        transition: all 0.2s;
    }
    .btn-back:hover { border-color: var(--pmb-primary); color: var(--pmb-primary); }
</style>
@endpush

@section('content')

{{-- ── Page header ── --}}
<div class="page-header-block">
    <div>
        <h2>Pembayaran Formulir</h2>
        <p class="subtitle">Selesaikan pembayaran untuk mengaktifkan akun dan lanjut ke tahap berikutnya.</p>
    </div>
    <span class="step-pill"><i class="dw dw-layers"></i> Tahap 2 dari 7</span>
</div>

@if ($aktif)
    {{-- ══ STATE: SUDAH AKTIF ══ --}}
    <div class="status-banner success">
        <div class="status-icon"><i class="dw dw-check"></i></div>
        <div class="status-body">
            <strong>Pembayaran Terkonfirmasi</strong>
            <p>Akun Anda telah aktif sejak <strong>{{ $mhs->tgl_konfirmasi_akun?->format('d M Y, H:i') }}</strong>. Silakan lanjut ke Tahap 3 — Lengkapi Biodata.</p>
        </div>
    </div>

    @if ($keuangan?->va)
        <div class="bank-card mb-4">
            <div class="bank-card-header">
                <i class="dw dw-credit-card" style="color:#fff; font-size:16px;"></i>
                <span>Detail Virtual Account Anda</span>
            </div>
            <div class="bank-card-body">
                <div class="account-grid">
                    <div class="account-field">
                        <label>Nomor Virtual Account</label>
                        <div class="value">{{ $keuangan->va }}</div>
                    </div>
                    @if ($keuangan->kode_unik)
                        <div class="account-field">
                            <label>Kode Unik</label>
                            <div class="value sm">{{ $keuangan->kode_unik }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="contact-row">
        <a href="{{ route('camaba.biodata') }}" class="btn-step-action" style="display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border-radius:10px;font-size:13.5px;font-weight:600;background:var(--pmb-primary);color:#fff;border:none;text-decoration:none;">
            <i class="dw dw-right-arrow"></i> Lanjut ke Tahap 3 — Biodata
        </a>
        <a href="{{ route('camaba.dashboard') }}" class="btn-back">
            <i class="dw dw-left-arrow"></i> Dashboard
        </a>
    </div>

@else
    {{-- ══ STATE: BELUM AKTIF ══ --}}
    <div class="status-banner pending">
        <div class="status-icon"><i class="dw dw-watch"></i></div>
        <div class="status-body">
            <strong>Menunggu Pembayaran</strong>
            <p>Akun Anda belum aktif. Transfer biaya formulir ke rekening di bawah, lalu konfirmasi ke panitia. Setelah terverifikasi, akun akan aktif otomatis.</p>
        </div>
    </div>

    {{-- ── Bank info ── --}}
    <div class="bank-card">
        <div class="bank-card-header">
            <i class="dw dw-money-1" style="color:#fff; font-size:16px;"></i>
            <span>Rekening Tujuan Transfer</span>
        </div>
        <div class="bank-card-body">
            @if (!empty($settings['du_bank_nama']) || !empty($settings['du_bank_foto']))
                <div class="bank-logo-wrap">
                    @if (!empty($settings['du_bank_foto']))
                        <img src="{{ asset('storage/settings/' . $settings['du_bank_foto']) }}"
                             alt="{{ $settings['du_bank_nama'] ?? 'Bank' }}">
                    @endif
                    @if (!empty($settings['du_bank_nama']))
                        <div class="bank-name-wrap">
                            <div class="bank-label">Bank</div>
                            <strong>{{ $settings['du_bank_nama'] }}</strong>
                        </div>
                    @endif
                </div>
            @endif
            <div class="account-grid">
                @if (!empty($settings['du_bank_no_rekening']))
                    <div class="account-field">
                        <label>Nomor Rekening</label>
                        <div class="value">{{ $settings['du_bank_no_rekening'] }}</div>
                    </div>
                @endif
                @if (!empty($settings['du_bank_atas_nama']))
                    <div class="account-field">
                        <label>Atas Nama</label>
                        <div class="value sm">{{ $settings['du_bank_atas_nama'] }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── How to pay ── --}}
    <div class="how-section">
        <div class="how-section-title">
            <i class="dw dw-question" style="color:var(--pmb-primary)"></i>
            Cara Pembayaran
        </div>
        <div class="how-steps">
            <div class="how-step">
                <div class="how-num">1</div>
                <div class="how-text">Transfer biaya formulir ke <strong>rekening di atas</strong> via ATM, mobile banking, atau setor tunai.</div>
            </div>
            <div class="how-step">
                <div class="how-num">2</div>
                <div class="how-text">Simpan <strong>bukti transfer</strong> (foto struk atau screenshot)</div>
            </div>
            <div class="how-step">
                <div class="how-num">3</div>
                <div class="how-text">Kirim bukti transfer ke <strong>WhatsApp Panitia</strong> di bawah beserta nama dan nomor peserta Anda.</div>
            </div>
            <div class="how-step">
                <div class="how-num">4</div>
                <div class="how-text">Tunggu konfirmasi panitia <strong>(1×24 jam kerja)</strong>. Setelah aktif, Anda akan mendapat notifikasi email dan bisa lanjut ke Tahap 3.</div>
            </div>
        </div>

        @if (!empty($settings['du_info_pembayaran']))
            <div style="margin-top:16px; padding:12px 16px; background:var(--pmb-primary-softer); border-radius:8px; border-left:3px solid var(--pmb-primary); font-size:13px; color:var(--pmb-text-2); line-height:1.6;">
                <i class="dw dw-information mr-1" style="color:var(--pmb-primary)"></i>
                {!! nl2br(e($settings['du_info_pembayaran'])) !!}
            </div>
        @endif
    </div>

    {{-- ── Student data ── --}}
    <div class="data-card">
        <div class="data-card-title"><i class="dw dw-id-card mr-1" style="color:var(--pmb-primary)"></i> Data Pendaftaran Anda</div>
        <div class="data-grid">
            <div class="data-field">
                <label>No. Peserta</label>
                <strong>{{ $mhs->no_peserta ?? '-' }}</strong>
            </div>
            <div class="data-field">
                <label>Email</label>
                <strong>{{ $mhs->email }}</strong>
            </div>
            <div class="data-field">
                <label>Jenjang Studi</label>
                <strong>{{ $mhs->jenjangStudi?->nama ?? '-' }}</strong>
            </div>
            <div class="data-field">
                <label>Jalur Pendaftaran</label>
                <strong>{{ $mhs->jalurPendaftaran?->nama ?? '-' }}</strong>
            </div>
        </div>
    </div>

    {{-- ── Actions ── --}}
    <div class="contact-row">
        @if (!empty($pmb->panitia_wa))
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pmb->panitia_wa) }}?text={{ urlencode('Halo Panitia PMB, saya telah melakukan pembayaran formulir. Nama: ' . $mhs->nama_lengkap . ' | No. Peserta: ' . ($mhs->no_peserta ?? '-')) }}"
               target="_blank" class="btn-wa">
                <i class="dw dw-smartphone"></i> Konfirmasi via WhatsApp
            </a>
        @endif
        <a href="{{ route('camaba.dashboard') }}" class="btn-back">
            <i class="dw dw-left-arrow"></i> Kembali ke Dashboard
        </a>
    </div>
@endif

@endsection
