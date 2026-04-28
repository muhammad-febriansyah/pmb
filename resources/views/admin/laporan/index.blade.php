@extends('layouts.admin')

@section('title', 'Laporan Camaba')

@section('content')
    <div class="title pb-20">
        <h2 class="h3 mb-0">Laporan Calon Mahasiswa</h2>
    </div>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card-box pd-20 mb-30">
                <h5 class="h4 text-blue mb-20">Filter Laporan</h5>
                <form action="{{ route('admin.laporan.export-excel') }}" method="GET">
                    <div class="form-group">
                        <label>Tahun Ajaran</label>
                        <select name="tahun_ajaran" class="form-control">
                            <option value="">— Semua —</option>
                            @foreach ($tahunList as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jenjang Studi</label>
                        <select name="jenjang_id" class="form-control">
                            <option value="">— Semua —</option>
                            @foreach ($jenjangList as $j)
                                <option value="{{ $j->id }}">{{ $j->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jalur Pendaftaran</label>
                        <select name="jalur_id" class="form-control">
                            <option value="">— Semua —</option>
                            @foreach ($jalurList as $j)
                                <option value="{{ $j->id }}">{{ $j->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status Seleksi</label>
                        <select name="status_seleksi" class="form-control">
                            <option value="">— Semua —</option>
                            <option value="LULUS">LULUS</option>
                            <option value="CADANGAN">CADANGAN</option>
                            <option value="TIDAK">TIDAK LULUS</option>
                        </select>
                    </div>
                    <div class="mt-30">
                        <button type="submit" class="btn btn-success btn-lg btn-block">
                            <i class="fa fa-file-excel-o"></i> Ekspor ke Excel (.xlsx)
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-md-4 col-lg-6">
            <div class="card-box pd-20 height-100-p">
                <div class="text-center py-5">
                    <i class="dw dw-file-3 font-48 text-muted mb-3"></i>
                    <h5 class="h4">Informasi Laporan</h5>
                    <p class="text-muted">Gunakan filter di samping untuk menspesifikkan data yang ingin diunduh. Data akan diekspor dalam format Microsoft Excel yang berisi detail identitas, pendidikan, dan status seleksi pendaftar.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
