@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/plugins/select2/dist/css/select2.min.css') }}">
    <style>
        /* ── Wizard tabs ── */
        .nav-wizard {
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 28px;
            flex-wrap: nowrap;
            overflow-x: auto;
        }
        .nav-wizard .nav-link {
            display: flex; align-items: center; gap: 10px;
            border: none; border-radius: 0; padding: 12px 20px;
            color: #6c757d; white-space: nowrap; position: relative;
        }
        .nav-wizard .nav-link:hover { color: #343a40; background: transparent; }
        .nav-wizard .nav-link.active { color: #0d7c3f; background: transparent; }
        .nav-wizard .nav-link.active::after {
            content: ''; position: absolute; left: 0; right: 0; bottom: -2px;
            height: 2px; background: #0d7c3f; border-radius: 2px 2px 0 0;
        }
        .step-num {
            display: inline-flex; align-items: center; justify-content: center;
            width: 24px; height: 24px; border-radius: 50%;
            background: #e9ecef; color: #6c757d;
            font-size: 12px; font-weight: 700; flex-shrink: 0;
            transition: background .2s, color .2s;
        }
        .nav-wizard .nav-link.active .step-num { background: #0d7c3f; color: #fff; }
        .nav-wizard .nav-link.is-done .step-num { background: #16a34a; color: #fff; font-size: 0; }
        .nav-wizard .nav-link.is-done .step-num::before { content: '\eb1d'; font-family: 'dropways'; font-size: 13px; }
        .tab-label { display: flex; flex-direction: column; line-height: 1.3; }
        .tab-title { font-size: 13px; font-weight: 500; }
        .nav-link.active .tab-title { font-weight: 700; }
        .tab-sub { font-size: 11px; color: #adb5bd; }
        .nav-link.active .tab-sub { color: rgba(13,124,63,.5); }

        /* ── Section headers ── */
        .fsec {
            display: flex; align-items: center; gap: 10px;
            margin: 28px 0 16px; padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
        }
        .fsec:first-child { margin-top: 0; }
        .fsec-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }
        .fsec-icon.c-blue   { background: #f1f5f9; color: #334155; }
        .fsec-icon.c-purple { background: #f1f5f9; color: #475569; }
        .fsec-icon.c-orange { background: #f1f5f9; color: #475569; }
        .fsec-icon.c-green  { background: #f0fdf4; color: #16a34a; }
        .fsec-icon.c-teal   { background: #f1f5f9; color: #64748b; }
        .fsec-body { flex: 1; }
        .fsec-title { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #343a40; }
        .fsec-desc  { font-size: 11px; color: #adb5bd; margin-top: 2px; }

        /* ── Field hint ── */
        .field-hint { font-size: 11.5px; color: #6c757d; margin-top: 3px; line-height: 1.4; }

        /* ── ID numbers box ── */
        .id-box {
            background: #f8f9fa; border: 1px solid #e9ecef;
            border-radius: 8px; padding: 14px 15px 4px; margin-bottom: 8px;
        }

        /* ── Password toggle ── */
        .pw-wrap { position: relative; }
        .pw-wrap .form-control { padding-right: 42px; }
        .btn-pw-toggle {
            position: absolute; right: 0; top: 0; bottom: 0; width: 42px;
            background: transparent; border: none; color: #adb5bd;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: color .15s;
        }
        .btn-pw-toggle:hover { color: #495057; }

        /* ── Parent section cards (Tab 4) ── */
        .parent-card { border: 1px solid #dee2e6; border-radius: 10px; overflow: hidden; margin-bottom: 24px; }
        .parent-card:last-child { margin-bottom: 0; }
        .parent-card-header {
            padding: 10px 16px; background: #f8f9fa; border-bottom: 1px solid #dee2e6;
            display: flex; align-items: center; gap: 10px;
        }
        .parent-badge {
            width: 28px; height: 28px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; flex-shrink: 0;
        }
        .parent-badge.ayah { background: #dbeafe; color: #1d4ed8; }
        .parent-badge.ibu  { background: #fce7f3; color: #be185d; }
        .parent-badge.wali { background: #d1fae5; color: #065f46; }
        .parent-card-header h6 { margin: 0; font-size: 14px; font-weight: 600; }
        .parent-card-body { padding: 15px 15px 3px; }

        /* ── Select2 ── */
        .select2-container--default .select2-selection--single { height: 38px; padding: 4px 6px; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
        .invalid-feedback.d-block { display: block; }

        /* ── Form labels ── */
        .form-group > label { font-weight: 600; font-size: 13px; color: #495057; margin-bottom: 5px; }
    </style>
@endpush

@section('content')
    @php
        $m          = $mahasiswa ?? null;
        $alamat     = $m?->alamat;
        $pendidikan = $m?->pendidikan;
        $keuangan   = $m?->keuangan;
        $ortu       = collect($m?->orangtua ?? [])->keyBy('peran');
        $pilihan    = collect($m?->pilihanProdi ?? [])->keyBy('urutan');
        $action     = $isEdit ? route('admin.mahasiswa.update', $m) : route('admin.mahasiswa.store');
        $method     = $isEdit ? 'PUT' : 'POST';
    @endphp

    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">{{ $isEdit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' }}</h2>
        <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-light">
            <i class="dw dw-left-arrow"></i> Kembali
        </a>
    </div>

    <div class="card-box pd-20">

        {{-- Wizard tabs --}}
        <ul class="nav nav-tabs nav-wizard" role="tablist">
            @php
                $tabs = [
                    ['id' => 'tab-identitas',  'title' => 'Identitas',       'sub' => 'Data diri & akun',    'icon' => 'dw-user-11'],
                    ['id' => 'tab-alamat',     'title' => 'Alamat',          'sub' => 'Domisili & kontak',   'icon' => 'dw-house-1'],
                    ['id' => 'tab-pendidikan', 'title' => 'Pendidikan',      'sub' => 'Riwayat sekolah',     'icon' => 'dw-school'],
                    ['id' => 'tab-orangtua',   'title' => 'Orang Tua/Wali',  'sub' => 'Data keluarga',       'icon' => 'dw-user-3'],
                    ['id' => 'tab-pendaftaran','title' => 'Pendaftaran',     'sub' => 'Prodi & keuangan',    'icon' => 'dw-clipboard'],
                ];
            @endphp
            @foreach ($tabs as $i => $tab)
                <li class="nav-item">
                    <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-toggle="tab" href="#{{ $tab['id'] }}">
                        <span class="step-num">{{ $loop->iteration }}</span>
                        <span class="tab-label">
                            <span class="tab-title">{{ $tab['title'] }}</span>
                            <span class="tab-sub">{{ $tab['sub'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        <form id="form-mahasiswa" action="{{ $action }}" method="POST" autocomplete="off">
            @csrf
            @method($method)

            <div class="tab-content">

                {{-- ══════════════ TAB 1: IDENTITAS ══════════════ --}}
                <div class="tab-pane fade show active" id="tab-identitas">

                    <div class="fsec">
                        <div class="fsec-icon c-blue"><i class="dw dw-user-11"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Akun &amp; Akses</div>
                            <div class="fsec-desc">Informasi login dan profil utama calon mahasiswa</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control" maxlength="100" required
                                placeholder="Tulis nama sesuai dokumen resmi"
                                value="{{ old('nama_lengkap', $m?->nama_lengkap) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenkel" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $k => $v)
                                    <option value="{{ $k }}" @selected(old('jenkel', $m?->jenkel) === $k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5 form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required
                                placeholder="email@domain.com"
                                value="{{ old('email', $m?->email) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>
                                Password
                                {!! $isEdit
                                    ? '<small class="text-muted font-weight-normal">(kosongkan jika tidak diubah)</small>'
                                    : '<span class="text-danger">*</span>' !!}
                            </label>
                            <div class="pw-wrap">
                                <input type="password" id="inp-password" name="password" class="form-control"
                                    minlength="6" maxlength="60" {{ $isEdit ? '' : 'required' }}
                                    placeholder="{{ $isEdit ? '••••••' : 'Min. 6 karakter' }}">
                                <button type="button" class="btn-pw-toggle" data-target="#inp-password">
                                    <i class="dw dw-eye" id="ico-pw"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Status Akun</label>
                            <div class="mt-1">
                                <input type="hidden" name="block" value="0">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="sw-block" name="block" value="1"
                                        {{ old('block', $m?->block) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-normal" for="sw-block">Blokir akun</label>
                                </div>
                                <p class="field-hint">Akun diblokir tidak dapat login</p>
                            </div>
                        </div>
                    </div>

                    {{-- Nomor Identitas (secondary group) --}}
                    <div class="fsec">
                        <div class="fsec-icon c-purple"><i class="dw dw-id-card2"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Nomor Identitas</div>
                            <div class="fsec-desc">Boleh dikosongkan — dapat dilengkapi kemudian</div>
                        </div>
                    </div>
                    <div class="id-box">
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label>No. Peserta</label>
                                <input type="text" name="no_peserta" class="form-control form-control-sm" maxlength="12"
                                    value="{{ old('no_peserta', $m?->no_peserta) }}">
                                <p class="field-hint">Nomor ujian / peserta tes</p>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>NIM</label>
                                <input type="text" name="nim" class="form-control form-control-sm" maxlength="20"
                                    value="{{ old('nim', $m?->nim) }}">
                                <p class="field-hint">Nomor Induk Mahasiswa</p>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>NIK</label>
                                <input type="text" name="nik" class="form-control form-control-sm" maxlength="25"
                                    value="{{ old('nik', $m?->nik) }}">
                                <p class="field-hint">16 digit sesuai e-KTP</p>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>NISN</label>
                                <input type="text" name="nisn" class="form-control form-control-sm" maxlength="20"
                                    value="{{ old('nisn', $m?->nisn) }}">
                                <p class="field-hint">Nomor Induk Siswa Nasional</p>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>KIP</label>
                                <input type="text" name="kip" class="form-control form-control-sm" maxlength="25"
                                    value="{{ old('kip', $m?->kip) }}">
                                <p class="field-hint">Kartu Indonesia Pintar — jika ada</p>
                            </div>
                        </div>
                    </div>

                    {{-- Data Pribadi --}}
                    <div class="fsec">
                        <div class="fsec-icon c-orange"><i class="dw dw-information"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Data Pribadi</div>
                            <div class="fsec-desc">Informasi kependudukan dan fisik</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" maxlength="100"
                                value="{{ old('tempat_lahir', $m?->tempat_lahir) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', $m?->tanggal_lahir?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Agama</label>
                            <select name="agama_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($agamaList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('agama_id', $m?->agama_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>No. Telepon</label>
                            <input type="text" name="telp" class="form-control" maxlength="16"
                                placeholder="Cth: 02112345678"
                                value="{{ old('telp', $m?->telp) }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>No. WhatsApp</label>
                            <input type="text" name="no_wa" class="form-control" maxlength="16"
                                placeholder="Cth: 0812xxxxxxxx"
                                value="{{ old('no_wa', $m?->no_wa) }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Status Nikah</label>
                            <select name="status_nikah_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($statusNikahList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('status_nikah_id', $m?->status_nikah_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Warga Negara</label>
                            <select name="warga_negara_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($wargaNegaraList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('warga_negara_id', $m?->warga_negara_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Gol. Darah</label>
                            <select name="darah_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($darahList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('darah_id', $m?->darah_id) === $opt->id)>{{ $opt->golongan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Tinggi (cm)</label>
                            <input type="number" name="tinggi" class="form-control" placeholder="170"
                                value="{{ old('tinggi', $m?->tinggi) }}">
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Berat (kg)</label>
                            <input type="number" name="berat" class="form-control" placeholder="60"
                                value="{{ old('berat', $m?->berat) }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Hobi</label>
                            <input type="text" name="hobi" class="form-control" maxlength="100"
                                placeholder="Cth: Membaca, Olahraga, Musik"
                                value="{{ old('hobi', $m?->hobi) }}">
                        </div>
                    </div>
                </div>

                {{-- ══════════════ TAB 2: ALAMAT ══════════════ --}}
                <div class="tab-pane fade" id="tab-alamat">

                    <div class="fsec">
                        <div class="fsec-icon c-blue"><i class="dw dw-house-1"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Alamat Asal</div>
                            <div class="fsec-desc">Sesuai KTP / kartu keluarga</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat_asal" class="form-control" rows="2" maxlength="250"
                                placeholder="Nama jalan, RT/RW, Dusun / Blok">{{ old('alamat_asal', $alamat?->alamat_asal) }}</textarea>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Kode Pos</label>
                            <input type="text" name="alamat_asal_kodepos" class="form-control" maxlength="6"
                                placeholder="12345"
                                value="{{ old('alamat_asal_kodepos', $alamat?->alamat_asal_kodepos) }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kab / Kota</label>
                            <select name="alamat_asal_kota_id" class="form-control select2-wilayah" data-level="2"
                                data-placeholder="— Cari kota / kabupaten —">
                                @if ($alamat?->alamat_asal_kota_id)
                                    <option value="{{ $alamat->alamat_asal_kota_id }}" selected>
                                        {{ optional(\App\Models\Wilayah::find($alamat->alamat_asal_kota_id))->nama }}
                                    </option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kelurahan / Desa</label>
                            <input type="text" name="alamat_asal_kelurahan" class="form-control" maxlength="100"
                                value="{{ old('alamat_asal_kelurahan', $alamat?->alamat_asal_kelurahan) }}">
                        </div>
                    </div>

                    <div class="fsec">
                        <div class="fsec-icon c-green"><i class="dw dw-pin-1"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Alamat Tempat Tinggal Sekarang</div>
                            <div class="fsec-desc">Domisili aktif saat mendaftar</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat_sekarang" class="form-control" rows="2" maxlength="250"
                                placeholder="Kosongkan jika sama dengan alamat asal">{{ old('alamat_sekarang', $alamat?->alamat_sekarang) }}</textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kab / Kota</label>
                            <select name="alamat_sekarang_kota_id" class="form-control select2-wilayah" data-level="2"
                                data-placeholder="— Cari kota / kabupaten —">
                                @if ($alamat?->alamat_sekarang_kota_id)
                                    <option value="{{ $alamat->alamat_sekarang_kota_id }}" selected>
                                        {{ optional(\App\Models\Wilayah::find($alamat->alamat_sekarang_kota_id))->nama }}
                                    </option>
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

                {{-- ══════════════ TAB 3: PENDIDIKAN ══════════════ --}}
                <div class="tab-pane fade" id="tab-pendidikan">

                    <div class="fsec">
                        <div class="fsec-icon c-blue"><i class="dw dw-school"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Pendidikan Terakhir (SMTA)</div>
                            <div class="fsec-desc">SMA / SMK / MA / sederajat</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Jenjang Pendidikan</label>
                            <select name="jenjang_pendidikan_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($jenjangPendidikanList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('jenjang_pendidikan_id', $pendidikan?->jenjang_pendidikan_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Tahun Lulus</label>
                            <input type="number" name="tahun_lulus" class="form-control" min="1980" max="2100"
                                placeholder="{{ date('Y') }}"
                                value="{{ old('tahun_lulus', $pendidikan?->tahun_lulus) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Jurusan SMTA</label>
                            <select name="jurusan_smta_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($jurusanSmtaList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('jurusan_smta_id', $pendidikan?->jurusan_smta_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Sekolah / SMTA</label>
                            <select name="smta_id" class="form-control select2-smta" data-placeholder="— Cari nama sekolah —">
                                @if ($pendidikan?->smta_id)
                                    <option value="{{ $pendidikan->smta_id }}" selected>
                                        {{ optional(\App\Models\Smta::find($pendidikan->smta_id))->nama }}
                                    </option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kab / Kota Sekolah</label>
                            <select name="alamat_sekolah_kota_id" class="form-control select2-wilayah" data-level="2"
                                data-placeholder="— Cari kota / kabupaten —">
                                @if ($pendidikan?->alamat_sekolah_kota_id)
                                    <option value="{{ $pendidikan->alamat_sekolah_kota_id }}" selected>
                                        {{ optional(\App\Models\Wilayah::find($pendidikan->alamat_sekolah_kota_id))->nama }}
                                    </option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-8 form-group">
                            <label>Alamat Sekolah</label>
                            <input type="text" name="alamat_sekolah" class="form-control" maxlength="250"
                                value="{{ old('alamat_sekolah', $pendidikan?->alamat_sekolah) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Kelurahan Sekolah</label>
                            <input type="text" name="alamat_sekolah_kelurahan" class="form-control" maxlength="100"
                                value="{{ old('alamat_sekolah_kelurahan', $pendidikan?->alamat_sekolah_kelurahan) }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Jurusan Pasca (S2/S3)</label>
                            <input type="text" name="jurusan_pasca" class="form-control" maxlength="50"
                                placeholder="Isi jika jenjang S2 atau S3"
                                value="{{ old('jurusan_pasca', $pendidikan?->jurusan_pasca) }}">
                        </div>
                    </div>

                    <div class="fsec">
                        <div class="fsec-icon c-green"><i class="dw dw-open-book"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Nilai Raport / UN</div>
                            <div class="fsec-desc">Skala 0–100, gunakan titik untuk nilai desimal</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Matematika</label>
                            <input type="number" step="0.01" min="0" max="100" name="raport_matematika"
                                class="form-control" placeholder="0.00"
                                value="{{ old('raport_matematika', $pendidikan?->raport_matematika) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Bahasa Indonesia</label>
                            <input type="number" step="0.01" min="0" max="100" name="raport_indonesia"
                                class="form-control" placeholder="0.00"
                                value="{{ old('raport_indonesia', $pendidikan?->raport_indonesia) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Bahasa Inggris</label>
                            <input type="number" step="0.01" min="0" max="100" name="raport_inggris"
                                class="form-control" placeholder="0.00"
                                value="{{ old('raport_inggris', $pendidikan?->raport_inggris) }}">
                        </div>
                    </div>
                </div>

                {{-- ══════════════ TAB 4: ORANG TUA ══════════════ --}}
                <div class="tab-pane fade" id="tab-orangtua">
                    @foreach ([
                        'ayah' => ['label' => 'Ayah', 'badge' => 'ayah'],
                        'ibu'  => ['label' => 'Ibu',  'badge' => 'ibu'],
                        'wali' => ['label' => 'Wali', 'badge' => 'wali'],
                    ] as $peran => $cfg)
                        @php $row = $ortu->get($peran); @endphp
                        <div class="parent-card">
                            <div class="parent-card-header">
                                <span class="parent-badge {{ $cfg['badge'] }}">
                                    <i class="dw dw-user-11" style="font-size:13px"></i>
                                </span>
                                <h6>Data {{ $cfg['label'] }}</h6>
                            </div>
                            <div class="parent-card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Nama {{ $cfg['label'] }}</label>
                                        <input type="text" name="orangtua[{{ $peran }}][nama]"
                                            class="form-control" maxlength="100"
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
                                            <input type="date" name="orangtua[{{ $peran }}][tanggal_wafat]"
                                                class="form-control"
                                                value="{{ old("orangtua.$peran.tanggal_wafat", $row?->tanggal_wafat?->format('Y-m-d')) }}">
                                        </div>
                                    @else
                                        <div class="col-md-6"></div>
                                    @endif

                                    <div class="col-md-4 form-group">
                                        <label>Pendidikan Terakhir</label>
                                        <select name="orangtua[{{ $peran }}][pendidikan_id]" class="form-control">
                                            <option value="">— Pilih —</option>
                                            @foreach ($jenjangPendidikanList as $opt)
                                                <option value="{{ $opt->id }}" @selected((int) old("orangtua.$peran.pendidikan_id", $row?->pendidikan_id) === $opt->id)>{{ $opt->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Pekerjaan</label>
                                        <select name="orangtua[{{ $peran }}][pekerjaan_id]" class="form-control">
                                            <option value="">— Pilih —</option>
                                            @foreach ($pekerjaanList as $opt)
                                                <option value="{{ $opt->id }}" @selected((int) old("orangtua.$peran.pekerjaan_id", $row?->pekerjaan_id) === $opt->id)>{{ $opt->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Penghasilan / Bulan</label>
                                        <select name="orangtua[{{ $peran }}][penghasilan_id]" class="form-control">
                                            <option value="">— Pilih —</option>
                                            @foreach ($penghasilanList as $opt)
                                                <option value="{{ $opt->id }}" @selected((int) old("orangtua.$peran.penghasilan_id", $row?->penghasilan_id) === $opt->id)>{{ $opt->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Agama</label>
                                        <select name="orangtua[{{ $peran }}][agama_id]" class="form-control">
                                            <option value="">— Pilih —</option>
                                            @foreach ($agamaList as $opt)
                                                <option value="{{ $opt->id }}" @selected((int) old("orangtua.$peran.agama_id", $row?->agama_id) === $opt->id)>{{ $opt->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>No. Telepon</label>
                                        <input type="text" name="orangtua[{{ $peran }}][telp]"
                                            class="form-control" maxlength="20"
                                            value="{{ old("orangtua.$peran.telp", $row?->telp) }}">
                                    </div>
                                    @if ($peran === 'ayah')
                                        <div class="col-md-4 form-group">
                                            <label>Jumlah Tanggungan (jiwa)</label>
                                            <input type="number" min="0" max="99"
                                                name="orangtua[{{ $peran }}][tanggungan]"
                                                class="form-control"
                                                value="{{ old("orangtua.$peran.tanggungan", $row?->tanggungan) }}">
                                            <p class="field-hint">Termasuk diri sendiri</p>
                                        </div>
                                    @else
                                        <div class="col-md-4"></div>
                                    @endif

                                    <div class="col-md-8 form-group">
                                        <label>Alamat</label>
                                        <input type="text" name="orangtua[{{ $peran }}][alamat]"
                                            class="form-control" maxlength="250"
                                            value="{{ old("orangtua.$peran.alamat", $row?->alamat) }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Kab / Kota</label>
                                        <select name="orangtua[{{ $peran }}][kota_id]"
                                            class="form-control select2-wilayah" data-level="2"
                                            data-placeholder="— Cari kota —">
                                            @if ($row?->kota_id)
                                                <option value="{{ $row->kota_id }}" selected>
                                                    {{ optional(\App\Models\Wilayah::find($row->kota_id))->nama }}
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group mb-1">
                                        <label>Kelurahan</label>
                                        <input type="text" name="orangtua[{{ $peran }}][kelurahan]"
                                            class="form-control" maxlength="100"
                                            value="{{ old("orangtua.$peran.kelurahan", $row?->kelurahan) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ══════════════ TAB 5: PENDAFTARAN ══════════════ --}}
                <div class="tab-pane fade" id="tab-pendaftaran">

                    <div class="fsec">
                        <div class="fsec-icon c-blue"><i class="dw dw-clipboard"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Data Pendaftaran</div>
                            <div class="fsec-desc">Jalur masuk, gelombang, dan tahun ajaran</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Jenjang Studi</label>
                            <select name="jenjang_studi_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($jenjangStudiList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('jenjang_studi_id', $m?->jenjang_studi_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Jalur Pendaftaran</label>
                            <select name="jalur_pendaftaran_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($jalurList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('jalur_pendaftaran_id', $m?->jalur_pendaftaran_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Gelombang</label>
                            <input type="number" min="1" max="99" name="gelombang_daftar" class="form-control"
                                placeholder="1"
                                value="{{ old('gelombang_daftar', $m?->gelombang_daftar) }}">
                            <p class="field-hint">Gelombang penerimaan</p>
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Tahun Ajaran</label>
                            <input type="number" min="2000" max="2100" name="tahun_ajaran" class="form-control"
                                placeholder="{{ date('Y') }}"
                                value="{{ old('tahun_ajaran', $m?->tahun_ajaran) }}">
                        </div>
                    </div>

                    <div class="fsec">
                        <div class="fsec-icon c-green"><i class="dw dw-book"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Pilihan Program Studi</div>
                            <div class="fsec-desc">Pilih hingga 2 program studi yang diminati</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>
                                Pilihan 1
                                <span class="badge badge-primary ml-1" style="font-size:10px;vertical-align:middle">Utama</span>
                            </label>
                            <select name="pilihan_prodi[1]" class="form-control">
                                <option value="">— Pilih Program Studi —</option>
                                @foreach ($prodiList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('pilihan_prodi.1', $pilihan->get(1)?->program_studi_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>
                                Pilihan 2
                                <span class="badge badge-secondary ml-1" style="font-size:10px;vertical-align:middle">Alternatif</span>
                            </label>
                            <select name="pilihan_prodi[2]" class="form-control">
                                <option value="">— Pilih Program Studi —</option>
                                @foreach ($prodiList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('pilihan_prodi.2', $pilihan->get(2)?->program_studi_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="fsec">
                        <div class="fsec-icon c-teal"><i class="dw dw-wallet"></i></div>
                        <div class="fsec-body">
                            <div class="fsec-title">Keuangan</div>
                            <div class="fsec-desc">Informasi sumber pembiayaan dan beasiswa</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Sumber Dana</label>
                            <select name="sumber_dana_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($sumberDanaList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('sumber_dana_id', $keuangan?->sumber_dana_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Persentase Beasiswa (%)</label>
                            <input type="number" min="0" max="100" name="biaya_kuliah" class="form-control"
                                placeholder="0"
                                value="{{ old('biaya_kuliah', $keuangan?->biaya_kuliah) }}">
                            <p class="field-hint">0 = bayar penuh &nbsp;·&nbsp; 100 = beasiswa penuh</p>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>No. Askes / BPJS</label>
                            <input type="text" name="no_askes" class="form-control" maxlength="50"
                                placeholder="Nomor kartu BPJS Kesehatan"
                                value="{{ old('no_askes', $keuangan?->no_askes) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Ukuran Jas Almamater</label>
                            <select name="ukuran_jas" class="form-control">
                                <option value="">— Pilih Ukuran —</option>
                                @foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $u)
                                    <option value="{{ $u }}" @selected(old('ukuran_jas', $keuangan?->ukuran_jas) === $u)>{{ $u }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

            </div>{{-- /tab-content --}}

            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <button type="button" class="btn btn-outline-secondary btn-prev" disabled>
                    <i class="dw dw-left-arrow mr-1"></i> Sebelumnya
                </button>
                <div>
                    <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-light mr-2">Batal</a>
                    <button type="submit" class="btn btn-primary btn-submit" style="display:none">
                        <i class="dw dw-save mr-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Mahasiswa' }}
                    </button>
                </div>
                <button type="button" class="btn btn-primary btn-next">
                    Berikutnya <i class="dw dw-right-arrow ml-1"></i>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('src/plugins/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
    $(function () {
        const $form   = $('#form-mahasiswa');
        const $tabs   = $('.nav-wizard .nav-link');
        const lastIdx = $tabs.length - 1;

        function activeIndex() { return $tabs.index($('.nav-wizard .nav-link.active')); }

        function syncButtons() {
            const i = activeIndex();
            $('.btn-prev').prop('disabled', i === 0);
            $('.btn-next').toggle(i < lastIdx);
            $('.btn-submit').toggle(i === lastIdx);
            $tabs.each(function (idx) { $(this).toggleClass('is-done', idx < i); });
        }

        $('.btn-next').on('click', function () {
            const i = activeIndex();
            if (i < lastIdx) $tabs.eq(i + 1).tab('show');
        });
        $('.btn-prev').on('click', function () {
            const i = activeIndex();
            if (i > 0) $tabs.eq(i - 1).tab('show');
        });
        $tabs.on('shown.bs.tab', syncButtons);
        syncButtons();

        // Password show / hide
        $(document).on('click', '.btn-pw-toggle', function () {
            const $inp   = $($(this).data('target'));
            const isText = $inp.attr('type') === 'text';
            $inp.attr('type', isText ? 'password' : 'text');
            $(this).find('i').toggleClass('dw-eye dw-hide');
        });

        // Select2 — SMTA
        $('.select2-smta').select2({
            width: '100%',
            placeholder: function () { return $(this).data('placeholder') || '— Pilih —'; },
            allowClear: true,
            ajax: {
                url: '{{ route('admin.lookup.smta') }}',
                dataType: 'json',
                delay: 250,
                data: params => ({ q: params.term || '' }),
                processResults: data => ({ results: data.results }),
            },
        });

        // Select2 — Wilayah
        $('.select2-wilayah').each(function () {
            const $el = $(this);
            $el.select2({
                width: '100%',
                placeholder: $el.data('placeholder') || '— Pilih —',
                allowClear: true,
                ajax: {
                    url: '{{ route('admin.lookup.wilayah') }}',
                    dataType: 'json',
                    delay: 250,
                    data: params => ({ q: params.term || '', level: $el.data('level') || 0 }),
                    processResults: data => ({ results: data.results }),
                },
            });
        });

        // AJAX submit
        $form.on('submit', function (e) {
            e.preventDefault();
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').remove();

            const $btn    = $('.btn-submit');
            const oldHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span> Menyimpan...');

            $.ajax({
                url:    $form.attr('action'),
                method: 'POST',
                data:   $form.serialize(),
                success: res => {
                    swalToast('success', res.message || 'Tersimpan.');
                    if (res.redirect) setTimeout(() => window.location = res.redirect, 600);
                },
                error: xhr => {
                    $btn.prop('disabled', false).html(oldHtml);
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errors = xhr.responseJSON.errors;
                        let firstField = null;
                        Object.keys(errors).forEach(name => {
                            const $input = $form.find(
                                '[name="' + name + '"], [name="' + name.replace(/\.(\w+)/g, '[$1]') + '"]'
                            ).first();
                            if ($input.length) {
                                $input.addClass('is-invalid');
                                $input.after('<div class="invalid-feedback d-block">' + errors[name][0] + '</div>');
                                if (!firstField) firstField = $input;
                            }
                        });
                        if (firstField) {
                            const $tab = firstField.closest('.tab-pane');
                            if ($tab.length) $tabs.filter('[href="#' + $tab.attr('id') + '"]').tab('show');
                            $('html, body').animate({ scrollTop: firstField.offset().top - 120 }, 200);
                        }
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
