(function (window) {
    'use strict';

    if (typeof window.Swal === 'undefined') {
        console.warn('SweetAlert2 belum dimuat sebelum swal.js');
        return;
    }

    const Toast = window.Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', window.Swal.stopTimer);
            toast.addEventListener('mouseleave', window.Swal.resumeTimer);
        }
    });

    window.swalToast = function (icon, title) {
        return Toast.fire({ icon: icon || 'success', title: title || '' });
    };

    window.swalSuccess = function (message) {
        return window.Swal.fire({ icon: 'success', title: 'Berhasil', text: message || '' });
    };

    window.swalError = function (message) {
        return window.Swal.fire({ icon: 'error', title: 'Gagal', text: message || 'Terjadi kesalahan' });
    };

    window.swalConfirm = function (opts) {
        return window.Swal.fire(Object.assign({
            icon: 'warning',
            title: 'Yakin?',
            text: 'Tindakan ini tidak bisa dibatalkan.',
            showCancelButton: true,
            confirmButtonText: 'Ya, lanjutkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33',
            reverseButtons: true,
        }, opts || {}));
    };

    window.swalLoading = function (text) {
        window.Swal.fire({
            title: text || 'Memproses...',
            allowOutsideClick: false,
            didOpen: () => window.Swal.showLoading(),
        });
    };

    window.swalClose = function () {
        window.Swal.close();
    };

    window.handleAjaxError = function (xhr) {
        if (xhr && xhr.status === 422 && xhr.responseJSON?.errors) {
            const first = Object.values(xhr.responseJSON.errors).flat()[0];
            return window.swalError(first || 'Validasi gagal');
        }
        return window.swalError(xhr?.responseJSON?.message || 'Server error');
    };
})(window);
