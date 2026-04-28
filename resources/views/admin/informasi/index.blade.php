@extends('layouts.admin')

@section('title', 'Informasi')

@push('styles')
<link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
<style>
    #content-informasi { background: #fff; }
    #content-informasi .ql-editor { min-height: 280px; font-size: 14px; }
</style>
@endpush

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Informasi</h2>
        @can('informasi.create')
            <button type="button" class="btn btn-primary" id="btn-add-informasi">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-informasi">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Slug</th>
                    <th>Publish</th>
                    <th>Hits</th>
                    <th>Editor</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    @include('admin._content.form-modal', ['type' => 'informasi', 'title' => 'Informasi'])
@endsection

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
$(function () {
    let quill = null;

    function getQuill () {
        if (!quill) {
            quill = new Quill('#content-informasi', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['link', 'image'],
                        ['clean'],
                    ],
                },
            });
        }
        return quill;
    }

    makeDataTable('#dt-informasi', {
        ajax: '{{ route('admin.informasi.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'judul', name: 'judul' },
            { data: 'slug', name: 'slug' },
            { data: 'publish_date', name: 'publish_date', width: '140px' },
            { data: 'hits', name: 'hits', width: '70px' },
            { data: 'editor_name', name: 'editor.name' },
            { data: 'aktif_label', name: 'aktif', orderable: false, width: '90px' },
            { data: 'created_at', name: 'created_at', width: '110px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[0, 'desc']],
    });

    const $modal = $('#modal-informasi');
    const $form  = $('#form-informasi');

    $('#btn-add-informasi').on('click', function () {
        $form[0].reset(); $form.removeAttr('data-id');
        $form.find('[name="aktif"]').prop('checked', true);
        $('#modal-informasi-title').text('Tambah Informasi');
        $modal.modal('show');
        setTimeout(() => { getQuill().root.innerHTML = ''; }, 150);
    });

    $(document).on('click', '.btn-edit-informasi', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/informasi') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="judul"]').val(d.judul);
            $form.find('[name="slug"]').val(d.slug);
            $form.find('[name="publish_date"]').val(d.publish_date ? d.publish_date.replace(' ', 'T').slice(0, 16) : '');
            $form.find('[name="aktif"]').prop('checked', !!d.aktif);
            $('#modal-informasi-title').text('Edit Informasi');
            $modal.modal('show');
            setTimeout(() => { getQuill().root.innerHTML = d.content || ''; }, 150);
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-informasi', function () {
        const id = $(this).data('id'); const name = $(this).data('name');
        swalConfirm({ text: 'Hapus informasi "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/informasi') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-informasi'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        $('#content-hidden-informasi').val(getQuill().root.innerHTML);
        const id  = $form.attr('data-id');
        const url = id ? '{{ url('admin/informasi') }}/' + id : '{{ route('admin.informasi.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-informasi'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
