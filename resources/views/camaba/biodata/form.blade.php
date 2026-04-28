@extends('layouts.camaba')

@section('title', 'Lengkapi Biodata')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/plugins/select2/dist/css/select2.min.css') }}">
    <style>
        /* ── Wizard tabs ── */
        .wizard-steps {
            display: flex; gap: 0; margin-bottom: 28px;
            border-radius: 12px; overflow: hidden;
            border: 1px solid var(--pmb-border); background: #fff;
        }
        .wizard-step {
            flex: 1; display: flex; align-items: center; gap: 10px;
            padding: 13px 16px; cursor: pointer;
            font-size: 13px; font-weight: 500; color: var(--pmb-text-3);
            border-right: 1px solid var(--pmb-border);
            transition: background 0.18s, color 0.18s;
            user-select: none;
        }
        .wizard-step:last-child { border-right: none; }
        .wizard-step .ws-num {
            width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700;
            background: #e9ecef; color: #6c757d;
            transition: background 0.18s, color 0.18s;
        }
        .wizard-step .ws-label { display: none; }
        @media (min-width: 992px) { .wizard-step .ws-label { display: block; } }
        .wizard-step.active {
            background: var(--pmb-primary-softer); color: var(--pmb-primary);
            font-weight: 600;
        }
        .wizard-step.active .ws-num {
            background: var(--pmb-primary); color: #fff;
        }
        .wizard-step.done { color: #16a34a; background: #f0fdf4; }
        .wizard-step.done .ws-num { background: #16a34a; color: #fff; }
        .wizard-step.done .ws-num::after { content: '✓'; }
        .wizard-step.done .ws-num span { display: none; }

        /* ── Info bar ── */
        .peserta-card {
            display: grid; grid-template-columns: auto 1fr auto auto;
            gap: 0; align-items: stretch;
            background: #fff; border: 1px solid var(--pmb-border);
            border-radius: 12px; overflow: hidden; margin-bottom: 24px;
        }
        .peserta-card-accent {
            width: 5px; background: var(--pmb-primary);
        }
        .peserta-card-body {
            display: flex; flex-wrap: wrap; gap: 24px;
            padding: 16px 20px; align-items: center;
        }
        .peserta-field small {
            display: block; font-size: 10.5px; font-weight: 600;
            color: var(--pmb-text-3); text-transform: uppercase; letter-spacing: 0.06em;
            margin-bottom: 3px;
        }
        .peserta-field strong { font-size: 14px; color: var(--pmb-text); font-weight: 600; }
        .peserta-card-note {
            padding: 0 16px; display: flex; align-items: center;
            border-left: 1px solid var(--pmb-border);
        }
        .peserta-card-note span {
            font-size: 11px; color: var(--pmb-text-3); max-width: 160px; line-height: 1.4;
        }
        @media (max-width: 767px) {
            .peserta-card { grid-template-columns: 5px 1fr; }
            .peserta-card-note { display: none; }
            .peserta-card-body { gap: 14px; }
        }

        /* ── Section title ── */
        .section-heading {
            display: flex; align-items: center; gap: 10px;
            margin: 4px 0 20px;
        }
        .section-heading-dot {
            width: 4px; height: 20px; border-radius: 4px;
            background: var(--pmb-primary); flex-shrink: 0;
        }
        .section-heading h6 {
            font-size: 13px; font-weight: 700; color: var(--pmb-primary);
            text-transform: uppercase; letter-spacing: 0.06em; margin: 0;
        }
        .section-heading + .row { margin-top: 0; }

        /* ── Form controls ── */
        .form-group { margin-bottom: 20px; }
        .form-group label {
            font-size: 12.5px; font-weight: 600; color: var(--pmb-text-2);
            margin-bottom: 6px; display: block;
        }
        .form-control {
            border-radius: 8px !important; font-size: 13.5px !important;
            border: 1.5px solid #d1d5db !important; background: #fafafa !important;
            color: var(--pmb-text) !important; padding: 9px 13px !important; height: auto !important;
            transition: border-color 0.18s, box-shadow 0.18s, background 0.18s !important;
        }
        .form-control:focus {
            border-color: var(--pmb-primary) !important;
            background: #fff !important;
            box-shadow: 0 0 0 3px rgba(13,124,63,0.10) !important;
        }
        .form-control::placeholder { color: #b0b7c0 !important; font-size: 13px !important; }
        textarea.form-control { resize: vertical; min-height: 76px; }
        .input-group .form-control:first-child { border-right: none !important; border-radius: 8px 0 0 8px !important; }
        .input-group .form-control:last-child  { border-radius: 0 8px 8px 0 !important; }
        .input-group-separator {
            display: flex; align-items: center; padding: 0 10px;
            background: #fff; border-top: 1.5px solid #d1d5db; border-bottom: 1.5px solid #d1d5db;
            color: #b0b7c0; font-size: 13px;
        }
        select.form-control { appearance: auto; }
        .is-invalid { border-color: #dc3545 !important; }
        .invalid-feedback.d-block { font-size: 12px; color: #dc3545; margin-top: 4px; display: block; }

        /* Select2 */
        .select2-container--default .select2-selection--single {
            height: 40px !important; border-radius: 8px !important;
            border: 1.5px solid #d1d5db !important; background: #fafafa !important;
            padding: 0 13px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px !important; font-size: 13.5px !important; color: var(--pmb-text) !important;
            padding: 0 !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #b0b7c0 !important; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 38px !important; right: 10px !important; }
        .select2-container--focus .select2-selection--single { border-color: var(--pmb-primary) !important; box-shadow: 0 0 0 3px rgba(13,124,63,0.10) !important; }

        /* ── Nav tabs (mobile hidden labels) ── */
        .nav-wizard-tabs { display: none; }

        /* ── Bottom nav ── */
        .form-bottom-nav {
            display: flex; justify-content: space-between; align-items: center;
            margin-top: 28px; padding-top: 18px; border-top: 1px solid var(--pmb-border);
            gap: 12px;
        }
        .btn-nav-prev, .btn-nav-next {
            display: flex; align-items: center; gap: 7px;
            padding: 9px 20px; border-radius: 9px; font-size: 13.5px; font-weight: 600;
            cursor: pointer; border: none; transition: all 0.2s;
        }
        .btn-nav-prev { background: #f1f5f9; color: var(--pmb-text-2); }
        .btn-nav-prev:hover { background: #e2e8f0; }
        .btn-nav-prev:disabled { opacity: 0.4; cursor: default; }
        .btn-nav-next { background: var(--pmb-primary); color: #fff; }
        .btn-nav-next:hover { background: var(--pmb-primary-dark); }
        .btn-submit-final {
            display: flex; align-items: center; gap: 7px;
            padding: 9px 24px; border-radius: 9px; font-size: 13.5px; font-weight: 600;
            background: #16a34a; color: #fff; border: none; cursor: pointer; transition: all 0.2s;
        }
        .btn-submit-final:hover { background: #15803d; }
        .btn-back-link {
            color: var(--pmb-text-3); font-size: 13px; text-decoration: none;
            padding: 9px 12px; border-radius: 9px; transition: all 0.2s;
        }
        .btn-back-link:hover { background: #f1f5f9; color: var(--pmb-text); }

        /* ── Ortu card ── */
        .ortu-card {
            border: 1px solid var(--pmb-border); border-radius: 12px;
            overflow: hidden; margin-bottom: 24px;
        }
        .ortu-card-header {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 18px; background: var(--pmb-primary-softer);
            border-bottom: 1px solid var(--pmb-border);
        }
        .ortu-card-header .ortu-icon {
            width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
            background: var(--pmb-primary); color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 14px;
        }
        .ortu-card-header h6 { margin: 0; font-size: 14px; font-weight: 700; color: var(--pmb-primary); }
        .ortu-card-body { padding: 20px 18px; }

        /* ── Field hint ── */
        .field-hint { font-size: 11.5px; color: var(--pmb-text-3); margin-top: 4px; }
    </style>
@endpush

@section('content')
    @php
        $alamat     = $mhs->alamat;
        $pendidikan = $mhs->pendidikan;
        $keuangan   = $mhs->keuangan;
        $ortu       = collect($mhs->orangtua ?? [])->keyBy('peran');
        $pilihan    = collect($mhs->pilihanProdi ?? [])->keyBy('urutan');
    @endphp

    {{-- Peserta Info Card --}}
    <div class="peserta-card">
        <div class="peserta-card-accent"></div>
        <div class="peserta-card-body">
            <div class="peserta-field">
                <small>No. Peserta</small>
                <strong>{{ $mhs->no_peserta ?? '-' }}</strong>
            </div>
            <div class="peserta-field" style="flex:1; min-width:160px;">
                <small>Nama Lengkap</small>
                <strong>{{ $mhs->nama_lengkap }}</strong>
            </div>
            <div class="peserta-field">
                <small>Jenjang</small>
                <strong>{{ $mhs->jenjangStudi?->nama ?? '-' }}</strong>
            </div>
            <div class="peserta-field">
                <small>Jalur</small>
                <strong>{{ $mhs->jalurPendaftaran?->nama ?? '-' }}</strong>
            </div>
        </div>
        <div class="peserta-card-note">
            <span><i class="dw dw-information" style="color:var(--pmb-primary); margin-right:4px;"></i>Field di atas tidak bisa diubah. Hubungi panitia jika ada koreksi.</span>
        </div>
    </div>

    <div class="card-box pd-30">
        <div class="d-flex align-items-center mb-20">
            <div>
                <h2 class="text-primary mb-0" style="font-size:20px;">Lengkapi Biodata</h2>
                <p class="text-muted mb-0" style="font-size:13px;">Tahap 3 dari 7 &mdash; pastikan data Anda lengkap &amp; akurat</p>
            </div>
        </div>

        {{-- Wizard Steps --}}
        <div class="wizard-steps" id="wizard-steps">
            @php
                $steps = [
                    '#tab-identitas' => 'Identitas Pribadi',
                    '#tab-alamat'    => 'Alamat',
                    '#tab-pendidikan'=> 'Pendidikan',
                    '#tab-orangtua'  => 'Orang Tua',
                    '#tab-prodi'     => 'Prodi & Keuangan',
                ];
                $stepIdx = 0;
            @endphp
            @foreach ($steps as $href => $stepLabel)
                @php $stepIdx++ @endphp
                <div class="wizard-step {{ $stepIdx === 1 ? 'active' : '' }}" data-target="{{ $href }}">
                    <div class="ws-num"><span>{{ $stepIdx }}</span></div>
                    <span class="ws-label">{{ $stepLabel }}</span>
                </div>
            @endforeach
        </div>

        <form id="form-biodata" action="{{ route('camaba.biodata.update') }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="tab-content">

                {{-- ══════════════════════════════════════════ TAB 1: Identitas ══ --}}
                <div class="tab-pane fade show active" id="tab-identitas">
                    <div class="section-heading">
                        <div class="section-heading-dot"></div>
                        <h6>Data Identitas</h6>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>NIK <span class="text-muted" style="font-weight:400;">(Nomor Induk Kependudukan)</span></label>
                            <input type="text" name="nik" class="form-control" maxlength="25"
                                placeholder="Contoh: 7501012501000001"
                                value="{{ old('nik', $mhs->nik) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>NISN <span class="text-muted" style="font-weight:400;">(Nomor Induk Siswa)</span></label>
                            <input type="text" name="nisn" class="form-control" maxlength="20"
                                placeholder="Contoh: 0012345678"
                                value="{{ old('nisn', $mhs->nisn) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenkel" class="form-control">
                                <option value="">— Pilih jenis kelamin —</option>
                                @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $k => $v)
                                    <option value="{{ $k }}" @selected(old('jenkel', $mhs->jenkel) === $k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" name="tempat_lahir" class="form-control" maxlength="100"
                                placeholder="Contoh: Pontianak"
                                value="{{ old('tempat_lahir', $mhs->tempat_lahir) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', $mhs->tanggal_lahir?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Nomor Telepon</label>
                            <input type="text" name="telp" class="form-control" maxlength="16"
                                placeholder="Contoh: 0812 3456 7890"
                                value="{{ old('telp', $mhs->telp) }}">
                            <div class="field-hint">Telepon rumah / HP selain WhatsApp</div>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="no_wa" class="form-control" maxlength="16"
                                placeholder="Contoh: 0812 3456 7890"
                                value="{{ old('no_wa', $mhs->no_wa) }}">
                            <div class="field-hint">Aktif dan dapat dihubungi panitia</div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Agama <span class="text-danger">*</span></label>
                            <select name="agama_id" class="form-control">
                                <option value="">— Pilih agama —</option>
                                @foreach ($agamaList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('agama_id', $mhs->agama_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Warga Negara <span class="text-danger">*</span></label>
                            <select name="warga_negara_id" class="form-control">
                                <option value="">— Pilih kewarganegaraan —</option>
                                @foreach ($wargaNegaraList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('warga_negara_id', $mhs->warga_negara_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Golongan Darah</label>
                            <select name="darah_id" class="form-control">
                                <option value="">— Pilih gol. darah —</option>
                                @foreach ($darahList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('darah_id', $mhs->darah_id) === $opt->id)>{{ $opt->golongan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Status Pernikahan</label>
                            <select name="status_nikah_id" class="form-control">
                                <option value="">— Pilih status —</option>
                                @foreach ($statusNikahList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('status_nikah_id', $mhs->status_nikah_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group"></div>

                        <div class="col-md-3 form-group">
                            <label>Tinggi Badan (cm)</label>
                            <input type="text" name="tinggi" class="form-control" maxlength="5"
                                placeholder="Contoh: 165"
                                value="{{ old('tinggi', $mhs->tinggi) }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Berat Badan (kg)</label>
                            <input type="text" name="berat" class="form-control" maxlength="5"
                                placeholder="Contoh: 58"
                                value="{{ old('berat', $mhs->berat) }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Hobi</label>
                            <input type="text" name="hobi" class="form-control" maxlength="100"
                                placeholder="Contoh: Membaca, Olahraga, Musik"
                                value="{{ old('hobi', $mhs->hobi) }}">
                        </div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════ TAB 2: Alamat ══ --}}
                <div class="tab-pane fade" id="tab-alamat">
                    <div class="section-heading">
                        <div class="section-heading-dot"></div>
                        <h6>Alamat Asal (sesuai KTP)</h6>
                    </div>
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat_asal" class="form-control" rows="2" maxlength="250"
                                placeholder="Jl. Merdeka No. 10 RT.03 RW.02">{{ old('alamat_asal', $alamat?->alamat_asal) }}</textarea>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Kode Pos</label>
                            <input type="text" name="alamat_asal_kodepos" class="form-control" maxlength="6"
                                placeholder="Contoh: 78113"
                                value="{{ old('alamat_asal_kodepos', $alamat?->alamat_asal_kodepos) }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kabupaten / Kota <span class="text-danger">*</span></label>
                            <select name="alamat_asal_kota_id" class="form-control select2-wilayah" data-level="2" data-placeholder="— Cari kota / kabupaten —">
                                @if ($alamat?->alamat_asal_kota_id)
                                    <option value="{{ $alamat->alamat_asal_kota_id }}" selected>{{ optional(\App\Models\Wilayah::find($alamat->alamat_asal_kota_id))->nama }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kelurahan / Desa</label>
                            <input type="text" name="alamat_asal_kelurahan" class="form-control" maxlength="100"
                                placeholder="Nama kelurahan atau desa"
                                value="{{ old('alamat_asal_kelurahan', $alamat?->alamat_asal_kelurahan) }}">
                        </div>
                    </div>

                    <div class="section-heading" style="margin-top:8px;">
                        <div class="section-heading-dot"></div>
                        <h6>Alamat Sekarang (Tempat Tinggal)</h6>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat_sekarang" class="form-control" rows="2" maxlength="250"
                                placeholder="Kosongkan jika sama dengan alamat asal">{{ old('alamat_sekarang', $alamat?->alamat_sekarang) }}</textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kabupaten / Kota</label>
                            <select name="alamat_sekarang_kota_id" class="form-control select2-wilayah" data-level="2" data-placeholder="— Cari kota / kabupaten —">
                                @if ($alamat?->alamat_sekarang_kota_id)
                                    <option value="{{ $alamat->alamat_sekarang_kota_id }}" selected>{{ optional(\App\Models\Wilayah::find($alamat->alamat_sekarang_kota_id))->nama }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Status Domisili</label>
                            <select name="domisili" class="form-control">
                                <option value="">— Pilih —</option>
                                <option value="1" @selected((int) old('domisili', $alamat?->domisili) === 1)>Sama dengan alamat asal</option>
                                <option value="2" @selected((int) old('domisili', $alamat?->domisili) === 2)>Berbeda dengan alamat asal</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════ TAB 3: Pendidikan ══ --}}
                <div class="tab-pane fade" id="tab-pendidikan">
                    <div class="section-heading">
                        <div class="section-heading-dot"></div>
                        <h6>Pendidikan Terakhir (SMTA)</h6>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Jenjang Pendidikan <span class="text-danger">*</span></label>
                            <select name="jenjang_pendidikan_id" class="form-control">
                                <option value="">— Pilih jenjang —</option>
                                @foreach ($jenjangPendidikanList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('jenjang_pendidikan_id', $pendidikan?->jenjang_pendidikan_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Jurusan / Peminatan <span class="text-danger">*</span></label>
                            <select name="jurusan_smta_id" class="form-control">
                                <option value="">— Pilih jurusan —</option>
                                @foreach ($jurusanSmtaList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('jurusan_smta_id', $pendidikan?->jurusan_smta_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Tahun Lulus <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_lulus" class="form-control" min="1980" max="2100"
                                placeholder="Contoh: 2024"
                                value="{{ old('tahun_lulus', $pendidikan?->tahun_lulus) }}">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Nama Sekolah / SMTA <span class="text-danger">*</span></label>
                            <select name="smta_id" class="form-control select2-smta" data-placeholder="— Ketik nama sekolah untuk mencari —">
                                @if ($pendidikan?->smta_id)
                                    <option value="{{ $pendidikan->smta_id }}" selected>{{ optional(\App\Models\Smta::find($pendidikan->smta_id))->nama }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kabupaten / Kota Sekolah</label>
                            <select name="alamat_sekolah_kota_id" class="form-control select2-wilayah" data-level="2" data-placeholder="— Cari kota / kabupaten —">
                                @if ($pendidikan?->alamat_sekolah_kota_id)
                                    <option value="{{ $pendidikan->alamat_sekolah_kota_id }}" selected>{{ optional(\App\Models\Wilayah::find($pendidikan->alamat_sekolah_kota_id))->nama }}</option>
                                @endif
                            </select>
                        </div>

                        <div class="col-md-8 form-group">
                            <label>Alamat Sekolah</label>
                            <input type="text" name="alamat_sekolah" class="form-control" maxlength="250"
                                placeholder="Jl. Pendidikan No. 1"
                                value="{{ old('alamat_sekolah', $pendidikan?->alamat_sekolah) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Kelurahan Sekolah</label>
                            <input type="text" name="alamat_sekolah_kelurahan" class="form-control" maxlength="100"
                                placeholder="Nama kelurahan"
                                value="{{ old('alamat_sekolah_kelurahan', $pendidikan?->alamat_sekolah_kelurahan) }}">
                        </div>

                        <div class="col-md-12 form-group">
                            <label>Jurusan Pasca (S2/S3)</label>
                            <input type="text" name="jurusan_pasca" class="form-control" maxlength="50"
                                placeholder="Isi jika mendaftar program S2/S3"
                                value="{{ old('jurusan_pasca', $pendidikan?->jurusan_pasca) }}">
                        </div>
                    </div>

                    <div class="section-heading" style="margin-top:4px;">
                        <div class="section-heading-dot"></div>
                        <h6>Nilai Raport</h6>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Matematika</label>
                            <input type="number" step="0.01" min="0" max="100" name="raport_matematika" class="form-control"
                                placeholder="0 — 100"
                                value="{{ old('raport_matematika', $pendidikan?->raport_matematika) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Bahasa Indonesia</label>
                            <input type="number" step="0.01" min="0" max="100" name="raport_indonesia" class="form-control"
                                placeholder="0 — 100"
                                value="{{ old('raport_indonesia', $pendidikan?->raport_indonesia) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Bahasa Inggris</label>
                            <input type="number" step="0.01" min="0" max="100" name="raport_inggris" class="form-control"
                                placeholder="0 — 100"
                                value="{{ old('raport_inggris', $pendidikan?->raport_inggris) }}">
                        </div>
                    </div>
                </div>

                {{-- ══════════════════════════════════════════ TAB 4: Orang Tua ══ --}}
                <div class="tab-pane fade" id="tab-orangtua">
                    @php
                        $ortuDefs = [
                            'ayah' => ['label' => 'Ayah', 'icon' => 'dw-user-11'],
                            'ibu'  => ['label' => 'Ibu',  'icon' => 'dw-user-11'],
                            'wali' => ['label' => 'Wali (Opsional)', 'icon' => 'dw-user-11'],
                        ];
                    @endphp
                    @foreach ($ortuDefs as $peran => $def)
                        @php $row = $ortu->get($peran); @endphp
                        <div class="ortu-card">
                            <div class="ortu-card-header">
                                <div class="ortu-icon"><i class="dw {{ $def['icon'] }}"></i></div>
                                <h6>Data {{ $def['label'] }}</h6>
                            </div>
                            <div class="ortu-card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Nama {{ $def['label'] }}</label>
                                        <input type="text" name="orangtua[{{ $peran }}][nama]" class="form-control" maxlength="100"
                                            placeholder="Nama lengkap {{ strtolower($def['label']) }}"
                                            value="{{ old("orangtua.$peran.nama", $row?->nama) }}">
                                    </div>
                                    @if ($peran !== 'wali')
                                        <div class="col-md-3 form-group">
                                            <label>Status</label>
                                            <select name="orangtua[{{ $peran }}][status]" class="form-control">
                                                <option value="">— Pilih —</option>
                                                <option value="1" @selected((int) old("orangtua.$peran.status", $row?->status) === 1)>Masih Hidup</option>
                                                <option value="2" @selected((int) old("orangtua.$peran.status", $row?->status) === 2)>Wafat</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 form-group">
                                            <label>Tanggal Wafat</label>
                                            <input type="date" name="orangtua[{{ $peran }}][tanggal_wafat]" class="form-control"
                                                value="{{ old("orangtua.$peran.tanggal_wafat", $row?->tanggal_wafat?->format('Y-m-d')) }}">
                                        </div>
                                    @else
                                        <div class="col-md-6"></div>
                                    @endif

                                    <div class="col-md-4 form-group">
                                        <label>Pendidikan Terakhir</label>
                                        <select name="orangtua[{{ $peran }}][pendidikan_id]" class="form-control">
                                            <option value="">— Pilih jenjang —</option>
                                            @foreach ($jenjangPendidikanList as $opt)
                                                <option value="{{ $opt->id }}" @selected((int) old("orangtua.$peran.pendidikan_id", $row?->pendidikan_id) === $opt->id)>{{ $opt->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Pekerjaan</label>
                                        <select name="orangtua[{{ $peran }}][pekerjaan_id]" class="form-control">
                                            <option value="">— Pilih pekerjaan —</option>
                                            @foreach ($pekerjaanList as $opt)
                                                <option value="{{ $opt->id }}" @selected((int) old("orangtua.$peran.pekerjaan_id", $row?->pekerjaan_id) === $opt->id)>{{ $opt->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Penghasilan / Bulan</label>
                                        <select name="orangtua[{{ $peran }}][penghasilan_id]" class="form-control">
                                            <option value="">— Pilih kisaran —</option>
                                            @foreach ($penghasilanList as $opt)
                                                <option value="{{ $opt->id }}" @selected((int) old("orangtua.$peran.penghasilan_id", $row?->penghasilan_id) === $opt->id)>{{ $opt->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4 form-group">
                                        <label>Agama</label>
                                        <select name="orangtua[{{ $peran }}][agama_id]" class="form-control">
                                            <option value="">— Pilih agama —</option>
                                            @foreach ($agamaList as $opt)
                                                <option value="{{ $opt->id }}" @selected((int) old("orangtua.$peran.agama_id", $row?->agama_id) === $opt->id)>{{ $opt->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Nomor Telepon</label>
                                        <input type="text" name="orangtua[{{ $peran }}][telp]" class="form-control" maxlength="20"
                                            placeholder="Contoh: 0812 3456 7890"
                                            value="{{ old("orangtua.$peran.telp", $row?->telp) }}">
                                    </div>
                                    @if ($peran === 'ayah')
                                        <div class="col-md-4 form-group">
                                            <label>Jumlah Tanggungan (jiwa)</label>
                                            <input type="number" min="0" max="99" name="orangtua[{{ $peran }}][tanggungan]" class="form-control"
                                                placeholder="Contoh: 3"
                                                value="{{ old("orangtua.$peran.tanggungan", $row?->tanggungan) }}">
                                        </div>
                                    @else
                                        <div class="col-md-4"></div>
                                    @endif

                                    <div class="col-md-8 form-group">
                                        <label>Alamat</label>
                                        <input type="text" name="orangtua[{{ $peran }}][alamat]" class="form-control" maxlength="250"
                                            placeholder="Alamat lengkap"
                                            value="{{ old("orangtua.$peran.alamat", $row?->alamat) }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Kabupaten / Kota</label>
                                        <select name="orangtua[{{ $peran }}][kota_id]" class="form-control select2-wilayah" data-level="2" data-placeholder="— Cari kota —">
                                            @if ($row?->kota_id)
                                                <option value="{{ $row->kota_id }}" selected>{{ optional(\App\Models\Wilayah::find($row->kota_id))->nama }}</option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group mb-0">
                                        <label>Kelurahan</label>
                                        <input type="text" name="orangtua[{{ $peran }}][kelurahan]" class="form-control" maxlength="100"
                                            placeholder="Nama kelurahan"
                                            value="{{ old("orangtua.$peran.kelurahan", $row?->kelurahan) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ══════════════════════════════════════════ TAB 5: Prodi & Keuangan ══ --}}
                <div class="tab-pane fade" id="tab-prodi">
                    <div class="section-heading">
                        <div class="section-heading-dot"></div>
                        <h6>Pilihan Program Studi</h6>
                    </div>
                    <p class="text-muted mb-20" style="font-size:13px;">Pilih hingga 2 program studi sesuai prioritas Anda. Pilihan 1 akan diutamakan saat seleksi.</p>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Pilihan 1 <span class="text-danger">*</span></label>
                            <select name="pilihan_prodi[1]" class="form-control">
                                <option value="">— Pilih program studi —</option>
                                @foreach ($prodiList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('pilihan_prodi.1', $pilihan->get(1)?->program_studi_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Pilihan 2 <span class="text-muted" style="font-weight:400;">(opsional)</span></label>
                            <select name="pilihan_prodi[2]" class="form-control">
                                <option value="">— Pilih program studi —</option>
                                @foreach ($prodiList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('pilihan_prodi.2', $pilihan->get(2)?->program_studi_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="section-heading" style="margin-top:4px;">
                        <div class="section-heading-dot"></div>
                        <h6>Informasi Keuangan &amp; Lainnya</h6>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Sumber Dana Pendidikan</label>
                            <select name="sumber_dana_id" class="form-control">
                                <option value="">— Pilih sumber dana —</option>
                                @foreach ($sumberDanaList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('sumber_dana_id', $keuangan?->sumber_dana_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>No. BPJS / Askes</label>
                            <input type="text" name="no_askes" class="form-control" maxlength="50"
                                placeholder="Nomor kartu BPJS jika ada"
                                value="{{ old('no_askes', $keuangan?->no_askes) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Ukuran Almamater</label>
                            <select name="ukuran_jas" class="form-control">
                                <option value="">— Pilih ukuran —</option>
                                @foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $u)
                                    <option value="{{ $u }}" @selected(old('ukuran_jas', $keuangan?->ukuran_jas) === $u)>{{ $u }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

            </div>{{-- end tab-content --}}

            {{-- Bottom Navigation --}}
            <div class="form-bottom-nav">
                <button type="button" class="btn-nav-prev" disabled>
                    <i class="dw dw-left-arrow1" style="font-size:12px;"></i> Sebelumnya
                </button>
                <a href="{{ route('camaba.dashboard') }}" class="btn-back-link">
                    <i class="dw dw-home" style="font-size:12px;"></i> Beranda
                </a>
                <button type="submit" class="btn-submit-final" style="display:none;">
                    <i class="dw dw-checked" style="font-size:14px;"></i> Simpan Biodata
                </button>
                <button type="button" class="btn-nav-next">
                    Berikutnya <i class="dw dw-right-arrow1" style="font-size:12px;"></i>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('src/plugins/select2/dist/js/select2.full.min.js') }}"></script>
<script>
$(function () {
    const $form   = $('#form-biodata');
    const $steps  = $('.wizard-step');
    const $tabs   = $steps; // same count/order
    const lastIdx = $steps.length - 1;

    // Map step index → tab pane id
    const tabIds = ['#tab-identitas','#tab-alamat','#tab-pendidikan','#tab-orangtua','#tab-prodi'];

    function activeIndex () { return $steps.index($steps.filter('.active')); }

    function goTo (idx) {
        if (idx < 0 || idx > lastIdx) return;
        // update wizard steps
        $steps.each(function (i) {
            $(this).removeClass('active done');
            if (i < idx)  $(this).addClass('done');
            if (i === idx) $(this).addClass('active');
        });
        // show tab pane
        $(tabIds[idx]).addClass('show active fade');
        tabIds.forEach(function (id, i) { if (i !== idx) $(id).removeClass('show active'); });
        syncButtons(idx);
        $('html,body').animate({ scrollTop: $form.offset().top - 80 }, 180);
    }

    function syncButtons (idx) {
        $('.btn-nav-prev').prop('disabled', idx === 0);
        if (idx === lastIdx) {
            $('.btn-nav-next').hide();
            $('.btn-submit-final').show();
        } else {
            $('.btn-nav-next').show();
            $('.btn-submit-final').hide();
        }
    }

    // Wizard step click
    $steps.on('click', function () { goTo($steps.index(this)); });

    // Next / Prev buttons
    $('.btn-nav-next').on('click', function () { goTo(activeIndex() + 1); });
    $('.btn-nav-prev').on('click', function () { goTo(activeIndex() - 1); });

    // Select2 - SMTA
    $('.select2-smta').select2({
        width: '100%',
        placeholder: function () { return $(this).data('placeholder') || '— Pilih —'; },
        allowClear: true,
        ajax: {
            url: '{{ route('camaba.lookup.smta') }}',
            dataType: 'json', delay: 250,
            data: params => ({ q: params.term || '' }),
            processResults: data => ({ results: data.results }),
        },
    });

    // Select2 - Wilayah
    $('.select2-wilayah').each(function () {
        const $el = $(this);
        $el.select2({
            width: '100%',
            placeholder: $el.data('placeholder') || '— Pilih —',
            allowClear: true,
            ajax: {
                url: '{{ route('camaba.lookup.wilayah') }}',
                dataType: 'json', delay: 250,
                data: params => ({ q: params.term || '', level: $el.data('level') || 0 }),
                processResults: data => ({ results: data.results }),
            },
        });
    });

    // Submit
    $form.on('submit', function (e) {
        e.preventDefault();
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').remove();

        const $btn = $('.btn-submit-final');
        const oldHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span> Menyimpan...');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            success: res => {
                swalToast('success', res.message || 'Tersimpan.');
                if (res.redirect) setTimeout(() => window.location = res.redirect, 600);
            },
            error: xhr => {
                $btn.prop('disabled', false).html(oldHtml);
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    const errors = xhr.responseJSON.errors;
                    let firstTabIdx = null;
                    Object.keys(errors).forEach(name => {
                        const sel = '[name="' + name + '"], [name="' + name.replace(/\.(\w+)/g, '[$1]') + '"]';
                        const $input = $form.find(sel).first();
                        if ($input.length) {
                            $input.addClass('is-invalid');
                            $input.closest('.form-group').append('<div class="invalid-feedback d-block">' + errors[name][0] + '</div>');
                            if (firstTabIdx === null) {
                                const paneId = $input.closest('.tab-pane').attr('id');
                                if (paneId) firstTabIdx = tabIds.indexOf('#' + paneId);
                            }
                        }
                    });
                    if (firstTabIdx !== null && firstTabIdx >= 0) goTo(firstTabIdx);
                    swalToast('error', xhr.responseJSON.message || 'Cek isian yang ditandai.');
                } else {
                    handleAjaxError(xhr);
                }
            },
        });
    });
});
</script>
@endpush
