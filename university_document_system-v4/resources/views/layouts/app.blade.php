<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav { display: flex; gap: 16px; margin-bottom: 16px; }
        table { border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; vertical-align: top; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/dashboard') }}">Trang chủ</a>
        <a href="{{ route('hoso.index') }}">Hồ sơ</a>
        <a href="{{ route('kiemduyet.index') }}">Kiểm duyệt</a>
        <a href="{{ route('danhmuc.index') }}">Danh mục</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Đăng xuất</button>
        </form>
    </nav>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div style="color:red">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @yield('content')
</body>
</html>
