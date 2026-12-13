<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập hệ thống tài liệu</title>
</head>
<body>
    <h2>HỆ THỐNG QUẢN LÝ TÀI LIỆU</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label>Tên đăng nhập</label>
            <input
                type="text"
                name="TenDangNhap"
                value="{{ old('TenDangNhap') }}"
                required
            >
        </div>

        <div>
            <label>Mật khẩu</label>
            <input
                type="password"
                name="password"
                required
            >
        </div>

        @error('TenDangNhap')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <button type="submit">Đăng nhập</button>
    </form>
</body>
</html>
