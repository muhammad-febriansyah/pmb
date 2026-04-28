@php
    $hasFile   = $item->value && preg_match('/\.(png|jpg|jpeg|gif|svg|ico|webp)$/i', $item->value);
    $imgUrl    = $hasFile ? asset('storage/settings/' . $item->value) : null;
@endphp

<div class="img-field-wrap">
    {{-- Current image --}}
    @if ($hasFile)
        <div class="img-current">
            <img src="{{ $imgUrl }}" alt="{{ $item->options }}" class="img-current-thumb"
                 onerror="this.style.display='none'">
            <div class="img-current-info">
                <div class="img-current-name">{{ $item->value }}</div>
                <div class="img-current-label">Gambar aktif saat ini</div>
            </div>
        </div>
    @endif

    {{-- Upload drop zone --}}
    <div class="img-drop-zone" id="zone-{{ $item->options }}">
        <input type="file"
               name="{{ $item->options }}"
               class="img-file-input"
               accept="image/png,image/jpeg,image/gif,image/svg+xml,image/x-icon,image/webp">

        <div class="img-drop-placeholder">
            <div class="img-drop-icon"><i class="dw dw-file-3"></i></div>
            <div class="img-drop-title">
                {{ $hasFile ? 'Ganti gambar' : 'Pilih gambar' }}
            </div>
            <div class="img-drop-sub">PNG, JPG, SVG, ICO · Klik atau seret file ke sini</div>
        </div>

        <div class="img-selected-preview">
            <img src="" alt="preview">
            <button type="button" class="btn-img-clear">Batalkan pilihan</button>
        </div>
    </div>

    @if (!$hasFile && $item->value)
        <p class="field-hint mt-1">Nilai saat ini: <code>{{ $item->value }}</code></p>
    @endif
</div>
