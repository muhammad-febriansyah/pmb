@extends('layouts.admin')

@section('title', 'Bank Soal TPA')

@push('styles')
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
    <style>
        /* ── Modal scroll fix ── */
        #modal-soal .modal-dialog {
            max-height: calc(100vh - 40px);
            margin: 20px auto;
            display: flex;
            flex-direction: column;
        }
        #modal-soal .modal-content {
            max-height: calc(100vh - 40px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        #modal-soal .modal-body {
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
        }
        #modal-soal .modal-header,
        #modal-soal .modal-footer { flex-shrink: 0; }

        /* ── Quill base ── */
        .ql-toolbar.ql-snow {
            border-radius: 0;
            background: #f8f9fa;
            border-color: transparent;
            border-bottom: 1px solid #e9ecef;
            padding: 6px 10px;
        }
        .ql-container.ql-snow {
            border: none;
            font-family: inherit;
            font-size: 14px;
        }
        .ql-editor {
            min-height: 90px;
            line-height: 1.6;
            overscroll-behavior: contain;
        }
        .ql-sm .ql-editor { min-height: 60px; }
        .ql-editor.ql-blank::before { color: #adb5bd; font-style: normal; }

        /* ── Section headers ── */
        .form-section-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: #6c757d;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9ecef;
        }

        /* ── Question editor card ── */
        .editor-card {
            border: 1.5px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            transition: border-color .2s, box-shadow .2s;
        }
        .editor-card:focus-within {
            border-color: #86efac;
            box-shadow: 0 0 0 3px rgba(13,124,63,.08);
        }

        /* ── Option cards ── */
        .opsi-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .opsi-grid .opsi-e { grid-column: 1 / -1; }

        .opsi-card {
            border: 1.5px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            transition: border-color .2s, box-shadow .2s;
        }
        .opsi-card.is-correct {
            border-color: #28a745;
            box-shadow: 0 0 0 3px rgba(40,167,69,.1);
        }
        .opsi-card-header {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
        .opsi-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #6c757d;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
            transition: background .2s;
        }
        .opsi-card.is-correct .opsi-badge { background: #28a745; }
        .opsi-correct-label {
            font-size: 11.5px;
            font-weight: 600;
            color: #28a745;
            display: none;
        }
        .opsi-card.is-correct .opsi-correct-label { display: inline; }

        /* ── Metadata row ── */
        .meta-row {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
        }
        .meta-row .row { margin: 0 -8px; }
        .meta-row .col-md-3,
        .meta-row .col-md-6 { padding: 0 8px; }

        /* Preview */
        .preview-html img { max-width: 100%; }
    </style>
@endpush

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Bank Soal TPA</h2>
        @can('tpa.create')
            <button type="button" class="btn btn-primary" id="btn-add-soal">
                <i class="dw dw-add"></i> Tambah Soal
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-soal">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Bobot</th>
                    <th>Pertanyaan</th>
                    <th>Jawaban</th>
                    <th>Benar</th>
                    <th>Salah</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    {{-- Form modal --}}
    <div class="modal fade" id="modal-soal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <form id="form-soal">
                    <div class="modal-header border-bottom">
                        <div>
                            <h5 class="modal-title mb-0" id="modal-soal-title">Tambah Soal</h5>
                            <small class="text-muted">Isi pertanyaan dan 5 pilihan jawaban, lalu tentukan jawaban benar.</small>
                        </div>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body">

                        {{-- ── Metadata ── --}}
                        <div class="meta-row">
                            <div class="row align-items-end">
                                <div class="col-md-3 form-group mb-0">
                                    <label class="font-weight-600 mb-1" style="font-size:13px">
                                        Bobot Soal <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="bobot" class="form-control form-control-sm"
                                           min="1" max="10" value="1" required>
                                    <small class="text-muted">Nilai 1–10</small>
                                </div>
                                <div class="col-md-3 form-group mb-0">
                                    <label class="font-weight-600 mb-1" style="font-size:13px">
                                        Jawaban Benar <span class="text-danger">*</span>
                                    </label>
                                    <select name="jawaban" id="sel-jawaban" class="form-control form-control-sm" required>
                                        @foreach (['A', 'B', 'C', 'D', 'E'] as $j)
                                            <option value="{{ $j }}">Opsi {{ $j }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Pilih opsi yang benar</small>
                                </div>
                                <div class="col-md-6 form-group mb-0">
                                    <label class="font-weight-600 mb-1" style="font-size:13px">Status Soal</label>
                                    <div class="d-flex align-items-center" style="gap:10px; min-height:31px">
                                        <input type="hidden" name="aktif" value="0">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" id="soal-aktif" name="aktif" value="1"
                                                   class="custom-control-input" checked>
                                            <label class="custom-control-label" for="soal-aktif">
                                                Aktif
                                            </label>
                                        </div>
                                        <small class="text-muted">Soal aktif akan ikut dirandom saat tes berlangsung</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ── Pertanyaan ── --}}
                        <div class="form-group mb-4">
                            <div class="form-section-label">Soal / Pertanyaan</div>
                            <div class="editor-card">
                                <div id="ed-soal"></div>
                            </div>
                            <input type="hidden" name="soal" id="hd-soal">
                        </div>

                        {{-- ── Pilihan Jawaban ── --}}
                        <div class="form-section-label">Pilihan Jawaban</div>
                        <div class="opsi-grid">
                            @foreach (['A','B','C','D','E'] as $j)
                                <div class="opsi-card {{ $j === 'E' ? 'opsi-e' : '' }}" data-opsi="{{ $j }}">
                                    <div class="opsi-card-header">
                                        <span class="opsi-badge">{{ $j }}</span>
                                        <span class="opsi-correct-label"><i class="dw dw-check"></i> Jawaban Benar</span>
                                    </div>
                                    <div id="ed-opsi-{{ strtolower($j) }}" class="ql-sm"></div>
                                    <input type="hidden" name="opsi_{{ strtolower($j) }}" id="hd-opsi-{{ strtolower($j) }}">
                                </div>
                            @endforeach
                        </div>

                    </div>

                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="dw dw-check-1 mr-1"></i> Simpan Soal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Detail modal --}}
    <div class="modal fade" id="modal-soal-detail" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Soal</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body" id="soal-detail-body">
                    <div class="text-center text-muted">Memuat...</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
$(function () {
    const editorIds  = ['ed-soal', 'ed-opsi-a', 'ed-opsi-b', 'ed-opsi-c', 'ed-opsi-d', 'ed-opsi-e'];
    const quills     = {};
    let editorsReady = false;

    const toolbarFull = [
        ['bold', 'italic', 'underline', 'strike'],
        [{ list: 'ordered' }, { list: 'bullet' }],
        ['image', 'clean'],
    ];
    const toolbarCompact = [
        ['bold', 'italic', 'underline'],
        [{ list: 'ordered' }, { list: 'bullet' }],
        ['image', 'clean'],
    ];

    function initEditors() {
        if (editorsReady) return;
        quills['ed-soal'] = new Quill('#ed-soal', {
            theme: 'snow',
            placeholder: 'Tulis pertanyaan di sini…',
            modules: { toolbar: toolbarFull },
        });
        ['a', 'b', 'c', 'd', 'e'].forEach(c => {
            quills['ed-opsi-' + c] = new Quill('#ed-opsi-' + c, {
                theme: 'snow',
                placeholder: 'Tulis pilihan ' + c.toUpperCase() + '…',
                modules: { toolbar: toolbarCompact },
            });
        });
        editorsReady = true;
    }

    function syncEditors() {
        editorIds.forEach(id => {
            const q = quills[id];
            if (!q) return;
            const html = q.root.innerHTML === '<p><br></p>' ? '' : q.root.innerHTML;
            $('#' + id.replace('ed-', 'hd-')).val(html);
        });
    }

    function setEditorValue(id, html) {
        const q = quills[id];
        if (q) q.root.innerHTML = html || '';
    }

    function clearEditors() {
        editorIds.forEach(id => {
            const q = quills[id];
            if (q) { q.root.innerHTML = ''; q.history.clear(); }
        });
    }

    function highlightCorrect() {
        const val = $('#sel-jawaban').val();
        $('.opsi-card').removeClass('is-correct');
        $('.opsi-card[data-opsi="' + val + '"]').addClass('is-correct');
    }

    $('#sel-jawaban').on('change', highlightCorrect);

    makeDataTable('#dt-soal', {
        ajax: '{{ route('admin.tpa-soal.datatable') }}',
        columns: [
            { data: 'id',           name: 'id',          width: '60px' },
            { data: 'bobot',        name: 'bobot',        width: '70px' },
            { data: 'soal_preview', name: 'soal' },
            { data: 'jawaban',      name: 'jawaban',      width: '90px', className: 'text-center' },
            { data: 'jml_benar',    name: 'jml_benar',    width: '70px' },
            { data: 'jml_salah',    name: 'jml_salah',    width: '70px' },
            { data: 'aktif_label',  name: 'aktif',        orderable: false, width: '90px' },
            { data: 'created_at',   name: 'created_at',   width: '110px' },
            { data: 'action',       name: 'action',       orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[0, 'desc']],
    });

    const $modal  = $('#modal-soal');
    const $form   = $('#form-soal');
    const $detail = $('#modal-soal-detail');

    $('#btn-add-soal').on('click', function () {
        initEditors();
        $form[0].reset();
        $form.removeAttr('data-id');
        $form.find('[name="aktif"]').prop('checked', true);
        clearEditors();
        $('#sel-jawaban').val('A');
        highlightCorrect();
        $('#modal-soal-title').text('Tambah Soal');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-soal', function () {
        const id = $(this).data('id');
        initEditors();
        $.get('{{ url('admin/tpa-soal') }}/' + id, function (res) {
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="bobot"]').val(d.bobot);
            $('#sel-jawaban').val(d.jawaban);
            $form.find('[name="aktif"]').prop('checked', !!d.aktif);
            setEditorValue('ed-soal', d.soal);
            ['a', 'b', 'c', 'd', 'e'].forEach(c => setEditorValue('ed-opsi-' + c, d['opsi_' + c]));
            highlightCorrect();
            $('#modal-soal-title').text('Edit Soal #' + d.id);
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-detail-soal', function () {
        const id = $(this).data('id');
        $('#soal-detail-body').html('<div class="text-center text-muted py-4">Memuat...</div>');
        $detail.modal('show');
        $.get('{{ url('admin/tpa-soal') }}/' + id, function (res) {
            const d = res.data;
            const opsi = ['A', 'B', 'C', 'D', 'E'].map(j => {
                const html  = d['opsi_' + j.toLowerCase()] || '-';
                const isAns = d.jawaban === j;
                return `<div class="mb-2 p-2 border rounded ${isAns ? 'border-success bg-light' : ''}">
                    <strong>${j}.</strong> <span class="preview-html">${html}</span>
                    ${isAns ? '<span class="badge badge-success ml-2">Jawaban Benar</span>' : ''}
                </div>`;
            }).join('');
            $('#soal-detail-body').html(`
                <div class="mb-3">
                    <small class="text-muted">Bobot ${d.bobot} · Status ${d.aktif ? 'Aktif' : 'Nonaktif'}</small>
                    <div class="preview-html mt-2">${d.soal}</div>
                </div>
                ${opsi}
                <div class="mt-3 small text-muted">
                    Statistik: Benar ${d.jml_benar} · Salah ${d.jml_salah}
                </div>
            `);
        }).fail(xhr => { $detail.modal('hide'); handleAjaxError(xhr); });
    });

    $(document).on('click', '.btn-toggle-soal', function () {
        const id = $(this).data('id');
        $.ajax({
            url: '{{ url('admin/tpa-soal') }}/' + id + '/toggle-aktif',
            method: 'POST',
            success: res => { swalToast('success', res.message); reloadDataTable('#dt-soal'); },
            error: handleAjaxError,
        });
    });

    $(document).on('click', '.btn-delete-soal', function () {
        const id   = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus ' + name + '?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                url: '{{ url('admin/tpa-soal') }}/' + id,
                method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-soal'); },
                error: handleAjaxError,
            });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        syncEditors();
        const id  = $form.attr('data-id');
        const url = id ? '{{ url('admin/tpa-soal') }}/' + id : '{{ route('admin.tpa-soal.store') }}';
        $.ajax({
            url,
            method: id ? 'PUT' : 'POST',
            data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-soal'); },
            error: handleAjaxError,
        });
    });
});
</script>
@endpush
