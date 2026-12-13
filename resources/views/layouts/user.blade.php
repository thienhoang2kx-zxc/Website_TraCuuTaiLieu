{{-- Giao diện người dùng --}}
<!DOCTYPE html>
<html lang="vi">
<head>@include('layouts.head')</head>
<body class="user">
    <header>
        <a class="thuong-hieu" href="{{ route('tracuu.index') }}">
            <img src="{{ asset('images/logo-nho.png') }}" alt=""> PikaDoc
        </a>
        <a href="{{ route('tracuu.index') }}">Tra cứu tài liệu</a>
        @if (\App\Services\QuyenDonVi::donViCo('CHINH_SUA', 'KIEM_DUYET'))
            <a href="{{ url('/dashboard') }}">Trang quản trị</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            {{ Auth::user()->nguoiDung->HoTen }}
            <button>Đăng xuất</button>
        </form>
    </header>
    <main>
        @include('layouts.thongbao')
        @yield('content')
    </main>
</body>
</html>
