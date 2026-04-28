<div class="modal fade" id="modal-menu" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="form-menu">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="modal-menu-title">Tambah Menu</h5>
                        <p class="modal-subtitle mb-0">Konfigurasi item navigasi menu sidebar</p>
                    </div>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">

                    <div class="modal-section">
                        <div class="modal-section-title">Penempatan</div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Grup <span class="text-danger">*</span></label>
                                <select name="group_id" class="form-control" required>
                                    @foreach ($groups as $g)
                                        <option value="{{ $g->id }}">{{ $g->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Parent</label>
                                <select name="parent_id" class="form-control">
                                    <option value="">— Root —</option>
                                    @foreach ($menusFlat as $m)
                                        <option value="{{ $m->id }}">{{ $m->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-section">
                        <div class="modal-section-title">Tampilan</div>
                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label>Judul <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Icon (class)</label>
                                <input type="text" name="icon" class="form-control" placeholder="micon dw dw-house-1">
                                <small class="field-hint">Contoh: micon dw dw-house-1</small>
                            </div>
                        </div>
                    </div>

                    <div class="modal-section">
                        <div class="modal-section-title">Navigasi</div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Route Name</label>
                                <input type="text" name="route_name" class="form-control" placeholder="admin.mahasiswa.index">
                                <small class="field-hint">Contoh: admin.mahasiswa.index</small>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>URL Manual</label>
                                <input type="text" name="url" class="form-control" placeholder="/admin/custom">
                                <small class="field-hint">Diisi jika tidak pakai route name</small>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Permission</label>
                                <select name="permission_name" class="form-control">
                                    <option value="">— Tidak ada (selalu tampil) —</option>
                                    @foreach ($permissions as $p)
                                        <option value="{{ $p }}">{{ $p }}</option>
                                    @endforeach
                                </select>
                                <small class="field-hint">Biarkan kosong agar selalu tampil</small>
                            </div>
                        </div>
                    </div>

                    <div class="modal-section">
                        <div class="modal-section-title">Pengaturan</div>
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label>Posisi</label>
                                <input type="number" name="position" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Target</label>
                                <select name="target" class="form-control">
                                    <option value="_self">Same window</option>
                                    <option value="_blank">New window</option>
                                </select>
                            </div>
                            <div class="col-12 form-group">
                                <div class="modal-toggle-row">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" id="menu-active" name="active" value="1" class="custom-control-input">
                                        <label class="custom-control-label" for="menu-active">
                                            <span class="toggle-label">Tampilkan Menu</span>
                                        </label>
                                    </div>
                                    <small class="toggle-sub">Menu akan terlihat di sidebar navigasi</small>
                                </div>
                            </div>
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
