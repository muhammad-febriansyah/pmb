@extends('layouts.camaba')

@section('title', 'Tes TPA Berjalan')

@push('styles')
    <style>
        .tpa-wrapper { display: grid; grid-template-columns: 1fr 280px; gap: 24px; }
        @media (max-width: 991px) { .tpa-wrapper { grid-template-columns: 1fr; } }

        .timer-bar {
            position: sticky; top: 12px; z-index: 50;
            background: #1b00ff; color: #fff;
            border-radius: 8px; padding: 10px 16px;
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 16px;
            box-shadow: 0 4px 12px rgba(27,0,255,0.25);
        }
        .timer-bar.warn { background: #fd7e14; }
        .timer-bar.danger { background: #dc3545; animation: blink 1s infinite; }
        @keyframes blink { 50% { opacity: 0.7; } }
        .timer-bar .clock { font-size: 22px; font-weight: 700; font-family: 'Courier New', monospace; }

        .soal-list .soal-card {
            background: #fff; border: 1px solid #dee2e6; border-radius: 8px;
            padding: 20px; margin-bottom: 16px;
        }
        .soal-list .soal-card.answered { border-left: 4px solid #28a745; }
        .soal-list .soal-card .num { font-weight: 700; color: #1b00ff; margin-right: 8px; }
        .soal-list .soal-text { margin-bottom: 12px; }
        .soal-list .opsi {
            display: block; padding: 10px 14px; border: 1px solid #dee2e6;
            border-radius: 6px; margin-bottom: 8px; cursor: pointer;
            transition: all 0.15s;
        }
        .soal-list .opsi:hover { background: #f8f9fa; border-color: #1b00ff; }
        .soal-list .opsi input { margin-right: 8px; }
        .soal-list .opsi.checked { background: #e7e4ff; border-color: #1b00ff; }

        .nav-panel {
            position: sticky; top: 80px; align-self: start;
            background: #fff; border: 1px solid #dee2e6; border-radius: 8px;
            padding: 16px; max-height: calc(100vh - 100px); overflow-y: auto;
        }
        .nav-panel h6 { margin: 0 0 12px; font-weight: 600; }
        .nav-panel .grid {
            display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px;
        }
        .nav-panel .num-btn {
            width: 100%; aspect-ratio: 1; padding: 0;
            border: 1px solid #ced4da; background: #fff; color: #555;
            border-radius: 4px; cursor: pointer; font-size: 13px;
        }
        .nav-panel .num-btn:hover { background: #f0eeff; }
        .nav-panel .num-btn.answered { background: #28a745; color: #fff; border-color: #28a745; }
        .nav-panel .legend { font-size: 12px; color: #6c757d; margin-top: 12px; }
        .nav-panel .legend .sw {
            display: inline-block; width: 12px; height: 12px;
            border-radius: 2px; margin-right: 4px; vertical-align: middle;
        }
        .nav-panel .progress-text { font-size: 14px; color: #555; margin-bottom: 10px; }
        .nav-panel .btn-submit { width: 100%; margin-top: 16px; }
    </style>
@endpush

@section('content')
    <div class="timer-bar" id="timer-bar">
        <div>
            <strong>Tes TPA Sedang Berjalan</strong>
            <small class="d-block opacity-75">Jangan tutup atau muat ulang halaman tanpa keperluan.</small>
        </div>
        <div class="clock" id="clock">--:--</div>
    </div>

    <div class="tpa-wrapper">
        <div class="soal-list">
            @foreach ($soalList as $i => $soal)
                @php $idx = $i + 1; @endphp
                <div class="soal-card" id="soal-{{ $soal->id }}" data-num="{{ $idx }}">
                    <div class="soal-text">
                        <span class="num">Soal #{{ $idx }}.</span>
                        {!! $soal->soal !!}
                    </div>
                    @foreach (['A', 'B', 'C', 'D', 'E'] as $j)
                        @php $opsiHtml = $soal->{'opsi_'.strtolower($j)}; @endphp
                        <label class="opsi" data-soal="{{ $soal->id }}" data-val="{{ $j }}">
                            <input type="radio" name="soal_{{ $soal->id }}" value="{{ $j }}"
                                {{ ($jawaban[(string) $soal->id] ?? null) === $j ? 'checked' : '' }}>
                            <strong>{{ $j }}.</strong> {!! $opsiHtml !!}
                        </label>
                    @endforeach
                </div>
            @endforeach
        </div>

        <aside class="nav-panel">
            <h6>Navigasi Soal</h6>
            <div class="progress-text">
                Terjawab: <strong id="answered-count">0</strong> / {{ $soalList->count() }}
            </div>
            <div class="grid" id="num-grid">
                @foreach ($soalList as $i => $soal)
                    <button type="button" class="num-btn" data-soal="{{ $soal->id }}" data-num="{{ $i + 1 }}">{{ $i + 1 }}</button>
                @endforeach
            </div>
            <div class="legend">
                <div><span class="sw" style="background:#fff; border:1px solid #ced4da;"></span> Belum dijawab</div>
                <div><span class="sw" style="background:#28a745;"></span> Sudah dijawab</div>
            </div>
            <button type="button" class="btn btn-success btn-submit" id="btn-submit">
                <i class="dw dw-checked"></i> Selesaikan Tes
            </button>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    let sisaDetik = {{ $sisaDetik }};
    const jawaban = @json($jawaban);
    const totalSoal = {{ $soalList->count() }};
    const urlJawab = '{{ route('camaba.tpa.jawab') }}';
    const urlSubmit = '{{ route('camaba.tpa.submit') }}';
    let saveTimer = null;
    let submitting = false;

    function fmt (s) {
        if (s < 0) s = 0;
        const h = Math.floor(s / 3600);
        const m = Math.floor((s % 3600) / 60);
        const d = s % 60;
        return (h > 0 ? String(h).padStart(2, '0') + ':' : '')
            + String(m).padStart(2, '0') + ':' + String(d).padStart(2, '0');
    }

    function tick () {
        sisaDetik--;
        document.getElementById('clock').textContent = fmt(sisaDetik);
        const bar = document.getElementById('timer-bar');
        bar.classList.toggle('warn', sisaDetik <= 300 && sisaDetik > 60);
        bar.classList.toggle('danger', sisaDetik <= 60);
        if (sisaDetik <= 0) doSubmit(true);
    }

    function refreshAnswered () {
        let count = 0;
        document.querySelectorAll('.num-btn').forEach(btn => {
            const soalId = btn.dataset.soal;
            const ans = jawaban[soalId];
            btn.classList.toggle('answered', !!ans);
            if (ans) count++;
        });
        document.getElementById('answered-count').textContent = count;
        document.querySelectorAll('.soal-card').forEach(c => {
            const id = c.id.replace('soal-', '');
            c.classList.toggle('answered', !!jawaban[id]);
        });
    }

    function scheduleSave () {
        clearTimeout(saveTimer);
        saveTimer = setTimeout(saveJawaban, 800);
    }

    function saveJawaban () {
        $.ajax({
            url: urlJawab, method: 'POST',
            data: { jawaban: jawaban },
            success: r => { if (typeof r.sisa_detik === 'number') sisaDetik = r.sisa_detik; },
        });
    }

    function doSubmit (auto) {
        if (submitting) return;
        submitting = true;
        $.ajax({
            url: urlSubmit, method: 'POST',
            data: { jawaban: jawaban },
            success: r => {
                if (auto) {
                    swalToast('warning', 'Waktu habis. Mengirim jawaban...');
                } else {
                    swalToast('success', r.message);
                }
                setTimeout(() => window.location = r.redirect, 800);
            },
            error: xhr => {
                submitting = false;
                handleAjaxError(xhr);
            },
        });
    }

    // Sync radio change → jawaban map + auto save
    document.querySelectorAll('.opsi input[type=radio]').forEach(rb => {
        rb.addEventListener('change', e => {
            const soalId = e.target.name.replace('soal_', '');
            jawaban[soalId] = e.target.value;
            // Update visual state
            const card = document.getElementById('soal-' + soalId);
            card.querySelectorAll('.opsi').forEach(o => o.classList.toggle('checked', o.dataset.val === e.target.value));
            refreshAnswered();
            scheduleSave();
        });
    });

    // Initial visual sync
    document.querySelectorAll('.opsi input[type=radio]:checked').forEach(rb => {
        rb.closest('.opsi').classList.add('checked');
    });

    // Numpad navigation
    document.querySelectorAll('.num-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.getElementById('soal-' + btn.dataset.soal);
            target?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Submit button
    document.getElementById('btn-submit').addEventListener('click', () => {
        const answered = Object.keys(jawaban).filter(k => jawaban[k]).length;
        const unanswered = totalSoal - answered;
        Swal.fire({
            title: 'Selesaikan Tes?',
            html: 'Anda akan menyelesaikan tes dengan <strong>' + answered + '</strong> jawaban.'
                + (unanswered > 0 ? '<br><span class="text-danger">' + unanswered + ' soal belum dijawab.</span>' : '')
                + '<br><br>Setelah selesai, jawaban tidak bisa diubah.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, selesaikan',
            cancelButtonText: 'Lanjutkan',
        }).then(r => { if (r.isConfirmed) doSubmit(false); });
    });

    // Warn before unload
    window.addEventListener('beforeunload', e => {
        if (submitting) return;
        e.preventDefault();
        e.returnValue = '';
    });

    document.getElementById('clock').textContent = fmt(sisaDetik);
    setInterval(tick, 1000);
    refreshAnswered();
})();
</script>
@endpush
