@extends('layouts.app')
@section('content')
<h1>Yêu cầu đăng ký nhân viên</h1>
<p>Quản trị viên kiểm tra thông tin trước khi cấp quyền nhân viên.</p>
@if ($danhSach->isEmpty())
    <p>Hiện chưa có yêu cầu nào.</p>
@else
    <div class="bang">
        <table>
            <thead><tr><th>Họ tên</th><th>Tên đăng nhập</th><th>Email</th><th>Ngày đăng ký</th><th>Đơn vị phân công</th><th>Xử lý</th></tr></thead>
            <tbody>
            @foreach ($danhSach as $item)
                <tr>
                    <td>{{ $item->HoTen }}</td><td>{{ $item->TenDangNhap }}</td><td>{{ $item->Email }}</td><td>{{ $item->NgayTao }}</td>
                    <td>
                        <form method="POST" action="{{ route('quantri.nhanvien.duyet', $item->MaTK) }}" style="display:inline">@csrf
                            <select name="MaDV" required>@foreach ($donVis as $donVi)<option value="{{ $donVi->MaDV }}">{{ $donVi->TenDV }}</option>@endforeach</select>
                            <select name="VaiTro"><option value="NHAN_VIEN">Nhân viên</option><option value="QUAN_LY_DON_VI">Trưởng đơn vị</option></select>
                            <button type="submit">Duyệt và phân công</button></form>
                        <form method="POST" action="{{ route('quantri.nhanvien.tuchoi', $item->MaTK) }}" style="display:inline">@csrf<button type="submit" onclick="return confirm('Từ chối yêu cầu này?')">Từ chối</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif

<h2>Vai trò của nhân viên</h2>
<table>
    <tr><th>Họ tên</th><th>Tên đăng nhập</th><th>Đơn vị</th><th>Vai trò</th></tr>
    @foreach ($nhanViens as $nv)
        <tr>
            <td>{{ $nv->HoTen }}</td>
            <td>{{ $nv->TenDangNhap }}</td>
            <td>{{ $nv->TenDV }}</td>
            <td>
                <form method="POST" action="{{ route('quantri.nhanvien.vaitro', $nv->MaTK) }}">
                    @csrf
                    <input type="hidden" name="MaDV" value="{{ $nv->MaDV }}">
                    <select name="VaiTro">
                        <option value="NHAN_VIEN" @selected($nv->TenVaiTro === 'NHAN_VIEN')>Nhân viên</option>
                        <option value="QUAN_LY_DON_VI" @selected($nv->TenVaiTro === 'QUAN_LY_DON_VI')>Trưởng đơn vị</option>
                    </select>
                    <button>Lưu</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
