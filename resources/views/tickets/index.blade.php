
@extends('layouts.app')

@section('title', 'Danh sách phiếu hỗ trợ')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Quản lý phiếu hỗ trợ IT</h2>
        <p class="text-muted">Danh sách các yêu cầu hỗ trợ kỹ thuật</p>
    </div>

    <a href="{{ route('tickets.create') }}" class="btn btn-primary">
        + Tạo phiếu mới
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Mã phiếu</th>
                        <th>Tiêu đề</th>
                        <th>Người yêu cầu</th>
                        <th>Danh mục</th>
                        <th>Mức độ</th>
                        <th>Trạng thái</th>
                        <th width="200">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->ticket_code }}</td>
                            <td>{{ $ticket->title }}</td>
                            <td>{{ $ticket->requester_name }}</td>
                            <td>{{ $ticket->category }}</td>
                            <td>{{ $ticket->priority }}</td>
                            <td>{{ $ticket->status }}</td>

                            <td>
                                <a href="{{ route('tickets.show', $ticket->id) }}"
                                   class="btn btn-info btn-sm">
                                    Xem
                                </a>

                                <a href="{{ route('tickets.edit', $ticket->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Sửa
                                </a>

                                <form action="{{ route('tickets.destroy', $ticket->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Cậu có chắc muốn xóa phiếu này?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Chưa có phiếu hỗ trợ nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
