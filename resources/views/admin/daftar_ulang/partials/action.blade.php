@php
    $hasVa = ! empty($row->keuangan?->va);
    $sudahDU = $row->seleksi?->daftar_ulang ?? false;
@endphp
<div class="dropdown">
    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
        <i class="dw dw-more"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
        @can('daftarulang.update')
            @if (! $hasVa)
                <a class="dropdown-item btn-generate-va" href="javascript:;" data-id="{{ $row->id }}">
                    <i class="dw dw-add"></i> Generate VA
                </a>
            @else
                <a class="dropdown-item btn-generate-va" href="javascript:;" data-id="{{ $row->id }}">
                    <i class="dw dw-refresh"></i> Re-generate VA
                </a>
            @endif

            @if ($sudahDU)
                <a class="dropdown-item text-danger btn-confirm-du" href="javascript:;"
                   data-id="{{ $row->id }}" data-status="0" data-name="{{ $row->nama_lengkap }}">
                    <i class="dw dw-cancel"></i> Cabut Konfirmasi
                </a>
            @else
                <a class="dropdown-item text-success btn-confirm-du" href="javascript:;"
                   data-id="{{ $row->id }}" data-status="1" data-name="{{ $row->nama_lengkap }}">
                    <i class="dw dw-check"></i> Konfirmasi DU
                </a>
            @endif
        @endcan
    </div>
</div>
