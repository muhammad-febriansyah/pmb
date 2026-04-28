@extends('layouts.camaba')

@section('title', 'Tes TPA Berjalan')

@push('styles')
<style>
    /* ── Layout ── */
    .tpa-test-wrap {
        display: grid;
        grid-template-columns: 1fr 270px;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 991px) {
        .tpa-test-wrap { grid-template-columns: 1fr; }
        .tpa-sidebar { order: -1; }
    }

    /* ── Timer bar ── */
    .tpa-timer {
        position: sticky; top: 0; z-index: 60;
        display: flex; align-items: center; justify-content: space-between;
        background: #1e293b; color: #fff;
        border-radius: 8px; padding: 10px 18px;
        margin-bottom: 16px;
    }
    .tpa-timer.warn   { background: #92400e; }
    .tpa-timer.danger { background: #991b1b; animation: blink 0.8s infinite; }
    @keyframes blink { 50% { opacity: 0.8; } }
    .tpa-timer-left h6  { margin: 0; font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.9); }
    .tpa-timer-left p   { margin: 0; font-size: 11.5px; color: rgba(255,255,255,0.55); }
    .tpa-clock {
        font-size: 26px; font-weight: 700;
        font-family: 'Courier New', monospace;
        letter-spacing: 2px;
    }

    /* ── Question card ── */
    .soal-card {
        background: #fff; border: 1px solid var(--pmb-border);
        border-radius: 10px; padding: 24px 24px 18px;
        display: none;
    }
    .soal-card.active { display: block; }
    .soal-badge {
        display: inline-flex; align-items: center; gap: 7px;
        background: #f1f5f9; color: #64748b;
        border: 1px solid var(--pmb-border);
        border-radius: 6px; padding: 3px 12px;
        font-size: 12px; font-weight: 600; margin-bottom: 14px;
    }
    .soal-progress-bar {
        height: 3px; background: #f1f5f9; border-radius: 4px;
        margin-bottom: 18px; overflow: hidden;
    }
    .soal-progress-fill {
        height: 100%; background: var(--pmb-primary);
        border-radius: 4px; transition: width 0.3s;
    }
    .soal-text {
        font-size: 14.5px; color: var(--pmb-text); line-height: 1.75;
        margin-bottom: 20px; font-weight: 500;
    }

    /* ── Options ── */
    .opsi-list { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
    .opsi {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 11px 14px; border: 1px solid #e2e8f0;
        border-radius: 8px; cursor: pointer;
        transition: border-color 0.15s, background 0.15s; background: #fff;
    }
    .opsi:hover { border-color: #94a3b8; background: #f8fafc; }
    .opsi.checked { border-color: var(--pmb-primary); background: #f0fdf4; }
    .opsi input[type=radio] { display: none; }
    .opsi-circle {
        width: 26px; height: 26px; border-radius: 6px; flex-shrink: 0;
        border: 1.5px solid #d1d5db; background: #f8fafc;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; color: #94a3b8;
        transition: all 0.15s;
    }
    .opsi.checked .opsi-circle { background: var(--pmb-primary); border-color: var(--pmb-primary); color: #fff; }
    .opsi-text { font-size: 13.5px; color: var(--pmb-text); line-height: 1.6; padding-top: 3px; }

    /* ── Navigation ── */
    .soal-nav {
        display: flex; justify-content: space-between; align-items: center;
        padding-top: 14px; border-top: 1px solid var(--pmb-border); gap: 10px;
    }
    .btn-soal-prev, .btn-soal-next {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 8px 20px; border-radius: 7px;
        font-size: 13px; font-weight: 500; border: none; cursor: pointer;
        transition: all 0.15s;
    }
    .btn-soal-prev { background: #f1f5f9; color: var(--pmb-text-2); border: 1px solid #e2e8f0; }
    .btn-soal-prev:hover:not(:disabled) { background: #e2e8f0; }
    .btn-soal-prev:disabled { opacity: 0.35; cursor: default; }
    .btn-soal-next { background: var(--pmb-primary); color: #fff; }
    .btn-soal-next:hover { background: var(--pmb-primary-dark); }
    .soal-counter { font-size: 13px; color: var(--pmb-text-3); }

    /* ── Sidebar ── */
    .tpa-sidebar { position: sticky; top: 72px; align-self: start; }
    .sidebar-card {
        background: #fff; border: 1px solid var(--pmb-border);
        border-radius: 10px; overflow: hidden; margin-bottom: 12px;
    }
    .sidebar-card-head {
        padding: 11px 14px; border-bottom: 1px solid var(--pmb-border);
        background: #f8fafc;
        display: flex; align-items: center; justify-content: space-between;
    }
    .sidebar-card-head h6 { margin: 0; font-size: 12.5px; font-weight: 600; color: var(--pmb-text-2); }
    .sidebar-card-body { padding: 14px; }

    .answered-stat { display: flex; align-items: baseline; gap: 4px; margin-bottom: 8px; }
    .answered-stat .num { font-size: 24px; font-weight: 800; color: var(--pmb-text); }
    .answered-stat .den { font-size: 13px; color: var(--pmb-text-3); }
    .answered-progress { height: 4px; background: #f1f5f9; border-radius: 4px; overflow: hidden; margin-bottom: 12px; }
    .answered-fill { height: 100%; background: var(--pmb-primary); border-radius: 4px; transition: width 0.4s; }

    .num-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 4px; }
    .num-btn {
        aspect-ratio: 1; border: 1px solid #e2e8f0; background: #fff;
        color: var(--pmb-text-3); border-radius: 6px; cursor: pointer;
        font-size: 11.5px; font-weight: 600; transition: all 0.12s;
        display: flex; align-items: center; justify-content: center;
    }
    .num-btn:hover { border-color: #94a3b8; color: var(--pmb-text); }
    .num-btn.answered { background: #f0fdf4; color: var(--pmb-primary); border-color: #bbf7d0; }
    .num-btn.current  { border-color: var(--pmb-primary) !important; background: var(--pmb-primary); color: #fff; }

    .legend { display: flex; gap: 12px; margin-top: 10px; }
    .legend-item { display: flex; align-items: center; gap: 5px; font-size: 11px; color: var(--pmb-text-3); }
    .legend-dot { width: 10px; height: 10px; border-radius: 3px; }

    .btn-finish {
        width: 100%; padding: 10px; border-radius: 8px;
        background: var(--pmb-primary); color: #fff; border: none; cursor: pointer;
        font-size: 13.5px; font-weight: 600; transition: all 0.15s;
        display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-finish:hover { background: var(--pmb-primary-dark); }
</style>
@endpush

@section('content')

    {{-- Timer Bar --}}
    <div class="tpa-timer" id="timer-bar">
        <div class="tpa-timer-left">
            <h6><i class="dw dw-edit" style="margin-right:6px;"></i>Tes TPA Sedang Berjalan</h6>
            <p>Jangan tutup atau muat ulang halaman tanpa keperluan</p>
        </div>
        <div class="tpa-clock" id="clock">--:--</div>
    </div>

    <div class="tpa-test-wrap">

        {{-- ── Soal Area ── --}}
        <div class="soal-area">
            @foreach ($soalList as $i => $soal)
                @php
                    $idx  = $i + 1;
                    $opts = ['A', 'B', 'C', 'D', 'E'];
                @endphp
                <div class="soal-card {{ $i === 0 ? 'active' : '' }}"
                     id="soal-{{ $soal->id }}"
                     data-num="{{ $idx }}"
                     data-soal-id="{{ $soal->id }}">

                    {{-- Badge + progress --}}
                    <div class="d-flex align-items-center justify-content-between mb-10">
                        <span class="soal-badge">Soal {{ $idx }} dari {{ $soalList->count() }}</span>
                    </div>
                    <div class="soal-progress-bar">
                        <div class="soal-progress-fill" style="width: {{ round(($idx / $soalList->count()) * 100) }}%"></div>
                    </div>

                    {{-- Teks soal --}}
                    <div class="soal-text">{!! $soal->soal !!}</div>

                    {{-- Opsi --}}
                    <div class="opsi-list">
                        @foreach ($opts as $j)
                            @php $opsiHtml = $soal->{'opsi_'.strtolower($j)}; @endphp
                            @if ($opsiHtml)
                                <label class="opsi {{ ($jawaban[(string) $soal->id] ?? null) === $j ? 'checked' : '' }}"
                                       data-soal="{{ $soal->id }}" data-val="{{ $j }}">
                                    <input type="radio" name="soal_{{ $soal->id }}" value="{{ $j }}"
                                        {{ ($jawaban[(string) $soal->id] ?? null) === $j ? 'checked' : '' }}>
                                    <div class="opsi-circle">{{ $j }}</div>
                                    <div class="opsi-text">{!! $opsiHtml !!}</div>
                                </label>
                            @endif
                        @endforeach
                    </div>

                    {{-- Prev / Next --}}
                    <div class="soal-nav">
                        <button type="button" class="btn-soal-prev" {{ $i === 0 ? 'disabled' : '' }}>
                            <i class="dw dw-left-arrow1" style="font-size:11px;"></i> Sebelumnya
                        </button>
                        <span class="soal-counter" id="counter-{{ $soal->id }}"></span>
                        @if ($i < $soalList->count() - 1)
                            <button type="button" class="btn-soal-next">
                                Berikutnya <i class="dw dw-right-arrow1" style="font-size:11px;"></i>
                            </button>
                        @else
                            <button type="button" class="btn-soal-next" id="btn-submit-inline">
                                <i class="dw dw-checked"></i> Selesaikan
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ── Sidebar ── --}}
        <aside class="tpa-sidebar">
            <div class="sidebar-card">
                <div class="sidebar-card-head">
                    <h6>Progres Jawaban</h6>
                </div>
                <div class="sidebar-card-body">
                    <div class="answered-stat">
                        <span class="num" id="answered-count">0</span>
                        <span class="den">/ {{ $soalList->count() }} terjawab</span>
                    </div>
                    <div class="answered-progress">
                        <div class="answered-fill" id="answered-fill" style="width:0%"></div>
                    </div>
                    <div class="num-grid" id="num-grid">
                        @foreach ($soalList as $i => $soal)
                            <button type="button" class="num-btn {{ $i === 0 ? 'current' : '' }}"
                                    data-soal="{{ $soal->id }}" data-num="{{ $i + 1 }}">
                                {{ $i + 1 }}
                            </button>
                        @endforeach
                    </div>
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#fff; border:1px solid #e2e8f0;"></div>
                            Belum
                        </div>
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#f0fdf4; border:1px solid #bbf7d0;"></div>
                            Sudah
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="btn-finish" id="btn-submit">
                <i class="dw dw-checked"></i> Selesaikan Tes
            </button>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    let sisaDetik  = {{ $sisaDetik }};
    const jawaban  = @json($jawaban);
    const totalSoal = {{ $soalList->count() }};
    const urlJawab  = '{{ route('camaba.tpa.jawab') }}';
    const urlSubmit = '{{ route('camaba.tpa.submit') }}';
    let saveTimer   = null;
    let submitting  = false;
    let currentIdx  = 0;   // 0-based index of visible soal card

    const cards = Array.from(document.querySelectorAll('.soal-card'));
    const numBtns = Array.from(document.querySelectorAll('.num-btn'));

    /* ── Timer ── */
    function fmt(s) {
        if (s < 0) s = 0;
        const h = Math.floor(s / 3600);
        const m = Math.floor((s % 3600) / 60);
        const d = s % 60;
        return (h > 0 ? String(h).padStart(2,'0') + ':' : '')
             + String(m).padStart(2,'0') + ':' + String(d).padStart(2,'0');
    }
    function tick() {
        sisaDetik--;
        document.getElementById('clock').textContent = fmt(sisaDetik);
        const bar = document.getElementById('timer-bar');
        bar.classList.toggle('warn',   sisaDetik <= 300 && sisaDetik > 60);
        bar.classList.toggle('danger', sisaDetik <= 60);
        if (sisaDetik <= 0) doSubmit(true);
    }
    document.getElementById('clock').textContent = fmt(sisaDetik);
    setInterval(tick, 1000);

    /* ── Navigate to question index ── */
    function goTo(idx) {
        if (idx < 0 || idx >= cards.length) return;
        cards[currentIdx].classList.remove('active');
        numBtns[currentIdx].classList.remove('current');
        currentIdx = idx;
        cards[currentIdx].classList.add('active');
        numBtns[currentIdx].classList.add('current');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    /* ── Prev / Next buttons inside each card ── */
    document.querySelectorAll('.btn-soal-prev').forEach((btn, i) => {
        btn.addEventListener('click', () => goTo(currentIdx - 1));
    });
    document.querySelectorAll('.btn-soal-next:not(#btn-submit-inline)').forEach(btn => {
        btn.addEventListener('click', () => goTo(currentIdx + 1));
    });

    /* ── Number grid ── */
    numBtns.forEach((btn, i) => {
        btn.addEventListener('click', () => goTo(i));
    });

    /* ── Refresh answered state ── */
    function refreshAnswered() {
        let count = 0;
        numBtns.forEach(btn => {
            const soalId = btn.dataset.soal;
            const ans = jawaban[soalId];
            btn.classList.toggle('answered', !!ans);
            if (ans) count++;
        });
        document.getElementById('answered-count').textContent = count;
        document.getElementById('answered-fill').style.width = Math.round((count / totalSoal) * 100) + '%';
        cards.forEach(c => {
            const id = c.dataset.soalId;
            c.classList.toggle('answered', !!jawaban[id]);
        });
    }

    /* ── Answer selection ── */
    document.querySelectorAll('.opsi').forEach(opsi => {
        opsi.addEventListener('click', () => {
            const soalId = opsi.dataset.soal;
            const val    = opsi.dataset.val;
            jawaban[soalId] = val;
            // Visual
            opsi.closest('.opsi-list').querySelectorAll('.opsi').forEach(o => {
                o.classList.toggle('checked', o.dataset.val === val);
            });
            refreshAnswered();
            scheduleSave();
        });
    });

    /* ── Auto-save ── */
    function scheduleSave() {
        clearTimeout(saveTimer);
        saveTimer = setTimeout(saveJawaban, 800);
    }
    function saveJawaban() {
        $.ajax({
            url: urlJawab, method: 'POST',
            data: { jawaban: jawaban },
            success: r => { if (typeof r.sisa_detik === 'number') sisaDetik = r.sisa_detik; },
        });
    }

    /* ── Submit ── */
    function doSubmit(auto) {
        if (submitting) return;
        submitting = true;
        $.ajax({
            url: urlSubmit, method: 'POST',
            data: { jawaban: jawaban },
            success: r => {
                swalToast(auto ? 'warning' : 'success', auto ? 'Waktu habis. Mengirim jawaban...' : r.message);
                setTimeout(() => window.location = r.redirect, 800);
            },
            error: xhr => { submitting = false; handleAjaxError(xhr); },
        });
    }

    function confirmSubmit() {
        const answered = Object.values(jawaban).filter(v => v).length;
        const unanswered = totalSoal - answered;
        Swal.fire({
            title: 'Selesaikan Tes?',
            html: '<p style="margin:0; font-size:14px; color:#475569;">'
                + 'Terjawab: <strong style="color:#0d7c3f">' + answered + '</strong> soal'
                + (unanswered > 0 ? '<br><span style="color:#dc2626;">' + unanswered + ' soal belum dijawab</span>' : '')
                + '<br><br>Jawaban tidak bisa diubah setelah diselesaikan.</p>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Selesaikan',
            cancelButtonText: 'Lanjut kerjakan',
            confirmButtonColor: '#0d7c3f',
        }).then(r => { if (r.isConfirmed) doSubmit(false); });
    }

    document.getElementById('btn-submit').addEventListener('click', confirmSubmit);
    const inlineSubmit = document.getElementById('btn-submit-inline');
    if (inlineSubmit) inlineSubmit.addEventListener('click', confirmSubmit);

    /* ── Prevent accidental close ── */
    window.addEventListener('beforeunload', e => {
        if (submitting) return;
        e.preventDefault(); e.returnValue = '';
    });

    /* ── Initial sync ── */
    document.querySelectorAll('.opsi.checked').forEach(o => {
        const rb = o.querySelector('input[type=radio]');
        if (rb) rb.checked = true;
    });
    refreshAnswered();
})();
</script>
@endpush
