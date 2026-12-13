@extends('layouts.app')
@section('title', 'Kiểm duyệt')

@section('content')
<h2>Phiếu đang chờ duyệt</h2>
<table>
    <tr><th>Tài liệu</th><th>Phiên bản</th><th>Người gửi</th><th>Ngày gửi</th><th></th></tr>
    @forelse ($phieus as $p)
        <tr>
            <td>{{ $p->TenTaiLieu }}</td>
            <td>{{ $p->SoPhienBan }}</td>
            <td>{{ $p->HoTen }}</td>
            <td>{{ $p->NgayLap }}</td>
            <td><a href="{{ route('hoso.show', $p->MaHS) }}">Xem và xử lý</a></td>
        </tr>
    @empty
        <tr><td colspan="5">Không có phiếu nào đang chờ.</td></tr>
    @endforelse
</table>
@endsection
