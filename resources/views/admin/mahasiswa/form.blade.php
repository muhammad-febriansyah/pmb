@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/plugins/select2/dist/css/select2.min.css') }}">
    <style>
        .nav-wizard { border-bottom: 1px solid #e6e6e6; margin-bottom: 24px; }
        .nav-wizard .nav-link {
            border: none; border-radius: 0; padding: 14px 18px;
            color: #6c757d; font-weight: 500; position: relative;
        }
        .nav-wizard .nav-link.active { color: #1b00ff; background: transparent; }
        .nav-wizard .nav-link.active::after {
            content: ''; position: absolute; left: 0; right: 0; bottom: -1px;
            height: 3px; background: #1b00ff;
        }
        .nav-wizard .nav-link .step-num {
            display: inline-flex; align-items: center; justify-content: center;
            width: 26px; height: 26px; border-radius: 50%; background: #e9ecef;
            color: #6c757d; font-size: 13px; margin-right: 8px;
        }
        .nav-wizard .nav-link.active .step-num { background: #1b00ff; color: #fff; }
        .nav-wizard .nav-link.is-done .step-num { background: #28a745; color: #fff; }
        .form-section-title {
            font-size: 14px; font-weight: 600; color: #1b00ff;
            text-transform: uppercase; letter-spacing: 0.5px;
            margin: 8px 0 16px; padding-bottom: 6px; border-bottom: 1px dashed #dee2e6;
        }
        .select2-container--default .select2-selection--single { height: 38px; padding: 4px 6px; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
        .invalid-feedback.d-block { display: block; }
    </style>
@endpush

@section('content')
    @php
        $m         = $mahasiswa ?? null;
        $alamat    = $m?->alamat;
        $pendidikan= $m?->pendidikan;
        $keuangan  = $m?->keuangan;
        $ortu      = collect($m?->orangtua ?? [])->keyBy('peran');
        $pilihan   = collect($m?->pilihanProdi ?? [])->keyBy('urutan');
        $action    = $isEdit ? route('admin.mahasiswa.update', $m) : route('admin.mahasiswa.store');
        $method    = $isEdit ? 'PUT' : 'POST';
    @endphp

    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">{{ $isEdit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' }}</h2>
        <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-light">
            <i class="dw dw-left-arrow"></i> Kembali
        </a>
    </div>

    <div class="card-box pd-20">
        <ul class="nav nav-tabs nav-wizard" role="tablist">
            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-identitas"><span class="step-num">1</span>Identitas</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-alamat"><span class="step-num">2</span>Alamat</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-pendidikan"><span class="step-num">3</span>Pendidikan</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-orangtua"><span class="step-num">4</span>Orang Tua / Wali</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-pendaftaran"><span class="step-num">5</span>Pendaftaran &amp; Keuangan</a></li>
        </ul>

        <form id="form-mahasiswa" action="{{ $action }}" method="POST" autocomplete="off">
            @csrf
            @method($method)

            <div class="tab-content">
                {{-- ============ TAB 1: IDENTITAS ============ --}}
                <div class="tab-pane fade show active" id="tab-identitas">
                    <h6 class="form-section-title">Data Identitas</h6>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>No. Peserta</label>
                            <input type="text" name="no_peserta" class="form-control" maxlength="12"
                                value="{{ old('no_peserta', $m?->no_peserta) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>NIM</label>
                            <input type="text" name="nim" class="form-control" maxlength="20"
                                value="{{ old('nim', $m?->nim) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>NIK</label>
                            <input type="text" name="nik" class="form-control" maxlength="25"
                                value="{{ old('nik', $m?->nik) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>NISN</label>
                            <input type="text" name="nisn" class="form-control" maxlength="20"
                                value="{{ old('nisn', $m?->nisn) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>KIP</label>
                            <input type="text" name="kip" class="form-control" maxlength="25"
                                value="{{ old('kip', $m?->kip) }}">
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
                        <div class="col-md-8 form-group">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control" maxlength="100" required
                                value="{{ old('nama_lengkap', $m?->nama_lengkap) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required
                                value="{{ old('email', $m?->email) }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Password {!! $isEdit ? '<small class="text-muted">(kosongkan jika tidak diubah)</small>' : '<span class="text-danger">*</span>' !!}</label>
                            <input type="password" name="password" class="form-control" minlength="6" maxlength="60" {{ $isEdit ? '' : 'required' }}>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Status Akun</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="hidden" name="block" value="0">
                                <input type="checkbox" class="custom-control-input" id="sw-block" name="block" value="1"
                                    {{ old('block', $m?->block) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="sw-block">Blokir akun (tidak bisa login)</label>
                            </div>
                        </div>
                    </div>

                    <h6 class="form-section-title">Data Pribadi</h6>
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
                            <label>No. Telp / WA</label>
                            <div class="input-group">
                                <input type="text" name="telp" class="form-control" maxlength="16" placeholder="Telp"
                                    value="{{ old('telp', $m?->telp) }}">
                                <input type="text" name="no_wa" class="form-control" maxlength="16" placeholder="WA"
                                    value="{{ old('no_wa', $m?->no_wa) }}">
                            </div>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Agama</label>
                            <select name="agama_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($agamaList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('agama_id', $m?->agama_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Gol. Darah</label>
                            <select name="darah_id" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($darahList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('darah_id', $m?->darah_id) === $opt->id)>{{ $opt->golongan }}</option>
                                @endforeach
                            </select>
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
                        <div class="col-md-3 form-group">
                            <label>Tinggi (cm)</label>
                            <input type="text" name="tinggi" class="form-control" maxlength="5"
                                value="{{ old('tinggi', $m?->tinggi) }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Berat (kg)</label>
                            <input type="text" name="berat" class="form-control" maxlength="5"
                                value="{{ old('berat', $m?->berat) }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Hobi</label>
                            <input type="text" name="hobi" class="form-control" maxlength="100"
                                value="{{ old('hobi', $m?->hobi) }}">
                        </div>
                    </div>
                </div>

                {{-- ============ TAB 2: ALAMAT ============ --}}
                <div class="tab-pane fade" id="tab-alamat">
                    <h6 class="form-section-title">Alamat Asal (sesuai KTP)</h6>
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>Alamat</label>
                            <textarea name="alamat_asal" class="form-control" rows="2" maxlength="250">{{ old('alamat_asal', $alamat?->alamat_asal) }}</textarea>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Kode Pos</label>
                            <input type="text" name="alamat_asal_kodepos" class="form-control" maxlength="6"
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

                    <h6 class="form-section-title">Alamat Sekarang (Tempat Tinggal)</h6>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Alamat</label>
                            <textarea name="alamat_sekarang" class="form-control" rows="2" maxlength="250">{{ old('alamat_sekarang', $alamat?->alamat_sekarang) }}</textarea>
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
                            <label>Domisili</label>
                            <select name="domisili" class="form-control">
                                <option value="">— Pilih —</option>
                                <option value="1" @selected((int) old('domisili', $alamat?->domisili) === 1)>Sama dengan alamat asal</option>
                                <option value="2" @selected((int) old('domisili', $alamat?->domisili) === 2)>Berbeda</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- ============ TAB 3: PENDIDIKAN ============ --}}
                <div class="tab-pane fade" id="tab-pendidikan">
                    <h6 class="form-section-title">Pendidikan Terakhir (SMTA)</h6>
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
                            <label>Sekolah / SMTA</label>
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
                        <div class="col-md-12 form-group">
                            <label>Jurusan Pasca (S2/S3)</label>
                            <input type="text" name="jurusan_pasca" class="form-control" maxlength="50"
                                value="{{ old('jurusan_pasca', $pendidikan?->jurusan_pasca) }}">
                        </div>
                    </div>

                    <h6 class="form-section-title">Nilai Raport (UN/Akhir)</h6>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Matematika</label>
                            <input type="number" step="0.01" min="0" max="100" name="raport_matematika" class="form-control"
                                value="{{ old('raport_matematika', $pendidikan?->raport_matematika) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Bahasa Indonesia</label>
                            <input type="number" step="0.01" min="0" max="100" name="raport_indonesia" class="form-control"
                                value="{{ old('raport_indonesia', $pendidikan?->raport_indonesia) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Bahasa Inggris</label>
                            <input type="number" step="0.01" min="0" max="100" name="raport_inggris" class="form-control"
                                value="{{ old('raport_inggris', $pendidikan?->raport_inggris) }}">
                        </div>
                    </div>
                </div>

                {{-- ============ TAB 4: ORANG TUA ============ --}}
                <div class="tab-pane fade" id="tab-orangtua">
                    @foreach (['ayah' => 'Ayah', 'ibu' => 'Ibu', 'wali' => 'Wali'] as $peran => $label)
                        @php $row = $ortu->get($peran); @endphp
                        <h6 class="form-section-title">Data {{ $label }}</h6>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Nama {{ $label }}</label>
                                <input type="text" name="orangtua[{{ $peran }}][nama]" class="form-control" maxlength="100"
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
                                <label>Pendidikan</label>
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
                                <label>Penghasilan</label>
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
                                <label>Telp</label>
                                <input type="text" name="orangtua[{{ $peran }}][telp]" class="form-control" maxlength="20"
                                    value="{{ old("orangtua.$peran.telp", $row?->telp) }}">
                            </div>
                            @if ($peran === 'ayah')
                                <div class="col-md-4 form-group">
                                    <label>Tanggungan (jiwa)</label>
                                    <input type="number" min="0" max="99" name="orangtua[{{ $peran }}][tanggungan]" class="form-control"
                                        value="{{ old("orangtua.$peran.tanggungan", $row?->tanggungan) }}">
                                </div>
                            @else
                                <div class="col-md-4"></div>
                            @endif

                            <div class="col-md-8 form-group">
                                <label>Alamat</label>
                                <input type="text" name="orangtua[{{ $peran }}][alamat]" class="form-control" maxlength="250"
                                    value="{{ old("orangtua.$peran.alamat", $row?->alamat) }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Kab / Kota</label>
                                <select name="orangtua[{{ $peran }}][kota_id]" class="form-control select2-wilayah" data-level="2"
                                    data-placeholder="— Cari kota —">
                                    @if ($row?->kota_id)
                                        <option value="{{ $row->kota_id }}" selected>
                                            {{ optional(\App\Models\Wilayah::find($row->kota_id))->nama }}
                                        </option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Kelurahan</label>
                                <input type="text" name="orangtua[{{ $peran }}][kelurahan]" class="form-control" maxlength="100"
                                    value="{{ old("orangtua.$peran.kelurahan", $row?->kelurahan) }}">
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ============ TAB 5: PENDAFTARAN & KEUANGAN ============ --}}
                <div class="tab-pane fade" id="tab-pendaftaran">
                    <h6 class="form-section-title">Data Pendaftaran</h6>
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
                                value="{{ old('gelombang_daftar', $m?->gelombang_daftar) }}">
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Tahun Ajaran</label>
                            <input type="number" min="2000" max="2100" name="tahun_ajaran" class="form-control"
                                value="{{ old('tahun_ajaran', $m?->tahun_ajaran) }}">
                        </div>
                    </div>

                    <h6 class="form-section-title">Pilihan Program Studi</h6>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Pilihan 1</label>
                            <select name="pilihan_prodi[1]" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($prodiList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('pilihan_prodi.1', $pilihan->get(1)?->program_studi_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Pilihan 2</label>
                            <select name="pilihan_prodi[2]" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach ($prodiList as $opt)
                                    <option value="{{ $opt->id }}" @selected((int) old('pilihan_prodi.2', $pilihan->get(2)?->program_studi_id) === $opt->id)>{{ $opt->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h6 class="form-section-title">Keuangan</h6>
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
                            <label>Biaya Kuliah (% beasiswa)</label>
                            <input type="number" min="0" max="99" name="biaya_kuliah" class="form-control"
                                value="{{ old('biaya_kuliah', $keuangan?->biaya_kuliah) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>No. Askes / BPJS</label>
                            <input type="text" name="no_askes" class="form-control" maxlength="50"
                                value="{{ old('no_askes', $keuangan?->no_askes) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Ukuran Jas</label>
                            <select name="ukuran_jas" class="form-control">
                                <option value="">— Pilih —</option>
                                @foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $u)
                                    <option value="{{ $u }}" @selected(old('ukuran_jas', $keuangan?->ukuran_jas) === $u)>{{ $u }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                <button type="button" class="btn btn-light btn-prev" disabled>
                    <i class="dw dw-left-arrow"></i> Sebelumnya
                </button>
                <div>
                    <button type="button" class="btn btn-outline-secondary mr-2" onclick="window.location='{{ route('admin.mahasiswa.index') }}'">Batal</button>
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="dw dw-save"></i> {{ $isEdit ? 'Update' : 'Simpan' }}
                    </button>
                </div>
                <button type="button" class="btn btn-primary btn-next">
                    Berikutnya <i class="dw dw-right-arrow"></i>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('src/plugins/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
    $(function () {
        const $form = $('#form-mahasiswa');
        const $tabs = $('.nav-wizard .nav-link');
        const lastIdx = $tabs.length - 1;

        function activeIndex () {
            return $tabs.index($('.nav-wizard .nav-link.active'));
        }

        function syncButtons () {
            const i = activeIndex();
            $('.btn-prev').prop('disabled', i === 0);
            $('.btn-next').toggle(i < lastIdx);
            $('.btn-submit').toggle(i === lastIdx);

            $tabs.each(function (idx) {
                $(this).toggleClass('is-done', idx < i);
            });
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

            const $btn = $('.btn-submit');
            const oldHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span> Menyimpan...');

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: $form.serialize(),
                success: res => {
                    swalToast('success', res.message || 'Tersimpan.');
                    if (res.redirect) {
                        setTimeout(() => window.location = res.redirect, 600);
                    }
                },
                error: xhr => {
                    $btn.prop('disabled', false).html(oldHtml);
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errors = xhr.responseJSON.errors;
                        let firstField = null;
                        Object.keys(errors).forEach(name => {
                            const $input = $form.find('[name="' + name + '"], [name="' + name.replace(/\.(\w+)/g, '[$1]') + '"]').first();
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
