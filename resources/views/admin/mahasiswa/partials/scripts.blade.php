<script>
    const $modalDetail = $('#modal-mahasiswa-detail');
    const $modalSel = $('#modal-seleksi');
    const $formSel = $('#form-seleksi');
    let activeMhsId = null;

    // Handle Detail
    $(document).on('click', '.btn-detail-mhs', function () {
        const id = $(this).data('id');
        $('#mhs-detail-body').html('<div class="text-center text-muted py-5"><div class="spinner-border text-primary" role="status"></div><br>Memuat data...</div>');
        $modalDetail.modal('show');
        $.get('{{ url('admin/mahasiswa') }}/' + id, function (res) {
            $('#mhs-detail-body').html(renderDetail(res.data));
        }).fail(handleAjaxError);
    });

    // Handle Konfirmasi Akun (aktivasi pembayaran formulir)
    $(document).on('click', '.btn-konfirmasi-akun', function () {
        const id   = $(this).data('id');
        const nama = $(this).data('nama');
        swalConfirm({ text: 'Aktifkan akun "' + nama + '"? Ini menandakan pembayaran formulir telah diterima.' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                url: '{{ url('admin/mahasiswa') }}/' + id + '/konfirmasi-akun',
                method: 'POST',
                success: res => { swalToast('success', res.message); $('.data-table').DataTable().ajax.reload(null, false); },
                error: handleAjaxError,
            });
        });
    });

    // Handle Impersonate
    $(document).on('click', '.btn-impersonate-mhs', function () {
        const id   = $(this).data('id');
        const nama = $(this).data('nama');
        swalConfirm({ text: 'Buka portal camaba sebagai "' + nama + '"?\nAnda akan masuk ke mode pratinjau dan bisa kembali kapan saja.', icon: 'info' }).then(r => {
            if (!r.isConfirmed) return;
            const form = $('<form method="POST" action="{{ url('admin/mahasiswa') }}/' + id + '/impersonate" style="display:none;"><input type="hidden" name="_token" value="{{ csrf_token() }}"></form>');
            $('body').append(form);
            form.submit();
        });
    });

    // Handle Block
    $(document).on('click', '.btn-block-mhs', function () {
        const id = $(this).data('id');
        $.ajax({
            url: '{{ url('admin/mahasiswa') }}/' + id + '/toggle-block',
            method: 'POST',
            success: res => { swalToast('success', res.message); $('.data-table').DataTable().ajax.reload(null, false); },
            error: handleAjaxError,
        });
    });

    // Handle Verifikasi
    $(document).on('click', '.btn-verifikasi-mhs', function () {
        const id = $(this).data('id');
        const approved = $(this).data('approved');
        const text = approved
            ? 'Tandai berkas mahasiswa ini sebagai TERVERIFIKASI?'
            : 'Cabut verifikasi berkas mahasiswa ini?';
        swalConfirm({ text, icon: 'question' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                url: '{{ url('admin/mahasiswa') }}/' + id + '/verifikasi-berkas',
                method: 'POST',
                data: { approved: approved ? 1 : 0 },
                success: res => { swalToast('success', res.message); $('.data-table').DataTable().ajax.reload(null, false); },
                error: handleAjaxError,
            });
        });
    });

    // Handle Seleksi Modal
    $(document).on('click', '.btn-seleksi-mhs', function () {
        activeMhsId = $(this).data('id');
        $formSel[0].reset();
        swalLoading('Memuat data');
        $.get('{{ url('admin/mahasiswa') }}/' + activeMhsId, function (res) {
            swalClose();
            const s = res.data.seleksi || {};
            $formSel.find('[name="status_seleksi"]').val(s.status_seleksi || '');
            $formSel.find('[name="prodi_lulus_id"]').val(s.prodi_lulus_id || '');
            $modalSel.modal('show');
        }).fail(handleAjaxError);
    });

    $formSel.on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: '{{ url('admin/mahasiswa') }}/' + activeMhsId + '/input-seleksi',
            method: 'POST',
            data: $formSel.serialize(),
            success: res => {
                $modalSel.modal('hide');
                swalToast('success', res.message);
                $('.data-table').DataTable().ajax.reload(null, false);
            },
            error: handleAjaxError,
        });
    });

    function renderDetail (d) {
        const fmtDate = (str) => str ? new Date(str).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
        const badge = (val, color = 'primary') => `<span class="badge badge-pill badge-${color}">${val}</span>`;
        const check = (val) => val ? '<i class="dw dw-check text-success font-20"></i>' : '<i class="dw dw-cancel text-danger font-20"></i>';
        
        const dl = (label, val) => `
            <div class="col-sm-6 mb-3">
                <div class="text-muted small text-uppercase font-weight-bold">${label}</div>
                <div class="text-dark font-15">${val ?? '-'}</div>
            </div>`;

        const orangtua = (d.orangtua || []).map(o => `
            <div class="col-md-4 mb-3">
                <div class="card card-box height-100-p pd-20 border-light">
                    <h6 class="h5 mb-10 text-capitalize"><i class="dw dw-user-11 mr-2"></i>${o.peran}</h6>
                    <p class="mb-5 font-14"><strong>${o.nama || '-'}</strong></p>
                    <p class="mb-0 small text-muted">Pekerjaan: ${o.pekerjaan?.nama || '-'}</p>
                    <p class="mb-0 small text-muted">Penghasilan: ${o.penghasilan?.nama || '-'}</p>
                    <p class="mb-0 small text-muted">HP: ${o.telp || '-'}</p>
                </div>
            </div>`
        ).join('');

        const pilihan = (d.pilihan_prodi || []).map(p => `
            <li class="d-flex align-items-center mb-10">
                <span class="badge badge-secondary badge-pill mr-3">${p.urutan}</span>
                <span class="font-15">${p.program_studi?.nama || '-'}</span>
            </li>`
        ).join('');

        const seleksi = d.seleksi || {};
        const ped = d.pendidikan || {};
        
        // Status Badge Logic
        let selColor = 'secondary';
        if(seleksi.status_seleksi === 'LULUS') selColor = 'success';
        if(seleksi.status_seleksi === 'TIDAK') selColor = 'danger';
        if(seleksi.status_seleksi === 'CADANGAN') selColor = 'warning';

        return `
        <div class="profile-tab height-100-p">
            <div class="tab height-100-p">
                <ul class="nav nav-tabs customtab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-bio" role="tab">Identitas & Akun</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-edu" role="tab">Pendidikan</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-sel" role="tab">Seleksi & Pilihan</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-fam" role="tab">Orang Tua</a></li>
                </ul>
                <div class="tab-content">
                    <!-- Bio Tab -->
                    <div class="tab-pane fade show active" id="tab-bio" role="tabpanel">
                        <div class="pd-20">
                            <div class="row">
                                ${dl('Nama Lengkap', `<strong>${d.nama_lengkap}</strong>`)}
                                ${dl('Nomor Peserta', badge(d.no_peserta, 'dark'))}
                                ${dl('NIM (Jika Ada)', d.nim)}
                                ${dl('NIK (KTP)', d.nik)}
                                ${dl('Email', d.email)}
                                ${dl('Telepon / WA', (d.telp || '-') + ' / ' + (d.no_wa || '-'))}
                                ${dl('Jenis Kelamin', d.jenkel === 'L' ? 'Laki-laki' : 'Perempuan')}
                                ${dl('Tempat, Tgl Lahir', (d.tempat_lahir || '-') + ', ' + fmtDate(d.tanggal_lahir))}
                                ${dl('Agama', d.agama?.nama)}
                                ${dl('Status Nikah', d.status_nikah?.nama)}
                            </div>
                        </div>
                    </div>
                    <!-- Education Tab -->
                    <div class="tab-pane fade" id="tab-edu" role="tabpanel">
                        <div class="pd-20">
                            <div class="row">
                                ${dl('Asal Sekolah (SMTA)', ped.smta?.nama)}
                                ${dl('Jurusan SMTA', ped.jurusan_smta?.nama)}
                                ${dl('Tahun Lulus', ped.tahun_lulus)}
                                ${dl('Nilai Raport Matematika', ped.raport_matematika)}
                                ${dl('Nilai Raport B. Indonesia', ped.raport_indonesia)}
                                ${dl('Nilai Raport B. Inggris', ped.raport_inggris)}
                            </div>
                        </div>
                    </div>
                    <!-- Selection Tab -->
                    <div class="tab-pane fade" id="tab-sel" role="tabpanel">
                        <div class="pd-20">
                            <div class="row mb-30">
                                ${dl('Jenjang Studi', d.jenjang_studi?.nama)}
                                ${dl('Jalur Pendaftaran', d.jalur_pendaftaran?.nama)}
                                ${dl('Gelombang', d.gelombang_daftar)}
                                ${dl('Tahun Ajaran', d.tahun_ajaran)}
                                ${dl('Tanggal Daftar', fmtDate(d.tgl_daftar))}
                                ${dl('Status Seleksi', badge(seleksi.status_seleksi || 'BELUM DIPROSES', selColor))}
                                ${dl('Prodi Kelulusan', seleksi.prodi_lulus?.nama)}
                                ${dl('Verifikasi Berkas', check(seleksi.verifikasi_berkas))}
                                ${dl('Konfirmasi Daftar Ulang', check(seleksi.daftar_ulang))}
                            </div>
                            <h6 class="h5 mb-20 border-bottom pb-2">Program Studi Pilihan</h6>
                            <ul class="pl-0">${pilihan || '<li class="text-muted italic">Tidak ada data pilihan prodi</li>'}</ul>
                        </div>
                    </div>
                    <!-- Family Tab -->
                    <div class="tab-pane fade" id="tab-fam" role="tabpanel">
                        <div class="pd-20">
                            <div class="row">
                                ${orangtua || '<div class="col-12 text-center text-muted py-4">Data orang tua tidak ditemukan</div>'}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;
    }
</script>
