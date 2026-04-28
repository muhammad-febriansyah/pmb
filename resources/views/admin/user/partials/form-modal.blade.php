<div class="modal fade" id="modal-user" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="form-user">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-user-title">Tambah User</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>No. Telp</label>
                            <input type="text" name="no_telp" class="form-control">
                        </div>
                        <div class="col-12 form-group">
                            <label>Bio</label>
                            <textarea name="bio" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                            <input type="password" name="password" class="form-control" autocomplete="new-password">
                        </div>
                        <div class="col-md-6 form-group d-flex align-items-end">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" id="user-block" name="block" value="1" class="custom-control-input">
                                <label class="custom-control-label" for="user-block">Blokir user</label>
                            </div>
                        </div>
                        <div class="col-12 form-group">
                            <label>Role</label>
                            <div class="row">
                                @foreach ($roles as $role)
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" id="role-{{ $role->id }}" name="roles[]" value="{{ $role->name }}" class="custom-control-input">
                                            <label class="custom-control-label" for="role-{{ $role->id }}">{{ $role->name }}</label>
                                        </div>
                                    </div>
                                @endforeach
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
