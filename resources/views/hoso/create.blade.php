@extends('layouts.app')
@section('title', 'Tạo hồ sơ')

@section('content')
<h2>Tạo hồ sơ tài liệu</h2>
<p><a href="{{ route('hoso.index') }}">Quay lại danh sách</a></p>

    <form class="the form" action="{{ route('hoso.store') }}" method="POST"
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
@endsection
