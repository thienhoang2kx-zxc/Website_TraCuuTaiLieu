<!DOCTYPE html>
<html lang="vi">
<head>@section('title', 'Đăng nhập') @include('layouts.head')</head>
<body class="dang-nhap">
    <form class="the" method="POST" action="{{ route('login.submit') }}">
        @csrf
        <img src="{{ asset('images/logo.png') }}" alt="PikaDoc">
        <p>Quản lý và tra cứu tài liệu</p>
        @include('layouts.thongbao')
        <input type="text" name="TenDangNhap" placeholder="Tên đăng nhập" value="{{ old('TenDangNhap') }}" required autofocus>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button>Đăng nhập</button>
        <p>Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a></p>
    </form>
</body>
</html>
