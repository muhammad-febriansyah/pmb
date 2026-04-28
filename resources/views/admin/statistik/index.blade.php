@extends('layouts.admin')

@section('title', 'Statistik Camaba')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('src/plugins/apexcharts/apexcharts.css') }}">
@endpush

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Statistik Camaba</h2>
        <div class="d-flex align-items-center">
            <label class="mb-0 mr-2">Tahun Ajaran:</label>
            <select id="filter-tahun" class="form-control" style="max-width:160px">
                <option value="">— Semua —</option>
                @foreach ($tahunAjaranList as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row" id="ringkasan-cards">
        @foreach (['Total Mahasiswa', 'Lulus Seleksi', 'Verifikasi Berkas', 'Daftar Ulang'] as $label)
            <div class="col-md-6 col-xl-3 mb-4">
                <div class="card-box pd-20 height-100-p">
                    <h6 class="text-muted mb-2">{{ $label }}</h6>
                    <h3 class="mb-0 stat-number" data-key="{{ ['Total Mahasiswa' => 'total_mahasiswa', 'Lulus Seleksi' => 'lulus', 'Verifikasi Berkas' => 'verifikasi_berkas', 'Daftar Ulang' => 'daftar_ulang'][$label] }}">—</h3>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card-box pd-20">
                <h6 class="text-muted mb-3">Trend Pendaftaran (12 Bulan)</h6>
                <div id="chart-trend"></div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card-box pd-20">
                <h6 class="text-muted mb-3">Status Seleksi</h6>
                <div id="chart-status"></div>
            </div>
        </div>
        <div class="col-lg-7 mb-4">
            <div class="card-box pd-20">
                <h6 class="text-muted mb-3">Pendaftar per Program Studi (Pilihan 1)</h6>
                <div id="chart-prodi"></div>
            </div>
        </div>
        <div class="col-lg-5 mb-4">
            <div class="card-box pd-20">
                <h6 class="text-muted mb-3">Distribusi Jalur</h6>
                <div id="chart-jalur"></div>
            </div>
        </div>
        <div class="col-12 mb-4">
            <div class="card-box pd-20">
                <h6 class="text-muted mb-3">Pendaftar per Jenjang Studi</h6>
                <div id="chart-jenjang"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('src/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script>
$(function () {
    const charts = {};

    function makeChart (selector, config) {
        if (charts[selector]) {
            charts[selector].destroy();
        }
        const c = new ApexCharts(document.querySelector(selector), config);
        c.render();
        charts[selector] = c;
    }

    function load (tahun) {
        swalLoading('Memuat statistik');
        $.get('{{ route('admin.statistik.data') }}', { tahun_ajaran: tahun || '' }, function (res) {
            swalClose();
            if (!res.ok) return swalError();
            renderAll(res.data);
        }).fail(handleAjaxError);
    }

    function renderAll (d) {
        $('.stat-number').each(function () {
            const k = $(this).data('key');
            $(this).text(new Intl.NumberFormat('id-ID').format(d.ringkasan[k] ?? 0));
        });

        makeChart('#chart-trend', {
            chart: { type: 'area', height: 320, toolbar: { show: false } },
            series: [{ name: 'Pendaftar', data: d.trend.map(r => r.jumlah) }],
            xaxis: { categories: d.trend.map(r => r.label) },
            colors: ['#0d7c3f'],
            stroke: { curve: 'smooth', width: 2.5 },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.05 } },
            dataLabels: { enabled: false },
            grid: { borderColor: '#f1f5f9' },
        });

        makeChart('#chart-status', {
            chart: { type: 'pie', height: 320 },
            series: d.per_status.map(r => r.jumlah),
            labels: d.per_status.map(r => r.label),
            colors: ['#16a34a', '#dc2626', '#d97706', '#94a3b8', '#475569'],
            legend: { position: 'bottom' },
        });

        makeChart('#chart-prodi', {
            chart: { type: 'bar', height: 360, toolbar: { show: false } },
            series: [{ name: 'Pendaftar', data: d.per_prodi.map(r => r.jumlah) }],
            xaxis: { categories: d.per_prodi.map(r => r.label) },
            plotOptions: { bar: { horizontal: true, distributed: true, borderRadius: 4 } },
            colors: ['#0d7c3f', '#16a34a', '#334155', '#475569', '#64748b', '#94a3b8'],
            dataLabels: { enabled: true },
            legend: { show: false },
        });

        makeChart('#chart-jalur', {
            chart: { type: 'donut', height: 320 },
            series: d.per_jalur.map(r => r.jumlah),
            labels: d.per_jalur.map(r => r.label),
            colors: ['#0d7c3f', '#16a34a', '#334155', '#475569', '#94a3b8'],
            legend: { position: 'bottom' },
            plotOptions: { pie: { donut: { labels: { show: true, total: { show: true, label: 'Total' } } } } },
        });

        makeChart('#chart-jenjang', {
            chart: { type: 'bar', height: 280, toolbar: { show: false } },
            series: [{ name: 'Pendaftar', data: d.per_jenjang.map(r => r.jumlah) }],
            xaxis: { categories: d.per_jenjang.map(r => r.label) },
            plotOptions: { bar: { distributed: true, borderRadius: 4, columnWidth: '40%' } },
            colors: ['#0d7c3f', '#334155', '#64748b', '#94a3b8'],
            dataLabels: { enabled: true },
            legend: { show: false },
        });
    }

    $('#filter-tahun').on('change', function () {
        load(this.value);
    });

    load('');
});
</script>
@endpush
