{{-- Giao diện quản trị --}}
@php
    $coSua = \App\Services\QuyenDonVi::donViCo('CHINH_SUA');
    $coDuyet = \App\Services\QuyenDonVi::donViCo('KIEM_DUYET');
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>@include('layouts.head')</head>
<body class="admin">
    <aside>
        <a class="thuong-hieu" href="{{ url('/dashboard') }}">
            <img src="{{ asset('images/logo-nho.png') }}" alt=""> PikaDoc
        </a>
        <nav>
            @if (\App\Services\QuyenDonVi::laQuanTri())
                <a href="{{ route('quantri.nhanvien') }}" @class(['chon' => request()->is('quan-tri/*')])>Nhân viên</a>
            @endif
            <a href="{{ url('/dashboard') }}" @class(['chon' => request()->is('dashboard')])>Tổng quan</a>
            <a href="{{ route('hoso.index') }}" @class(['chon' => request()->is('ho-so*')])>Hồ sơ tài liệu</a>
            @if ($coDuyet)
                <a href="{{ route('kiemduyet.index') }}" @class(['chon' => request()->is('kiem-duyet*')])>Kiểm duyệt</a>
            @endif
            @if (\App\Services\QuyenDonVi::laQuanTri())
                <a href="{{ route('danhmuc.index') }}" @class(['chon' => request()->is('danh-muc*')])>Danh mục</a>
            @endif
            <a href="{{ route('tracuu.index') }}">Trang tra cứu</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button>Đăng xuất</button>
        </form>
    </aside>
    <main>
        @include('layouts.thongbao')
        @yield('content')
    </main>
</body>
</html>
