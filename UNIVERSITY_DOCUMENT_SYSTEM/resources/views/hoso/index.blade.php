
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách hồ sơ</title>
</head>
<body>
    <h2>Danh sách hồ sơ tài liệu</h2>

    <a href="{{ route('hoso.create') }}">+ Tạo hồ sơ mới</a>

    @if (session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    @if ($errors->any())
        <div style="color:red">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Mã hồ sơ</th>
                <th>Tên tài liệu</th>
                <th>Danh mục</th>
                <th>Mức truy cập</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($hoSos as $hoSo)
                @php
                    $phienBanMoiNhat = $hoSo->phienBans->first();
                @endphp

                <tr>
                    <td>{{ $hoSo->MaHS }}</td>

                    <td>{{ $hoSo->TenTaiLieu }}</td>

                    <td>{{ $hoSo->danhMuc?->TenDM }}</td>

                    <td>{{ $hoSo->MucTruyCap }}</td>

                    <td>{{ $hoSo->TrangThai }}</td>

                    <td>
                        @if (
                            in_array($hoSo->TrangThai, ['NHAP', 'CAN_CHINH_SUA'])
                            && $phienBanMoiNhat
                            && $phienBanMoiNhat->TrangThai === 'NHAP'
                        )
                            <form
                                action="{{ route('kiemduyet.gui') }}"
                                method="POST"
                                onsubmit="return confirm('Cậu có chắc muốn gửi tài liệu này đi kiểm duyệt?')"
                            >
                                @csrf

                                <input
                                    type="hidden"
                                    name="MaPB"
                                    value="{{ $phienBanMoiNhat->MaPB }}"
                                >

                                <button type="submit">
                                    Gửi duyệt
                                </button>
                            </form>
                        @else
                            Không có thao tác
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Chưa có hồ sơ tài liệu.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
