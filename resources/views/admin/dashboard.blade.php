@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('src/plugins/apexcharts/apexcharts.css') }}">
<style>
    .widget-style3 .widget-data {
        width: calc(100% - 60px);
        padding-right: 20px;
    }
    .widget-style3 .widget-icon {
        width: 60px;
        height: 60px;
        line-height: 60px;
        border-radius: 100%;
        text-align: center;
        font-size: 30px;
    }
</style>
@endpush

@section('content')
    <div class="title pb-20">
        <h2 class="h3 mb-0">Dashboard Overview</h2>
    </div>

    <!-- Welcome Banner -->
    <div class="card-box pd-20 height-100-p mb-30" style="background-image: url('{{ asset('vendors/images/wave.png') }}'); background-repeat: no-repeat; background-position: right bottom;">
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <img src="{{ asset('vendors/images/banner-img.png') }}" alt="Welcome" style="max-height: 180px;">
            </div>
            <div class="col-md-8">
                <h4 class="font-20 weight-500 mb-10 text-capitalize">
                    Selamat Datang Kembali,
                    <div class="weight-600 font-30 text-blue mt-1">{{ auth()->user()->name }}!</div>
                </h4>
                <p class="font-16 max-width-600 text-muted mb-0">
                    Anda berada di halaman Administrator Sistem Penerimaan Mahasiswa Baru. Pantau perkembangan pendaftaran, proses seleksi, hingga daftar ulang camaba dengan mudah melalui dashboard ini.
                </p>
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row pb-10">
        @php
            $cards = [
                ['label' => 'Total Pendaftar', 'value' => $ringkasan['total_mahasiswa'], 'icon' => 'dw-school',   'bg' => '#dcfce7', 'color' => '#0d7c3f'],
                ['label' => 'Lulus Seleksi',   'value' => $ringkasan['lulus'],           'icon' => 'dw-checked',  'bg' => '#d1fae5', 'color' => '#16a34a'],
                ['label' => 'Sudah Verifikasi','value' => $ringkasan['verifikasi_berkas'],'icon' => 'dw-document', 'bg' => '#fef3c7', 'color' => '#d97706'],
                ['label' => 'Daftar Ulang',    'value' => $ringkasan['daftar_ulang'],    'icon' => 'dw-trophy',   'bg' => '#fef2d8', 'color' => '#ca8a04'],
            ];
        @endphp
        @foreach ($cards as $c)
            <div class="col-xl-3 col-lg-3 col-md-6 mb-20">
                <div class="card-box height-100-p widget-style3 pd-20">
                    <div class="d-flex flex-wrap align-items-center">
                        <div class="widget-data">
                            <div class="weight-700 font-24 text-dark">{{ number_format($c['value']) }}</div>
                            <div class="font-14 text-secondary weight-500">{{ $c['label'] }}</div>
                        </div>
                        <div class="widget-icon" style="background-color: {{ $c['bg'] }}; color: {{ $c['color'] }};">
                            <div class="icon"><i class="icon-copy dw {{ $c['icon'] }}"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Charts -->
    <div class="row">
        <div class="col-lg-8 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="d-flex align-items-center justify-content-between mb-20">
                    <h5 class="h4 text-blue mb-0">Trend Pendaftaran</h5>
                    <a href="{{ route('admin.statistik.index') }}" class="btn btn-sm btn-outline-primary">Lihat Detail Statistik</a>
                </div>
                <div id="chart-trend"></div>
            </div>
        </div>
        <div class="col-lg-4 mb-30">
            <div class="card-box pd-20 height-100-p">
                <h5 class="h4 text-blue mb-20">Distribusi Jalur</h5>
                <div id="chart-jalur"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('src/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script>
$(function () {
    const trend = @json($trendPendaftaran);
    new ApexCharts(document.querySelector('#chart-trend'), {
        chart: { type: 'area', height: 350, toolbar: { show: false }, fontFamily: 'Poppins, sans-serif' },
        series: [{ name: 'Pendaftar Baru', data: trend.map(r => r.jumlah) }],
        xaxis: { categories: trend.map(r => r.label) },
        colors: ['#0d7c3f'],
        stroke: { curve: 'smooth', width: 3 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.1 } },
        dataLabels: { enabled: false },
        grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
        markers: { size: 5, colors: ['#fff'], strokeColors: '#0d7c3f', strokeWidth: 2, hover: { size: 7 } }
    }).render();

    const jalur = @json($perJalur);
    new ApexCharts(document.querySelector('#chart-jalur'), {
        chart: { type: 'donut', height: 350, fontFamily: 'Poppins, sans-serif' },
        series: jalur.map(r => r.jumlah),
        labels: jalur.map(r => r.label),
        colors: ['#0d7c3f', '#16a34a', '#fbbf24', '#d97706', '#84cc16'],
        legend: { position: 'bottom', horizontalAlign: 'center' },
        plotOptions: { pie: { donut: { size: '65%', labels: { show: true, name: { show: true }, value: { show: true }, total: { show: true, label: 'Total', color: '#373d3f' } } } } },
        dataLabels: { enabled: false },
        stroke: { show: true, colors: ['transparent'] }
    }).render();
});
</script>
@endpush
