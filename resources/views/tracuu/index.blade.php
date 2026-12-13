@extends('layouts.user')
@section('title', 'Tra cứu')

@section('content')
<h2>Tra cứu tài liệu</h2>
<form class="the" method="GET">
    <input type="text" name="tu_khoa" placeholder="Nhập tên hoặc nội dung cần tìm" value="{{ request('tu_khoa') }}" size="40">
    <select name="MaDM">
        <option value="">Tất cả danh mục</option>
        @foreach ($danhMucs as $dm)
            <option value="{{ $dm->MaDM }}" @selected(request('MaDM') == $dm->MaDM)>{{ $dm->TenDM }}</option>
        @endforeach
    </select>
    <button>Tìm kiếm</button>
</form>

@forelse ($hoSos as $hoSo)
    <div class="the">
        <a href="{{ route('tracuu.show', $hoSo->MaHS) }}"><b>{{ $hoSo->TenTaiLieu }}</b></a>
        <div>{{ $hoSo->danhMuc?->TenDM }}, {{ $hoSo->LoaiTaiLieu }}</div>
    </div>
@empty
    <p>Không tìm thấy tài liệu. Hãy thử từ khóa khác.</p>
@endforelse

@if ($hoSos->previousPageUrl())
    <a href="{{ $hoSos->previousPageUrl() }}">Trang trước</a>
@endif
@if ($hoSos->nextPageUrl())
    <a href="{{ $hoSos->nextPageUrl() }}">Trang sau</a>
@endif
@endsection
