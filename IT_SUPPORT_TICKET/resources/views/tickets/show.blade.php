
@extends('layouts.app')

@section('title', 'Chi tiết phiếu hỗ trợ')

@section('content')

<h2 class="mb-4">Chi tiết phiếu hỗ trợ</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <h4>{{ $ticket->title }}</h4>

        <hr>

        <p><strong>Mã phiếu:</strong> {{ $ticket->ticket_code }}</p>

        <p><strong>Người yêu cầu:</strong> {{ $ticket->requester_name }}</p>

        <p><strong>Mô tả:</strong> {{ $ticket->description }}</p>

        <p><strong>Danh mục:</strong> {{ $ticket->category }}</p>

        <p><strong>Mức độ ưu tiên:</strong> {{ $ticket->priority }}</p>

        <p><strong>Trạng thái:</strong> {{ $ticket->status }}</p>

        <p><strong>Ngày tạo:</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>

        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
            Quay lại
        </a>

        <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-warning">
            Chỉnh sửa
        </a>

    </div>
</div>

@endsection
