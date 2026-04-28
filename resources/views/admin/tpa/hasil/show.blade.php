@extends('layouts.admin')

@section('title', 'Detail Hasil TPA')

@push('styles')
<style>
    /* ── Summary card ── */
    .result-card {
        background: #fff; border: 1px solid #e2e8f0;
        border-radius: 10px; padding: 24px 28px;
        margin-bottom: 20px;
    }
    .result-card-header {
        display: flex; justify-content: space-between; align-items: flex-start;
        padding-bottom: 18px; border-bottom: 1px solid #f1f5f9;
        margin-bottom: 18px; gap: 20px; flex-wrap: wrap;
    }
    .peserta-name { font-size: 17px; font-weight: 700; color: #0f172a; margin: 0 0 5px; }
    .peserta-meta { font-size: 13px; color: #64748b; margin: 0; }
    .score-group  { display: flex; gap: 28px; flex-wrap: wrap; }
    .score-item { text-align: right; }
    .score-item .score-val { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1; }
    .score-item .score-lbl { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 3px; }
    .score-item.highlight .score-val { color: #0d7c3f; }
    .score-sep { width: 1px; background: #e2e8f0; }

    /* ── Stat row ── */
    .stat-row {
        display: flex; gap: 0;
        border: 1px solid #e2e8f0; border-radius: 8px;
        overflow: hidden; margin-bottom: 20px;
    }
    .stat-cell {
        flex: 1; padding: 14px 18px;
        border-right: 1px solid #e2e8f0;
    }
    .stat-cell:last-child { border-right: none; }
    .stat-cell .sv { font-size: 22px; font-weight: 700; color: #0f172a; line-height: 1; }
    .stat-cell .sl { font-size: 12px; color: #94a3b8; margin-top: 3px; }
    .stat-cell.sc-benar  .sv { color: #16a34a; }
    .stat-cell.sc-salah  .sv { color: #dc2626; }
    .stat-cell.sc-kosong .sv { color: #d97706; }

    /* ── Filter tabs ── */
    .filter-tabs {
        display: flex; gap: 2px; margin-bottom: 16px;
        border-bottom: 2px solid #f1f5f9; padding-bottom: 0;
    }
    .filter-tab {
        padding: 7px 16px; font-size: 13px; font-weight: 500;
        color: #64748b; border: none; background: none; cursor: pointer;
        border-bottom: 2px solid transparent; margin-bottom: -2px;
        transition: color 0.15s, border-color 0.15s;
    }
    .filter-tab:hover { color: #0f172a; }
    .filter-tab.active { color: #0d7c3f; border-bottom-color: #0d7c3f; font-weight: 600; }
    .filter-tab.f-salah.active  { color: #dc2626; border-bottom-color: #dc2626; }
    .filter-tab.f-kosong.active { color: #d97706; border-bottom-color: #d97706; }

    /* ── Soal rows ── */
    .soal-row {
        border: 1px solid #e2e8f0; border-radius: 8px;
        margin-bottom: 8px; overflow: hidden; background: #fff;
    }
    .soal-row.s-benar  { border-left-width: 3px; border-left-color: #16a34a; }
    .soal-row.s-salah  { border-left-width: 3px; border-left-color: #dc2626; }
    .soal-row.s-kosong { border-left-width: 3px; border-left-color: #e2e8f0; }

    .soal-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 11px 16px; cursor: pointer; gap: 12px;
    }
    .soal-head:hover { background: #fafafa; }
    .soal-head-left { display: flex; align-items: center; gap: 12px; flex: 1; min-width: 0; }
    .soal-num {
        width: 28px; height: 28px; border-radius: 6px; flex-shrink: 0;
        background: #f1f5f9; color: #64748b;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700;
    }
    .s-benar .soal-num  { background: #f0fdf4; color: #16a34a; }
    .s-salah .soal-num  { background: #fef2f2; color: #dc2626; }

    .soal-text-preview {
        font-size: 13.5px; color: #334155; white-space: nowrap;
        overflow: hidden; text-overflow: ellipsis; flex: 1; min-width: 0;
    }

    .soal-meta { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
    .key-badge {
        font-size: 12px; font-weight: 600; padding: 2px 9px; border-radius: 5px;
        background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;
    }
    .pick-badge {
        font-size: 12px; font-weight: 600; padding: 2px 9px; border-radius: 5px;
    }
    .pick-badge.benar  { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .pick-badge.salah  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .pick-badge.kosong { background: #fafafa; color: #94a3b8; border: 1px solid #e2e8f0; }
    .status-pill {
        font-size: 11px; font-weight: 600; padding: 2px 10px; border-radius: 999px;
    }
    .sp-benar  { background: #f0fdf4; color: #16a34a; }
    .sp-salah  { background: #fef2f2; color: #dc2626; }
    .sp-kosong { background: #fffbeb; color: #92400e; }

    .toggle-chevron { color: #cbd5e1; font-size: 11px; transition: transform 0.18s; flex-shrink: 0; }
    .soal-row.expanded .toggle-chevron { transform: rotate(180deg); }

    /* ── Soal body (expanded) ── */
    .soal-body { display: none; padding: 16px 16px 16px 56px; border-top: 1px solid #f1f5f9; }
    .soal-row.expanded .soal-body { display: block; }
    .soal-full-text { font-size: 14px; color: #0f172a; line-height: 1.7; margin-bottom: 14px; }

    .opsi-list { display: flex; flex-direction: column; gap: 6px; }
    .opsi-item {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 8px 12px; border-radius: 6px;
        border: 1px solid #f1f5f9; background: #fafafa;
        font-size: 13.5px; color: #334155;
    }
    .opsi-item.is-answer { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
    .opsi-item.is-wrong  { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
    .opsi-ltr {
        width: 22px; height: 22px; border-radius: 4px; flex-shrink: 0;
        background: #e2e8f0; color: #475569;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; margin-top: 1px;
    }
    .opsi-item.is-answer .opsi-ltr { background: #16a34a; color: #fff; }
    .opsi-item.is-wrong  .opsi-ltr { background: #dc2626; color: #fff; }
    .opsi-tag-wrap { margin-left: auto; display: flex; gap: 4px; flex-shrink: 0; }
    .opsi-tag {
        font-size: 11px; font-weight: 600; padding: 1px 7px; border-radius: 4px;
    }
    .tag-kunci   { background: #dcfce7; color: #15803d; }
    .tag-pilihan { background: #dbeafe; color: #1d4ed8; }
    .tag-salah   { background: #fee2e2; color: #b91c1c; }
    .soal-bobot  { font-size: 12px; color: #94a3b8; margin-top: 10px; }

    .btn-expand-all {
        font-size: 12.5px; font-weight: 500; color: #64748b;
        background: none; border: 1px solid #e2e8f0; border-radius: 6px;
        padding: 5px 14px; cursor: pointer; transition: all 0.15s;
    }
    .btn-expand-all:hover { background: #f8fafc; color: #334155; }
</style>
@endpush

@section('content')
    @php
        $mhs = $attempt->mahasiswa;
        $durasiDetik = $attempt->durasiDetik();
        $durasiStr = $durasiDetik !== null
            ? intdiv($durasiDetik, 60) . ' mnt ' . ($durasiDetik % 60) . ' dtk'
            : '—';
    @endphp

    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Detail Hasil TPA</h2>
        <a href="{{ route('admin.tpa-hasil.index') }}" class="btn btn-light btn-sm">
            <i class="dw dw-left-arrow1"></i> Kembali
        </a>
    </div>

    {{-- Summary --}}
    <div class="result-card">
        <div class="result-card-header">
            <div>
                <h4 class="peserta-name">{{ $mhs?->nama_lengkap ?? '-' }}</h4>
                <p class="peserta-meta">
                    No. Peserta: <strong>{{ $mhs?->no_peserta ?? '-' }}</strong>
                    &nbsp;&middot;&nbsp; {{ $mhs?->email ?? '-' }}
                    &nbsp;&middot;&nbsp; {{ $attempt->tgl_mulai?->format('d M Y, H:i') }}
                    @if ($attempt->tgl_selesai)
                        &ndash; {{ $attempt->tgl_selesai->format('H:i') }}
                    @endif
                    &nbsp;&middot;&nbsp; Durasi: {{ $durasiStr }}
                </p>
            </div>
            <div class="score-group">
                <div class="score-item highlight">
                    <div class="score-val">{{ number_format($attempt->nilai_bobot, 2) }}</div>
                    <div class="score-lbl">Nilai Bobot</div>
                </div>
                <div class="score-sep"></div>
                <div class="score-item">
                    <div class="score-val">{{ number_format($attempt->nilai, 2) }}</div>
                    <div class="score-lbl">Nilai Mentah</div>
                </div>
                <div class="score-sep"></div>
                <div class="score-item">
                    <div class="score-val">{{ $attempt->jml_benar }} / {{ count($detail) }}</div>
                    <div class="score-lbl">Benar / Total</div>
                </div>
            </div>
        </div>

        {{-- Stat strip --}}
        <div class="stat-row">
            <div class="stat-cell sc-benar">
                <div class="sv">{{ $stats['benar'] }}</div>
                <div class="sl">Jawaban benar</div>
            </div>
            <div class="stat-cell sc-salah">
                <div class="sv">{{ $stats['salah'] }}</div>
                <div class="sl">Jawaban salah</div>
            </div>
            <div class="stat-cell sc-kosong">
                <div class="sv">{{ $stats['kosong'] }}</div>
                <div class="sl">Tidak dijawab</div>
            </div>
            <div class="stat-cell">
                <div class="sv" style="color:#64748b; font-size:16px; margin-top:3px;">{{ $durasiStr }}</div>
                <div class="sl">Durasi pengerjaan</div>
            </div>
        </div>

        {{-- Filter tabs + expand all --}}
        <div class="d-flex justify-content-between align-items-end">
            <div class="filter-tabs">
                <button class="filter-tab active" data-filter="all">Semua <span style="color:#94a3b8;">({{ count($detail) }})</span></button>
                <button class="filter-tab f-benar"  data-filter="benar">Benar <span style="color:#94a3b8;">({{ $stats['benar'] }})</span></button>
                <button class="filter-tab f-salah"  data-filter="salah">Salah <span style="color:#94a3b8;">({{ $stats['salah'] }})</span></button>
                <button class="filter-tab f-kosong" data-filter="kosong">Kosong <span style="color:#94a3b8;">({{ $stats['kosong'] }})</span></button>
            </div>
            <button class="btn-expand-all mb-1" id="btn-expand-all">Buka Semua</button>
        </div>
    </div>

    {{-- Soal list --}}
    <div id="soal-list">
        @foreach ($detail as $i => $s)
            @php
                $cls    = $s['benar'] ? 's-benar' : ($s['jawaban_camaba'] ? 's-salah' : 's-kosong');
                $filter = $s['benar'] ? 'benar'   : ($s['jawaban_camaba'] ? 'salah'   : 'kosong');
                $spCls  = $s['benar'] ? 'sp-benar': ($s['jawaban_camaba'] ? 'sp-salah': 'sp-kosong');
                $spTxt  = $s['benar'] ? 'Benar'   : ($s['jawaban_camaba'] ? 'Salah'   : 'Kosong');
                $pickCls = $s['jawaban_camaba']
                    ? ($s['benar'] ? 'benar' : 'salah')
                    : 'kosong';
            @endphp
            <div class="soal-row {{ $cls }}" data-filter="{{ $filter }}">
                <div class="soal-head" onclick="toggleSoal(this)">
                    <div class="soal-head-left">
                        <div class="soal-num">{{ $i + 1 }}</div>
                        <div class="soal-text-preview">{!! strip_tags($s['soal']) !!}</div>
                    </div>
                    <div class="soal-meta">
                        <span class="key-badge">Kunci: {{ $s['jawaban_benar'] }}</span>
                        <span class="pick-badge {{ $pickCls }}">
                            Jawaban: {{ $s['jawaban_camaba'] ?: '—' }}
                        </span>
                        <span class="status-pill {{ $spCls }}">{{ $spTxt }}</span>
                        <i class="dw dw-down-arrow toggle-chevron"></i>
                    </div>
                </div>
                <div class="soal-body">
                    <div class="soal-full-text">{!! $s['soal'] !!}</div>
                    <div class="opsi-list">
                        @foreach (['A','B','C','D','E'] as $j)
                            @php
                                $txt = $s['opsi'][$j] ?? null;
                                if (!$txt) continue;
                                $isKunci = strtoupper($s['jawaban_benar']) === $j;
                                $isPick  = strtoupper($s['jawaban_camaba'] ?? '') === $j;
                                $itemCls = $isKunci ? 'is-answer' : ($isPick ? 'is-wrong' : '');
                            @endphp
                            <div class="opsi-item {{ $itemCls }}">
                                <div class="opsi-ltr">{{ $j }}</div>
                                <div>{!! $txt !!}</div>
                                <div class="opsi-tag-wrap">
                                    @if ($isKunci) <span class="opsi-tag tag-kunci">Kunci</span> @endif
                                    @if ($isPick && $isKunci) <span class="opsi-tag tag-pilihan">Pilihan</span> @endif
                                    @if ($isPick && !$isKunci) <span class="opsi-tag tag-salah">Pilihan</span> @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="soal-bobot">Bobot soal: {{ $s['bobot'] }}</div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('scripts')
<script>
function toggleSoal(head) {
    head.closest('.soal-row').classList.toggle('expanded');
}

document.querySelectorAll('.filter-tab').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const f = this.dataset.filter;
        document.querySelectorAll('.soal-row').forEach(row => {
            row.style.display = (f === 'all' || row.dataset.filter === f) ? '' : 'none';
        });
    });
});

let allExpanded = false;
document.getElementById('btn-expand-all').addEventListener('click', function () {
    allExpanded = !allExpanded;
    document.querySelectorAll('.soal-row').forEach(r => r.classList.toggle('expanded', allExpanded));
    this.textContent = allExpanded ? 'Tutup Semua' : 'Buka Semua';
});
</script>
@endpush
