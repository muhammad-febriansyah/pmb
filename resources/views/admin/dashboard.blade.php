@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('src/plugins/apexcharts/apexcharts.css') }}">
<style>
    .widget-style3 .widget-data { width: calc(100% - 52px); padding-right: 16px; }
    .widget-style3 .widget-icon {
        width: 52px; height: 52px; line-height: 52px;
        border-radius: 10px; text-align: center; font-size: 24px;
        background: #f1f5f9; color: #64748b;
        display: flex; align-items: center; justify-content: center;
    }

    /* Funnel */
    .funnel-row { display: flex; align-items: stretch; gap: 0; overflow-x: auto; }
    .funnel-step {
        flex: 1; min-width: 100px;
        display: flex; flex-direction: column; align-items: center;
        position: relative; padding: 16px 8px 12px;
        background: #fff; border-top: 2px solid #e2e8f0;
    }
    .funnel-step:first-child { border-radius: 8px 0 0 8px; }
    .funnel-step:last-child  { border-radius: 0 8px 8px 0; }
    .funnel-step:not(:last-child)::after {
        content: '';
        position: absolute; right: -10px; top: 50%;
        transform: translateY(-50%);
        width: 0; height: 0;
        border-top: 10px solid transparent;
        border-bottom: 10px solid transparent;
        border-left: 10px solid #e2e8f0;
        z-index: 2;
    }
    .funnel-step.active { border-top-color: var(--pmb-primary); }
    .funnel-step.active::after { border-left-color: var(--pmb-primary); }
    .funnel-step .fs-icon {
        width: 38px; height: 38px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 17px; margin-bottom: 8px;
        background: #f1f5f9; color: #94a3b8;
    }
    .funnel-step.active .fs-icon { background: #f0fdf4; color: var(--pmb-primary); }
    .funnel-step .fs-count { font-size: 20px; font-weight: 700; color: #0f172a; line-height: 1; }
    .funnel-step .fs-label { font-size: 10.5px; color: #94a3b8; text-align: center; margin-top: 4px; }
    .funnel-step .fs-pct   { font-size: 10px; color: #cbd5e1; margin-top: 2px; }

    /* TPA mini stats */
    .tpa-stat { text-align: center; padding: 12px 8px; border-radius: 7px; background: #f8fafc; border: 1px solid #f1f5f9; }
    .tpa-stat .val { font-size: 18px; font-weight: 700; color: #0f172a; }
    .tpa-stat .lbl { font-size: 10.5px; color: #94a3b8; margin-top: 2px; }

    /* Table */
    .dash-table th { font-size: 11.5px; font-weight: 600; color: #94a3b8; border-bottom: 1px solid #f1f5f9; padding: 8px 10px; text-transform: uppercase; letter-spacing: 0.04em; }
    .dash-table td { font-size: 13px; padding: 10px; border-bottom: 1px solid #f8fafc; vertical-align: middle; }
    .dash-table tr:last-child td { border-bottom: none; }

    .badge-jalur { font-size: 11px; padding: 2px 8px; border-radius: 5px; background: #f1f5f9; color: #475569; font-weight: 500; border: 1px solid #e2e8f0; }
    .badge-via   { font-size: 11px; padding: 2px 7px; border-radius: 5px; font-weight: 500; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
    .badge-nilai { font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 5px; }
    .badge-nilai.good { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .badge-nilai.mid  { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .badge-nilai.bad  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    .avatar-sm {
        width: 30px; height: 30px; border-radius: 7px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; flex-shrink: 0;
        background: #f1f5f9; color: #475569;
    }
    .section-title {
        font-size: 14px; font-weight: 600; color: #334155;
        display: flex; align-items: center; gap: 8px; margin-bottom: 16px;
    }
    .section-title i { font-size: 16px; color: #94a3b8; }
</style>
@endpush

@section('content')
    <div class="title pb-20">
        <h2 class="h3 mb-0">Dashboard Overview</h2>
    </div>

    {{-- Welcome Banner --}}
    <div class="card-box pd-20 height-100-p mb-30" style="border-left: 4px solid var(--pmb-primary);">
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

    {{-- Stat Cards --}}
    <div class="row pb-10">
        @php
            $cards = [
                ['label' => 'Total Pendaftar', 'value' => $ringkasan['total_mahasiswa'], 'icon' => 'dw-school'],
                ['label' => 'Lulus Seleksi',   'value' => $ringkasan['lulus'],           'icon' => 'dw-checked'],
                ['label' => 'Sudah Verifikasi','value' => $ringkasan['verifikasi_berkas'],'icon' => 'dw-file'],
                ['label' => 'Daftar Ulang',    'value' => $ringkasan['daftar_ulang'],    'icon' => 'dw-crown'],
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
                        <div class="widget-icon">
                            <div class="icon"><i class="icon-copy dw {{ $c['icon'] }}"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Funnel Seleksi --}}
    <div class="card-box pd-20 mb-30">
        <div class="section-title">
            <i class="dw dw-filter"></i> Funnel Seleksi
        </div>
        @php $totalFunnel = $funnelSeleksi[0]['jumlah'] ?: 1; @endphp
        <div class="funnel-row">
            @foreach ($funnelSeleksi as $i => $step)
                @php $pct = $i === 0 ? 100 : round($step['jumlah'] / $totalFunnel * 100); @endphp
                <div class="funnel-step {{ $step['jumlah'] > 0 ? 'active' : '' }}">
                    <div class="fs-icon"><i class="dw {{ $step['icon'] }}"></i></div>
                    <div class="fs-count">{{ number_format($step['jumlah']) }}</div>
                    <div class="fs-label">{{ $step['label'] }}</div>
                    <div class="fs-pct">{{ $pct }}%</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Charts Row 1 --}}
    <div class="row">
        <div class="col-lg-8 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="d-flex align-items-center justify-content-between mb-20">
                    <div class="section-title mb-0"><i class="dw dw-analytics1"></i> Trend Pendaftaran</div>
                    <a href="{{ route('admin.statistik.index') }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                </div>
                <div id="chart-trend"></div>
            </div>
        </div>
        <div class="col-lg-4 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="section-title"><i class="dw dw-pie-chart"></i> Distribusi Jalur</div>
                <div id="chart-jalur"></div>
            </div>
        </div>
    </div>

    {{-- Charts Row 2 --}}
    <div class="row">
        <div class="col-lg-6 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="section-title"><i class="dw dw-school"></i> Pendaftar per Program Studi</div>
                <div id="chart-prodi"></div>
            </div>
        </div>
        <div class="col-lg-3 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="section-title"><i class="dw dw-user-1"></i> Distribusi Gender</div>
                <div id="chart-gender"></div>
                <div class="d-flex justify-content-around mt-10">
                    <div class="text-center">
                        <div class="weight-700 font-18" style="color:#0f172a;">{{ number_format($distribusiGender['L']) }}</div>
                        <div class="font-12 text-secondary">Laki-laki</div>
                    </div>
                    <div class="text-center">
                        <div class="weight-700 font-18" style="color:#0f172a;">{{ number_format($distribusiGender['P']) }}</div>
                        <div class="font-12 text-secondary">Perempuan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="section-title"><i class="dw dw-edit"></i> Statistik TPA</div>
                <div class="row g-2">
                    <div class="col-6">
                        <div class="tpa-stat">
                            <div class="val">{{ $statistikTpa['rata_rata'] }}</div>
                            <div class="lbl">Rata-rata</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="tpa-stat">
                            <div class="val" style="color:#16a34a;">{{ $statistikTpa['tertinggi'] }}</div>
                            <div class="lbl">Tertinggi</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="tpa-stat">
                            <div class="val" style="color:#dc2626;">{{ $statistikTpa['terendah'] }}</div>
                            <div class="lbl">Terendah</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="tpa-stat">
                            <div class="val">{{ $statistikTpa['total'] }}</div>
                            <div class="lbl">Total Peserta</div>
                        </div>
                    </div>
                </div>
                <hr class="my-15">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="font-13 text-secondary">Lulus TPA</span>
                    <span class="weight-700 font-15" style="color:#0d7c3f;">{{ $statistikTpa['lulus'] }} / {{ $statistikTpa['total'] }}</span>
                </div>
                @php $passRate = $statistikTpa['total'] > 0 ? round($statistikTpa['lulus'] / $statistikTpa['total'] * 100) : 0; @endphp
                <div class="progress mt-8" style="height:6px; border-radius:10px;">
                    <div class="progress-bar bg-success" style="width:{{ $passRate }}%; border-radius:10px;"></div>
                </div>
                <div class="font-11 text-secondary mt-4">Pass rate: {{ $passRate }}%</div>
            </div>
        </div>
    </div>

    {{-- Tables Row --}}
    <div class="row">
        <div class="col-lg-7 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="d-flex align-items-center justify-content-between mb-15">
                    <div class="section-title mb-0"><i class="dw dw-user-1"></i> Pendaftar Terbaru</div>
                    <a href="{{ route('admin.mahasiswa.index') }}" class="font-12 text-primary">Lihat Semua</a>
                </div>
                <table class="table dash-table mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>No. Peserta</th>
                            <th>Jalur</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendaftarTerbaru as $m)
                            @php
                                $inisial = collect(explode(' ', trim($m->nama_lengkap)))->take(2)->map(fn($w) => strtoupper($w[0]))->implode('');
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar-sm">{{ $inisial }}</span>
                                        <div>
                                            <div class="font-13 weight-500">{{ $m->nama_lengkap }}</div>
                                            <div class="font-11 text-secondary">{{ $m->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="font-12 text-secondary">{{ $m->no_peserta }}</td>
                                <td><span class="badge-jalur">{{ $m->jalur ?? '-' }}</span></td>
                                <td class="font-12 text-secondary">{{ $m->tgl_daftar ? $m->tgl_daftar->format('d M Y') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-5 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="d-flex align-items-center justify-content-between mb-15">
                    <div class="section-title mb-0"><i class="dw dw-chat"></i> Wawancara Terbaru</div>
                    <a href="{{ route('admin.wawancara.index') }}" class="font-12 text-primary">Lihat Semua</a>
                </div>
                <table class="table dash-table mb-0">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>Tanggal</th>
                            <th>Via</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($wawancaraTerbaru as $w)
                            @php
                                $nilaiClass = !$w->nilai ? '' : ($w->nilai >= 75 ? 'good' : ($w->nilai >= 60 ? 'mid' : 'bad'));
                            @endphp
                            <tr>
                                <td>
                                    <div class="font-13 weight-500">{{ Str::limit($w->nama_lengkap, 22) }}</div>
                                    <div class="font-11 text-secondary">{{ $w->no_peserta }}</div>
                                </td>
                                <td class="font-12 text-secondary">{{ $w->jadwal_tanggal->format('d M Y') }}</td>
                                <td>
                                    <span class="badge-via {{ strtolower($w->via) }}">{{ $w->via }}</span>
                                </td>
                                <td>
                                    @if ($w->nilai)
                                        <span class="badge-nilai {{ $nilaiClass }}">{{ $w->nilai }}</span>
                                    @else
                                        <span class="text-secondary font-12">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('src/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script>
$(function () {
    // Trend pendaftaran
    const trend = @json($trendPendaftaran);
    new ApexCharts(document.querySelector('#chart-trend'), {
        chart: { type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'Poppins, sans-serif' },
        series: [{ name: 'Pendaftar Baru', data: trend.map(r => r.jumlah) }],
        xaxis: { categories: trend.map(r => r.label), labels: { rotate: -30, style: { fontSize: '11px' } } },
        colors: ['#0d7c3f'],
        stroke: { curve: 'smooth', width: 3 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.05 } },
        dataLabels: { enabled: false },
        grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
        markers: { size: 5, colors: ['#fff'], strokeColors: '#0d7c3f', strokeWidth: 2, hover: { size: 7 } }
    }).render();

    // Distribusi jalur
    const jalur = @json($perJalur);
    new ApexCharts(document.querySelector('#chart-jalur'), {
        chart: { type: 'donut', height: 280, fontFamily: 'Poppins, sans-serif' },
        series: jalur.map(r => r.jumlah),
        labels: jalur.map(r => r.label),
        colors: ['#0d7c3f', '#16a34a', '#475569', '#94a3b8', '#cbd5e1'],
        legend: { position: 'bottom', horizontalAlign: 'center', fontSize: '12px' },
        plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'Total', color: '#334155' } } } } },
        dataLabels: { enabled: false },
        stroke: { show: false }
    }).render();

    // Per prodi (horizontal bar)
    const prodi = @json($perProdi);
    new ApexCharts(document.querySelector('#chart-prodi'), {
        chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'Poppins, sans-serif' },
        plotOptions: { bar: { horizontal: true, borderRadius: 3, dataLabels: { position: 'end' } } },
        series: [{ name: 'Pendaftar', data: prodi.map(r => r.jumlah) }],
        xaxis: { categories: prodi.map(r => r.label), labels: { style: { fontSize: '12px', colors: '#64748b' } } },
        colors: ['#0d7c3f'],
        dataLabels: { enabled: true, style: { fontSize: '11px', colors: ['#fff'] }, offsetX: -6 },
        grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
    }).render();

    // Gender donut
    const gender = @json($distribusiGender);
    new ApexCharts(document.querySelector('#chart-gender'), {
        chart: { type: 'donut', height: 200, fontFamily: 'Poppins, sans-serif' },
        series: [gender.L, gender.P],
        labels: ['Laki-laki', 'Perempuan'],
        colors: ['#334155', '#94a3b8'],
        legend: { show: false },
        plotOptions: { pie: { donut: { size: '70%', labels: { show: true, total: { show: true, label: 'Total', color: '#334155' } } } } },
        dataLabels: { enabled: false },
        stroke: { show: false }
    }).render();
});
</script>
@endpush
