<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tạo hồ sơ tài liệu</title>
</head>
<body>
    <h2>Tạo hồ sơ tài liệu</h2>

    <a href="{{ route('hoso.index') }}">Quay lại danh sách</a>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('hoso.store') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        <p>
            <label>Tên tài liệu</label><br>
            <input type="text" name="TenTaiLieu"
                   value="{{ old('TenTaiLieu') }}" required>
        </p>

        <p>
            <label>Danh mục</label><br>
            <select name="MaDM" required>
                <option value="">-- Chọn danh mục --</option>
                @foreach ($danhMucs as $danhMuc)
                    <option value="{{ $danhMuc->MaDM }}"
                        @selected(old('MaDM') == $danhMuc->MaDM)>
                        {{ $danhMuc->TenDM }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Đơn vị quản lý</label><br>
            <select name="MaDV" required>
                <option value="">-- Chọn đơn vị --</option>
                @foreach ($donVis as $donVi)
                    <option value="{{ $donVi->MaDV }}"
                        @selected(old('MaDV') == $donVi->MaDV)>
                        {{ $donVi->TenDV }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Loại tài liệu</label><br>
            <input type="text" name="LoaiTaiLieu"
                   value="{{ old('LoaiTaiLieu') }}"
                   placeholder="Ví dụ: Quyết định, Thông báo..." required>
        </p>

        <p>
            <label>Mô tả</label><br>
            <textarea name="MoTa" required>{{ old('MoTa') }}</textarea>
        </p>

        <p>
            <label>Ngày bắt đầu hiệu lực</label><br>
            <input type="date" name="NgayBatDauHieuLuc"
                   value="{{ old('NgayBatDauHieuLuc') }}" required>
        </p>

        <p>
            <label>Ngày hết hiệu lực</label><br>
            <input type="date" name="NgayHetHieuLuc"
                   value="{{ old('NgayHetHieuLuc') }}">
        </p>

        <p>
            <label>Mức truy cập</label><br>
            <select name="MucTruyCap" required>
                <option value="CONG_KHAI">Công khai</option>
                <option value="NOI_BO">Nội bộ</option>
                <option value="HAN_CHE">Hạn chế</option>
                <option value="BAO_MAT">Bảo mật</option>
            </select>
        </p>

        <p>
            <label>Tệp tài liệu (PDF/DOCX, tối đa 20MB)</label><br>
            <input type="file" name="TepTaiLieu"
                   accept=".pdf,.docx" required>
        </p>

        <button type="submit">Tạo hồ sơ</button>
    </form>
</body>
</html>
