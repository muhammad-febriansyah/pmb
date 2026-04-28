<div class="modal fade" id="modal-role" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="form-role">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-role-title">Tambah Role</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Role</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="d-block">Permissions</label>
                        @foreach ($groupedPermissions as $resource => $perms)
                            <div class="card-box mb-2 pd-15">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="text-uppercase">{{ $resource }}</strong>
                                    <a href="javascript:;" class="font-12 toggle-resource" data-resource="{{ $resource }}">Toggle semua</a>
                                </div>
                                <div class="row">
                                    @foreach ($perms as $perm)
                                        @php($action = explode('.', $perm->name)[1] ?? $perm->name)
                                        <div class="col-md-3 col-sm-4 col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" id="perm-{{ $perm->id }}"
                                                    name="permissions[]" value="{{ $perm->id }}"
                                                    class="custom-control-input perm-{{ $resource }}">
                                                <label class="custom-control-label" for="perm-{{ $perm->id }}">{{ $action }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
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

@push('scripts')
<script>
$(document).on('click', '.toggle-resource', function () {
    const resource = $(this).data('resource');
    const $boxes = $('.perm-' + resource);
    const allChecked = $boxes.length === $boxes.filter(':checked').length;
    $boxes.prop('checked', !allChecked);
});
</script>
@endpush
