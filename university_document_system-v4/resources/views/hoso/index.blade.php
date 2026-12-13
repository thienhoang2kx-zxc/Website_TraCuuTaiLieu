@extends('layouts.app')
@section('title', 'Danh sách hồ sơ')

@section('content')
<h2>Danh sách hồ sơ tài liệu</h2>

<a href="{{ route('hoso.create') }}">+ Tạo hồ sơ mới</a>

<form method="GET" action="{{ route('hoso.index') }}" style="margin: 12px 0">
    <input type="text" name="tu_khoa" placeholder="Từ khóa" value="{{ $loc['tu_khoa'] ?? '' }}">

    <select name="MaDM">
        <option value="">-- Danh mục --</option>
        @foreach ($danhMucs as $dm)
            <option value="{{ $dm->MaDM }}" @selected(($loc['MaDM'] ?? '') == $dm->MaDM)>{{ $dm->TenDM }}</option>
        @endforeach
    </select>

    <select name="MaDV">
        <option value="">-- Đơn vị --</option>
        @foreach ($donVis as $dv)
            <option value="{{ $dv->MaDV }}" @selected(($loc['MaDV'] ?? '') == $dv->MaDV)>{{ $dv->TenDV }}</option>
        @endforeach
    </select>

    <select name="TrangThai">
        <option value="">-- Trạng thái --</option>
        @foreach (['NHAP', 'CHO_DUYET', 'CAN_CHINH_SUA', 'DA_TU_CHOI', 'DA_PHE_DUYET', 'CO_HIEU_LUC', 'HET_HIEU_LUC'] as $tt)
            <option value="{{ $tt }}" @selected(($loc['TrangThai'] ?? '') === $tt)>{{ $tt }}</option>
        @endforeach
    </select>

    <select name="MucTruyCap">
        <option value="">-- Mức truy cập --</option>
        @foreach (['CONG_KHAI', 'NOI_BO', 'HAN_CHE', 'BAO_MAT'] as $muc)
            <option value="{{ $muc }}" @selected(($loc['MucTruyCap'] ?? '') === $muc)>{{ $muc }}</option>
        @endforeach
    </select>

    <select name="LoaiTaiLieu">
        <option value="">-- Loại tài liệu --</option>
        @foreach ($loaiTaiLieus as $loai)
            <option value="{{ $loai }}" @selected(($loc['LoaiTaiLieu'] ?? '') === $loai)>{{ $loai }}</option>
        @endforeach
    </select>

    <label>Từ ngày <input type="date" name="tu_ngay" value="{{ $loc['tu_ngay'] ?? '' }}"></label>
    <label>Đến ngày <input type="date" name="den_ngay" value="{{ $loc['den_ngay'] ?? '' }}"></label>

    <button type="submit">Tìm</button>
    <a href="{{ route('hoso.index') }}">Xóa lọc</a>
</form>

<p>Tìm thấy {{ $hoSos->total() }} hồ sơ.</p>

<table>
    <tr>
        <th>Mã</th><th>Tên tài liệu</th><th>Danh mục</th><th>Mức truy cập</th><th>Trạng thái</th>
    </tr>
    @forelse ($hoSos as $hoSo)
        <tr>
            <td>{{ $hoSo->MaHS }}</td>
            <td><a href="{{ route('hoso.show', $hoSo->MaHS) }}">{{ $hoSo->TenTaiLieu }}</a></td>
            <td>{{ $hoSo->danhMuc?->TenDM }}</td>
            <td>{{ $hoSo->MucTruyCap }}</td>
            <td>{{ $hoSo->TrangThai }}</td>
        </tr>
    @empty
        <tr><td colspan="5">Không có hồ sơ nào.</td></tr>
    @endforelse
</table>

@if ($hoSos->hasPages())
    @if ($hoSos->previousPageUrl())
        <a href="{{ $hoSos->previousPageUrl() }}">« Trang trước</a>
    @endif
    Trang {{ $hoSos->currentPage() }}/{{ $hoSos->lastPage() }}
    @if ($hoSos->nextPageUrl())
        <a href="{{ $hoSos->nextPageUrl() }}">Trang sau »</a>
    @endif
@endif
@endsection
