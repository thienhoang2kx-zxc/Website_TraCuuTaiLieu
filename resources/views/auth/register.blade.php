<!DOCTYPE html>
<html lang="vi">
<head>@section('title', 'Đăng ký') @include('layouts.head')</head>
<body class="dang-nhap">
    <form class="the" method="POST" action="{{ route('register.submit') }}">
        @csrf
        <img src="{{ asset('images/logo.png') }}" alt="PikaDoc">
        <p>Tạo tài khoản PikaDoc</p>
        @include('layouts.thongbao')
        <input name="HoTen" value="{{ old('HoTen') }}" placeholder="Họ và tên" required maxlength="150">
        <input type="email" name="Email" value="{{ old('Email') }}" placeholder="Email" required>
        <input name="TenDangNhap" value="{{ old('TenDangNhap') }}" placeholder="Tên đăng nhập" required minlength="4">
        <select name="LoaiDangKy" required>
            <option value="SINH_VIEN" @selected(old('LoaiDangKy') === 'SINH_VIEN')>Sinh viên</option>
            <option value="GIANG_VIEN" @selected(old('LoaiDangKy') === 'GIANG_VIEN')>Giảng viên</option>
            <option value="NHAN_VIEN" @selected(old('LoaiDangKy') === 'NHAN_VIEN')>Nhân viên</option>
        </select>
        <input type="password" name="password" placeholder="Mật khẩu (ít nhất 8 ký tự)" required>
        <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" required>
        <button type="submit">Đăng ký</button>
        <p>Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
    </form>
</body>
</html>
