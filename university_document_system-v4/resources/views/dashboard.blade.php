<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Đăng nhập thành công!</h1>

    <p>
        Xin chào, {{ Auth::user()->nguoiDung->HoTen }}
    </p>

    <p>
        <a href="{{ route('hoso.index') }}">Hồ sơ tài liệu</a> |
        <a href="{{ route('kiemduyet.index') }}">Kiểm duyệt</a> |
        <a href="{{ route('danhmuc.index') }}">Danh mục</a>
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html>
