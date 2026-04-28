<div class="modal fade" id="modal-user" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="form-user">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="modal-user-title">Tambah User</h5>
                        <div class="modal-subtitle">Kelola akun administrator dan hak aksesnya</div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">

                    {{-- Identitas --}}
                    <div class="modal-section">
                        <div class="modal-section-title">Identitas</div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" required>
                                <div class="field-hint">Gunakan huruf kecil, angka, atau titik</div>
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
                                <div class="field-hint">Format: 08xxxxxxxx</div>
                            </div>
                            <div class="col-12 form-group">
                                <label>Bio</label>
                                <textarea name="bio" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Keamanan --}}
                    <div class="modal-section">
                        <div class="modal-section-title">Keamanan</div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Password</label>
                                <div class="modal-pw-wrap">
                                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                                    <button type="button" class="modal-pw-toggle" tabindex="-1">
                                        <i class="dw dw-eye"></i>
                                    </button>
                                </div>
                                <div class="field-hint">Kosongkan jika tidak diubah</div>
                            </div>
                        </div>
                    </div>

                    {{-- Akses & Status --}}
                    <div class="modal-section">
                        <div class="modal-section-title">Akses & Status</div>
                        <div class="row">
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
                            <div class="col-12 form-group mb-0">
                                <div class="modal-toggle-row">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" id="user-block" name="block" value="1" class="custom-control-input">
                                        <label class="custom-control-label" for="user-block">
                                            <span class="toggle-label">Blokir User</span>
                                            <span class="toggle-sub">User tidak dapat login ke sistem</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.modal-pw-toggle');
            if (!btn) { return; }

            var wrap  = btn.closest('.modal-pw-wrap');
            var input = wrap ? wrap.querySelector('input') : null;
            var icon  = btn.querySelector('i');
            if (!input) { return; }

            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            if (icon) {
                icon.classList.toggle('dw-eye',  !isPassword);
                icon.classList.toggle('dw-hide',  isPassword);
            }
        });
    })();
</script>
@endpush
