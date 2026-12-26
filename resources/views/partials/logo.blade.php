{{-- Logo dari link gambar. Parameter: $src (link, boleh kosong), $name, $size (px) --}}
@if ($src)
    <img src="{{ $src }}" alt="Logo {{ $name }}" class="logo-img" style="width:{{ $size }}px;height:{{ $size }}px">
@else
    <span class="logo-img logo-empty"
        style="width:{{ $size }}px;height:{{ $size }}px">{{ strtoupper(substr($name, 0, 1)) }}</span>
@endif
