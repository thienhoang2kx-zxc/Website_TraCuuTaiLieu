@extends('layouts.user')
@section('title', $hoSo->TenTaiLieu)

@section('content')
<p><a href="{{ route('tracuu.index') }}">Quay lại tra cứu</a></p>
<div class="the">
    <h2>{{ $hoSo->TenTaiLieu }}</h2>
    <p>{{ $hoSo->MoTa }}</p>
    <p>Danh mục: {{ $hoSo->danhMuc?->TenDM }}<br>
       Loại: {{ $hoSo->LoaiTaiLieu }}<br>
       Hiệu lực từ: {{ \Carbon\Carbon::parse($hoSo->NgayBatDauHieuLuc)->format('d/m/Y') }}</p>
    @if ($duocTai)
        @foreach ($phienBan->tepTaiLieus as $tep)
            <a class="nut" href="{{ route('tracuu.tai', $tep->MaTep) }}">Tải {{ $tep->TenTep }}</a>
        @endforeach
    @endif
</div>
@endsection
