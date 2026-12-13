@extends('layouts.app')
@section('title', $hoSo->TenTaiLieu)

@section('content')
<h2>{{ $hoSo->TenTaiLieu }}</h2>
<p>
    Danh mục: {{ $hoSo->danhMuc?->TenDM }} |
    Loại: {{ $hoSo->LoaiTaiLieu }} |
    Mức truy cập: {{ $hoSo->MucTruyCap }} |
    Trạng thái: <b>{{ $hoSo->TrangThai }}</b>
</p>
<p>{{ $hoSo->MoTa }}</p>

<h3>Các phiên bản</h3>
<table>
    <tr>
        <th>Bản</th><th>Thay đổi</th><th>Tệp</th><th>Trạng thái</th><th>Kiểm duyệt</th><th>Thao tác</th>
    </tr>
    @foreach ($hoSo->phienBans as $pb)
        <tr>
            <td>{{ $pb->SoPhienBan }}</td>
            <td>{{ $pb->MoTaThayDoi }}</td>
            <td>
                @foreach ($pb->tepTaiLieus as $tep)
                    <a href="{{ route('tep.tai', $tep->MaTep) }}">{{ $tep->TenTep }}</a><br>
                @endforeach
            </td>
            <td>{{ $pb->TrangThai }}</td>
            <td>
                @foreach ($pb->phieuKiemDuyets as $phieu)
                    <div>{{ $phieu->TrangThai }}: {{ $phieu->NoiDungXuLy }}</div>

                    {{-- Không cho người lập phiếu hoặc người tạo hồ sơ tự duyệt --}}
                    @if ($phieu->TrangThai === 'CHO_DUYET' && $duocDuyet && $phieu->MaNVLap != $maNV && $hoSo->MaNVTao != $maNV
                        && !(\App\Services\QuyenDonVi::laQuanTri() && \App\Services\QuyenDonVi::coTruongDonVi($hoSo->MaDV, [$phieu->MaNVLap, $hoSo->MaNVTao])))
                        <form method="POST" action="{{ route('kiemduyet.xuly', $phieu->MaPhieuKD) }}">
                            @csrf
                            <textarea name="NoiDungXuLy" placeholder="Lý do / nội dung cần bổ sung"></textarea><br>
                            <button name="KetQua" value="PHE_DUYET">Phê duyệt</button>
                            <button name="KetQua" value="YEU_CAU_CHINH_SUA">Yêu cầu bổ sung</button>
                            <button name="KetQua" value="TU_CHOI">Từ chối</button>
                        </form>
                    @endif
                @endforeach
            </td>
            <td>
                @if ($laNguoiTao && $pb->TrangThai === 'NHAP')
                    <form method="POST" action="{{ route('kiemduyet.gui') }}">
                        @csrf
                        <input type="hidden" name="MaPB" value="{{ $pb->MaPB }}">
                        <button>Gửi duyệt</button>
                    </form>
                @endif

                @if ($duocDuyet && $pb->TrangThai === 'DA_PHE_DUYET')
                    <form method="POST" action="{{ route('phienban.phathanh', $pb->MaPB) }}">
                        @csrf
                        <button>Phát hành</button>
                    </form>
                    @if ($pb->LoiLapChiMuc)
                        <small style="color:red">{{ $pb->LoiLapChiMuc }}</small>
                    @endif
                @endif

                @if ($duocDuyet && $pb->TrangThai === 'CO_HIEU_LUC')
                    <form method="POST" action="{{ route('phienban.thuhoi', $pb->MaPB) }}"
                          onsubmit="return confirm('Bạn chắc chắn muốn thu hồi phiên bản này?')">
                        @csrf
                        <input type="text" name="LyDo" placeholder="Lý do thu hồi" required>
                        <button>Thu hồi</button>
                    </form>
                @endif
            </td>
        </tr>
    @endforeach
</table>

@php $moiNhat = $hoSo->phienBans->first(); @endphp
@if ($laNguoiTao && $moiNhat && in_array($moiNhat->TrangThai, ['CAN_CHINH_SUA', 'CO_HIEU_LUC', 'HET_HIEU_LUC', 'DA_TU_CHOI']))
    <h3>Tải lên phiên bản mới</h3>
    <form method="POST" action="{{ route('phienban.store', $hoSo->MaHS) }}" enctype="multipart/form-data">
        @csrf
        <p><textarea name="MoTaThayDoi" placeholder="Nội dung thay đổi" required></textarea></p>
        <p><input type="file" name="TepTaiLieu" accept=".pdf,.docx" required></p>
        <button>Tải lên</button>
    </form>
@endif

<h3>Lịch sử thao tác</h3>
<table>
    <tr><th>Thời điểm</th><th>Người thực hiện</th><th>Hành động</th><th>Nội dung</th></tr>
    @foreach ($nhatKys as $nk)
        <tr>
            <td>{{ $nk->ThoiDiem }}</td>
            <td>{{ $nk->HoTen }}</td>
            <td>{{ $nk->HanhDong }}</td>
            <td>{{ $nk->NoiDung }}</td>
        </tr>
    @endforeach
</table>
@endsection
