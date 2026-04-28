{{--
    Reusable modal form untuk Pengumuman/Informasi.
    @param string $type            'pengumuman' | 'informasi'
    @param string $title           'Pengumuman' | 'Informasi'
--}}
<div class="modal fade" id="modal-{{ $type }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="form-{{ $type }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-{{ $type }}-title">Tambah {{ $title }}</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>Judul <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Tanggal Publish</label>
                            <input type="datetime-local" name="publish_date" class="form-control">
                        </div>
                        <div class="col-md-8 form-group">
                            <label>Slug <small class="text-muted">(otomatis dari judul kalau kosong)</small></label>
                            <input type="text" name="slug" class="form-control">
                        </div>
                        <div class="col-md-4 form-group d-flex align-items-end">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" id="{{ $type }}-aktif" name="aktif" value="1" class="custom-control-input">
                                <label class="custom-control-label" for="{{ $type }}-aktif">Aktif</label>
                            </div>
                        </div>
                        <div class="col-12 form-group">
                            <label>Konten</label>
                            <textarea name="content" id="content-{{ $type }}" class="form-control" rows="10"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
