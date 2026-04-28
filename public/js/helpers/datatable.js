(function (window, $) {
    'use strict';

    if (typeof $ === 'undefined' || typeof $.fn.DataTable === 'undefined') {
        console.warn('jQuery DataTables belum dimuat sebelum datatable.js');
        return;
    }

    $.extend(true, $.fn.dataTable.defaults, {
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: 'Memproses...',
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_-_END_ dari _TOTAL_',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ total)',
            zeroRecords: 'Tidak ada data ditemukan',
            emptyTable: 'Tidak ada data',
            paginate: {
                first: 'Awal',
                previous: 'Sebelumnya',
                next: 'Berikutnya',
                last: 'Akhir',
            },
        },
    });

    window.makeDataTable = function (selector, options) {
        return $(selector).DataTable(Object.assign({}, options || {}));
    };

    window.reloadDataTable = function (selector) {
        const dt = $(selector).DataTable();
        if (dt) {
            dt.ajax.reload(null, false);
        }
    };
})(window, window.jQuery);
