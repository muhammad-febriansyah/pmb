@extends('layouts.admin')

@section('title', 'Pengumuman')

@push('styles')
<link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
<style>
    #content-pengumuman { background: #fff; }
    #content-pengumuman .ql-editor { min-height: 280px; font-size: 14px; }
</style>
@endpush

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Pengumuman</h2>
        @can('pengumuman.create')
            <button type="button" class="btn btn-primary" id="btn-add-pengumuman">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-pengumuman">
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

    @include('admin._content.form-modal', ['type' => 'pengumuman', 'title' => 'Pengumuman'])
@endsection

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
$(function () {
    let quill = null;

    function getQuill () {
        if (!quill) {
            quill = new Quill('#content-pengumuman', {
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

    makeDataTable('#dt-pengumuman', {
        ajax: '{{ route('admin.pengumuman.datatable') }}',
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

    const $modal = $('#modal-pengumuman');
    const $form  = $('#form-pengumuman');

    $('#btn-add-pengumuman').on('click', function () {
        $form[0].reset(); $form.removeAttr('data-id');
        $form.find('[name="aktif"]').prop('checked', true);
        $('#modal-pengumuman-title').text('Tambah Pengumuman');
        $modal.modal('show');
        setTimeout(() => { getQuill().root.innerHTML = ''; }, 150);
    });

    $(document).on('click', '.btn-edit-pengumuman', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/pengumuman') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="judul"]').val(d.judul);
            $form.find('[name="slug"]').val(d.slug);
            $form.find('[name="publish_date"]').val(d.publish_date ? d.publish_date.replace(' ', 'T').slice(0, 16) : '');
            $form.find('[name="aktif"]').prop('checked', !!d.aktif);
            $('#modal-pengumuman-title').text('Edit Pengumuman');
            $modal.modal('show');
            setTimeout(() => { getQuill().root.innerHTML = d.content || ''; }, 150);
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-pengumuman', function () {
        const id = $(this).data('id'); const name = $(this).data('name');
        swalConfirm({ text: 'Hapus pengumuman "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/pengumuman') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-pengumuman'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        $('#content-hidden-pengumuman').val(getQuill().root.innerHTML);
        const id  = $form.attr('data-id');
        const url = id ? '{{ url('admin/pengumuman') }}/' + id : '{{ route('admin.pengumuman.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-pengumuman'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
