@extends('layouts.admin')

@section('title', 'Pengaturan TPA')

@section('content')
    <div class="title pb-20">
        <h2 class="h3 mb-0">Pengaturan Tes TPA</h2>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card-box pd-20 height-100-p">
                <h6 class="text-muted mb-2">Bank Soal</h6>
                <p class="display-4 font-weight-bold mb-1">{{ number_format($soalTotal) }}</p>
                <p class="text-muted mb-0">Total soal di sistem</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card-box pd-20 height-100-p">
                <h6 class="text-muted mb-2">Soal Aktif</h6>
                <p class="display-4 font-weight-bold text-success mb-1">{{ number_format($soalAktif) }}</p>
                <p class="text-muted mb-0">Hanya soal aktif yang akan dirandom untuk camaba.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card-box pd-20 height-100-p">
                <h6 class="text-muted mb-2">Status Tes</h6>
                <p class="display-4 font-weight-bold mb-1">
                    @if ($setting->aktif)
                        <span class="text-success">ON</span>
                    @else
                        <span class="text-danger">OFF</span>
                    @endif
                </p>
                <p class="text-muted mb-0">{{ $setting->aktif ? 'Camaba bisa mengakses tes.' : 'Tes ditutup untuk semua camaba.' }}</p>
            </div>
        </div>
    </div>

    <div class="card-box pd-20">
        <form id="form-setting" autocomplete="off">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Jumlah Soal per Tes <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah_soal" class="form-control" min="1" max="200" required
                        value="{{ old('jumlah_soal', $setting->jumlah_soal) }}">
                    <small class="text-muted">Soal akan dirandom dari bank soal yang aktif.</small>
                </div>
                <div class="col-md-4 form-group">
                    <label>Durasi (menit) <span class="text-danger">*</span></label>
                    <input type="number" name="durasi_menit" class="form-control" min="1" max="600" required
                        value="{{ old('durasi_menit', $setting->durasi_menit) }}">
                </div>
                <div class="col-md-4 form-group">
                    <label>Nilai Minimal Lulus <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_minimal" class="form-control" required
                        value="{{ old('nilai_minimal', $setting->nilai_minimal) }}">
                    <small class="text-muted">Nilai dalam persen (0-100).</small>
                </div>
                <div class="col-md-12 form-group">
                    <label>Petunjuk Pengerjaan</label>
                    <textarea name="info" class="form-control" rows="5" maxlength="2000"
                        placeholder="Tampilkan ke camaba sebelum mulai mengerjakan tes...">{{ old('info', $setting->info) }}</textarea>
                </div>
                <div class="col-md-12 form-group">
                    <div class="custom-control custom-switch">
                        <input type="hidden" name="aktif" value="0">
                        <input type="checkbox" id="setting-aktif" name="aktif" value="1" class="custom-control-input"
                            {{ $setting->aktif ? 'checked' : '' }}>
                        <label class="custom-control-label" for="setting-aktif">Tes TPA aktif (camaba bisa mengerjakan)</label>
                    </div>
                </div>
            </div>

            <div class="border-top pt-3 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary"><i class="dw dw-save"></i> Simpan Pengaturan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#form-setting').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route('admin.tpa-setting.update') }}',
            method: 'POST',
            data: $(this).serialize(),
            success: res => swalToast('success', res.message),
            error: handleAjaxError,
        });
    });
});
</script>
@endpush
