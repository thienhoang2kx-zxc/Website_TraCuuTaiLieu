
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý danh mục tài liệu</title>
</head>
<body>
    <p><a href="{{ url('/dashboard') }}">Trang chủ</a></p>

    <h1>QUẢN LÝ DANH MỤC TÀI LIỆU</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <h3>Thêm danh mục</h3>

    <form method="POST" action="{{ route('danhmuc.store') }}">
        @csrf

        <p>
            <label>Tên danh mục</label><br>
            <input type="text" name="TenDM" required>
        </p>

        <p>
            <label>Mô tả</label><br>
            <textarea name="MoTa"></textarea>
        </p>

        <button type="submit">Thêm danh mục</button>
    </form>

    <hr>

    <h3>Danh sách danh mục</h3>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Mã</th>
                <th>Tên danh mục</th>
                <th>Mô tả</th>
                <th>Trạng thái</th>
                <th>Cập nhật</th>
            </tr>
        </thead>

        <tbody>
            @forelse($danhMucs as $dm)
                <tr>
                    <form method="POST"
                          action="{{ route('danhmuc.update', $dm->MaDM) }}">
                        @csrf
                        @method('PUT')

                        <td>{{ $dm->MaDM }}</td>

                        <td>
                            <input name="TenDM"
                                   value="{{ $dm->TenDM }}"
                                   required>
                        </td>

                        <td>
                            <textarea name="MoTa">{{ $dm->MoTa }}</textarea>
                        </td>

                        <td>
                            <select name="TrangThai">
                                <option value="HOAT_DONG"
                                    @selected($dm->TrangThai == 'HOAT_DONG')>
                                    Hoạt động
                                </option>

                                <option value="AN"
                                    @selected($dm->TrangThai == 'AN')>
                                    Ẩn
                                </option>

                                <option value="NGUNG_SU_DUNG"
                                    @selected($dm->TrangThai == 'NGUNG_SU_DUNG')>
                                    Ngừng sử dụng
                                </option>
                            </select>
                        </td>

                        <td>
                            <button type="submit">Lưu</button>
                        </td>
                    </form>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Chưa có danh mục nào.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
