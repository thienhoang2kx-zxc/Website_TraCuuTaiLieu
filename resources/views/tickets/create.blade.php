
@extends('layouts.app')

@section('title', 'Tạo phiếu hỗ trợ')

@section('content')

<h2 class="mb-4">Tạo phiếu hỗ trợ IT</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input type="text" name="title"
                       class="form-control"
                       value="{{ old('title') }}" required>
                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả sự cố</label>
                <textarea name="description"
                          class="form-control"
                          rows="4" required>{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Danh mục</label>
                <select name="category" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    <option value="Hardware">Phần cứng (Hardware)</option>
                    <option value="Software">Phần mềm (Software)</option>
                    <option value="Network">Mạng (Network)</option>
                    <option value="Account">Tài khoản (Account)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Mức độ ưu tiên</label>
                <select name="priority" class="form-select" required>
                    <option value="Low">Thấp (Low)</option>
                    <option value="Medium" selected>Trung bình (Medium)</option>
                    <option value="High">Cao (High)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Người yêu cầu</label>
                <input type="text" name="requester_name"
                       class="form-control"
                       value="{{ old('requester_name') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Lưu phiếu hỗ trợ
            </button>

            <a href="{{ route('tickets.index') }}"
               class="btn btn-secondary">
                Quay lại
            </a>

        </form>

    </div>
</div>

@endsection
