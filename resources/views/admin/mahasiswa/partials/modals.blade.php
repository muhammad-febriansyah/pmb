{{-- Detail modal --}}
<div class="modal fade" id="modal-mahasiswa-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Mahasiswa</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body" id="mhs-detail-body">
                <div class="text-center text-muted">Memuat...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Seleksi modal --}}
<div class="modal fade" id="modal-seleksi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="form-seleksi">
                <div class="modal-header">
                    <h5 class="modal-title">Input Hasil Seleksi</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Status Seleksi <span class="text-danger">*</span></label>
                        <select name="status_seleksi" class="form-control" required>
                            <option value="">— Pilih —</option>
                            <option value="LULUS">LULUS</option>
                            <option value="CADANGAN">CADANGAN</option>
                            <option value="TIDAK">TIDAK LULUS</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Prodi Lulus</label>
                        <select name="prodi_lulus_id" class="form-control">
                            <option value="">— Tidak Ada —</option>
                            @isset($prodiList)
                                @foreach ($prodiList as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                            @endisset
                        </select>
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
