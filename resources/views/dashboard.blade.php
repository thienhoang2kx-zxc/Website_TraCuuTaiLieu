@extends('layouts.app')
@section('title', 'Tổng quan')

@section('content')
<h2>Xin chào, {{ Auth::user()->nguoiDung->HoTen }}</h2>
<div class="the">
    <p>Chọn chức năng ở menu để bắt đầu làm việc.</p>
    <a class="nut" href="{{ route('hoso.index') }}">Xem hồ sơ</a>
    @if (\App\Services\QuyenDonVi::donViCo('CHINH_SUA'))
        <a class="nut" href="{{ route('hoso.create') }}">Tạo hồ sơ mới</a>
    @endif
</div>
@endsection
