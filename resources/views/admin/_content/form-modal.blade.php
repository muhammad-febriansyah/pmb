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
                    <div>
                        <h5 class="modal-title" id="modal-{{ $type }}-title">Tambah {{ $title }}</h5>
                        <div class="modal-subtitle">Tulis dan publikasikan {{ $title }} untuk calon mahasiswa</div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">

                    {{-- Informasi Dasar --}}
                    <div class="modal-section">
                        <div class="modal-section-title">Informasi Dasar</div>
                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label>Judul <span class="text-danger">*</span></label>
                                <input type="text" name="judul" class="form-control" required>
                                <div class="field-hint">Judul yang akan ditampilkan kepada pengunjung</div>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Tanggal Publish</label>
                                <input type="datetime-local" name="publish_date" class="form-control">
                                <div class="field-hint">Kosongkan untuk langsung tampil</div>
                            </div>
                        </div>
                    </div>

                    {{-- URL & Status --}}
                    <div class="modal-section">
                        <div class="modal-section-title">URL &amp; Status</div>
                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label>Slug</label>
                                <input type="text" name="slug" class="form-control">
                                <div class="field-hint">Otomatis diisi dari judul jika dikosongkan</div>
                            </div>
                            <div class="col-md-4 form-group d-flex align-items-end">
                                <div class="modal-toggle-row w-100">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" id="{{ $type }}-aktif" name="aktif" value="1" class="custom-control-input">
                                        <label class="custom-control-label" for="{{ $type }}-aktif">
                                            <span class="toggle-label">Aktif</span>
                                            <span class="toggle-sub">Konten akan tampil di website</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Konten --}}
                    <div class="modal-section">
                        <div class="modal-section-title">Konten</div>
                        <input type="hidden" name="content" id="content-hidden-{{ $type }}">
                        <div id="content-{{ $type }}" style="height:340px; font-size:14px;"></div>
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
