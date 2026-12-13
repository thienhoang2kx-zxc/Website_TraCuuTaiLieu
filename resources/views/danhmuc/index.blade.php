@extends('layouts.app')
@section('title', 'Danh mục')

@section('content')
<h2>Quản lý danh mục tài liệu</h2>

<form class="the form" method="POST" action="{{ route('danhmuc.store') }}">
    @csrf
    <p><label>Tên danh mục</label><input type="text" name="TenDM" required></p>
    <p><label>Mô tả</label><textarea name="MoTa"></textarea></p>
    <button>Thêm danh mục</button>
</form>

<table>
    <tr><th>Mã</th><th>Tên danh mục</th><th>Mô tả</th><th>Trạng thái</th><th></th></tr>
    @forelse ($danhMucs as $dm)
        <tr>
            <td>
                {{ $dm->MaDM }}
                <form id="dm{{ $dm->MaDM }}" method="POST" action="{{ route('danhmuc.update', $dm->MaDM) }}">
                    @csrf
                    @method('PUT')
                </form>
            </td>
            <td><input form="dm{{ $dm->MaDM }}" name="TenDM" value="{{ $dm->TenDM }}" required></td>
            <td><textarea form="dm{{ $dm->MaDM }}" name="MoTa">{{ $dm->MoTa }}</textarea></td>
            <td>
                <select form="dm{{ $dm->MaDM }}" name="TrangThai">
                    @foreach (['HOAT_DONG' => 'Hoạt động', 'AN' => 'Ẩn', 'NGUNG_SU_DUNG' => 'Ngừng sử dụng'] as $ma => $ten)
                        <option value="{{ $ma }}" @selected($dm->TrangThai === $ma)>{{ $ten }}</option>
                    @endforeach
                </select>
            </td>
            <td><button form="dm{{ $dm->MaDM }}">Lưu</button></td>
        </tr>
    @empty
        <tr><td colspan="5">Chưa có danh mục nào.</td></tr>
    @endforelse
</table>
@endsection
