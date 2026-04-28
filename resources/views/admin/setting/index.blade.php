@extends('layouts.admin')

@section('title', 'Pengaturan Aplikasi')

@section('content')
    <div class="title pb-20">
        <h2 class="h3 mb-0">Pengaturan Aplikasi</h2>
    </div>

    <form id="form-setting">
        @csrf
        <div class="row">
            @foreach ($settings as $group => $items)
                <div class="col-md-6 mb-30">
                    <div class="card-box height-100-p pd-20">
                        <h4 class="h4 text-blue mb-20 text-capitalize">{{ $group }} Settings</h4>
                        @foreach ($items as $item)
                            <div class="form-group">
                                <label class="text-capitalize">{{ str_replace('_', ' ', $item->options) }}</label>
                                @if (strlen($item->value) > 100)
                                    <textarea name="{{ $item->options }}" class="form-control">{{ $item->value }}</textarea>
                                @else
                                    <input name="{{ $item->options }}" class="form-control" type="text" value="{{ $item->value }}">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="footer-wrap pd-20 mb-20 card-box">
            <button type="submit" class="btn btn-primary btn-lg px-5">
                <i class="dw dw-checked mr-2"></i> Simpan Semua Perubahan
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
$(function() {
    $('#form-setting').on('submit', function(e) {
        e.preventDefault();
        swalLoading('Menyimpan perubahan...');
        $.ajax({
            url: '{{ route('admin.setting.update') }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                swalClose();
                if (res.ok) swalToast('success', res.message);
            },
            error: handleAjaxError
        });
    });
});
</script>
@endpush
