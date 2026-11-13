
@extends('layouts.app')

@section('title', 'Chỉnh sửa phiếu hỗ trợ')

@section('content')

<h2 class="mb-4">Chỉnh sửa phiếu hỗ trợ</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input type="text" name="title"
                       class="form-control"
                       value="{{ old('title', $ticket->title) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description"
                          class="form-control"
                          rows="4" required>{{ old('description', $ticket->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Danh mục</label>
                <select name="category" class="form-select" required>
                    @foreach(['Hardware', 'Software', 'Network', 'Account'] as $category)
                        <option value="{{ $category }}"
                            {{ old('category', $ticket->category) == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Mức độ ưu tiên</label>
                <select name="priority" class="form-select" required>
                    @foreach(['Low', 'Medium', 'High'] as $priority)
                        <option value="{{ $priority }}"
                            {{ old('priority', $ticket->priority) == $priority ? 'selected' : '' }}>
                            {{ $priority }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select" required>
                    @foreach(['New', 'Processing', 'Resolved'] as $status)
                        <option value="{{ $status }}"
                            {{ old('status', $ticket->status) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Người yêu cầu</label>
                <input type="text" name="requester_name"
                       class="form-control"
                       value="{{ old('requester_name', $ticket->requester_name) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Cập nhật
            </button>

            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
                Quay lại
            </a>

        </form>

    </div>
</div>

@endsection
