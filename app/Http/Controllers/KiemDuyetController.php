<?php

namespace App\Http\Controllers;

use App\Services\NghiepVu;
use App\Services\QuyenDonVi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class KiemDuyetController extends Controller
{
    public function guiDuyet(Request $request)
    {
        // Kiểm tra mã phiên bản
        $request->validate([
            'MaPB' => ['required', 'integer', 'exists:phienbantailieu,MaPB'],
        ]);

        $maTK = Auth::id();

        // Tìm nhân viên đang đăng nhập
        $taiKhoan = DB::table('taikhoan')
            ->where('MaTK', $maTK)
            ->first();

        $nhanVien = DB::table('nhanvien')
            ->where('MaND', $taiKhoan->MaND)
            ->where('TrangThai', 'HOAT_DONG')
            ->first();

        if (!$nhanVien) {
            abort(403, 'Tài khoản không phải nhân viên đang hoạt động.');
        }

        DB::transaction(function () use ($request, $maTK, $nhanVien) {

            // Lấy phiên bản và hồ sơ tương ứng
            $taiLieu = DB::table('phienbantailieu as pb')
                ->join('hosotailieu as hs', 'pb.MaHS', '=', 'hs.MaHS')
                ->where('pb.MaPB', $request->MaPB)
                ->lockForUpdate()
                ->first([
                    'pb.MaPB',
                    'pb.MaHS',
                    'pb.TrangThai as TrangThaiPB',
                    'hs.MaDV',
                    'hs.MaNVTao',
                    'hs.TrangThai as TrangThaiHS',
                ]);

            if (!$taiLieu) {
                throw ValidationException::withMessages([
                    'MaPB' => 'Không tìm thấy phiên bản tài liệu.',
                ]);
            }

            // Chỉ người tạo hồ sơ mới được gửi duyệt
            if ($taiLieu->MaNVTao != $nhanVien->MaNV) {
                abort(403, 'Bạn không có quyền gửi duyệt hồ sơ này.');
            }

            // Kiểm tra quyền chỉnh sửa tại đúng đơn vị
            $coQuyen = DB::table('gan_vai_tro')
                ->join('vaitro_quyen', 'gan_vai_tro.MaVT', '=', 'vaitro_quyen.MaVT')
                ->join('quyentruycap', 'vaitro_quyen.MaQuyen', '=', 'quyentruycap.MaQuyen')
                ->where('gan_vai_tro.MaTK', $maTK)
                ->where('gan_vai_tro.MaDV', $taiLieu->MaDV)
                ->where('quyentruycap.LoaiQuyen', 'CHINH_SUA')
                ->where('gan_vai_tro.NgayGan', '<=', now())
                ->where(function ($query) {
                    $query->whereNull('gan_vai_tro.NgayHetHan')
                        ->orWhere('gan_vai_tro.NgayHetHan', '>', now());
                })
                ->exists();

            if (!$coQuyen) {
                abort(403, 'Bạn không có quyền quản lý tài liệu tại đơn vị này.');
            }

            // Chỉ gửi bản đang nháp (hồ sơ có thể vẫn đang hiệu lực bằng bản cũ)
            if (in_array($taiLieu->TrangThaiHS, ['DA_HUY', 'LUU_TRU'])
                || $taiLieu->TrangThaiPB !== 'NHAP') {

                throw ValidationException::withMessages([
                    'MaPB' => 'Phiên bản này không ở trạng thái được phép gửi duyệt.',
                ]);
            }

            // Không cho tạo thêm phiếu khi vẫn đang chờ duyệt
            $dangChoDuyet = DB::table('phieukiemduyet')
                ->where('MaPB', $taiLieu->MaPB)
                ->where('TrangThai', 'CHO_DUYET')
                ->exists();

            if ($dangChoDuyet) {
                throw ValidationException::withMessages([
                    'MaPB' => 'Phiên bản này đã được gửi và đang chờ duyệt.',
                ]);
            }

            // Tạo phiếu kiểm duyệt
            DB::table('phieukiemduyet')->insert([
                'MaPB' => $taiLieu->MaPB,
                'MaNVLap' => $nhanVien->MaNV,
                'MaNVDuyet' => null,
                'TrangThai' => 'CHO_DUYET',
                'NoiDungXuLy' => null,
                'NgayLap' => now(),
                'NgayXuLy' => null,
            ]);

            // Chuyển phiên bản sang chờ duyệt rồi cập nhật lại hồ sơ
            DB::table('phienbantailieu')
                ->where('MaPB', $taiLieu->MaPB)
                ->update([
                    'TrangThai' => 'CHO_DUYET',
                ]);

            NghiepVu::capNhatTrangThaiHoSo($taiLieu->MaHS);

            // Ghi nhật ký
            DB::table('nhatkytailieu')->insert([
                'MaTK' => $maTK,
                'MaHS' => $taiLieu->MaHS,
                'MaPB' => $taiLieu->MaPB,
                'HanhDong' => 'GUI_DUYET',
                'ThoiDiem' => now(),
                'NoiDung' => 'Nhân viên gửi phiên bản tài liệu để kiểm duyệt.',
            ]);
        });

        return back()->with('success', 'Đã gửi tài liệu đến bộ phận kiểm duyệt.');
    }

    // Danh sách phiếu đang chờ ở các đơn vị mình được duyệt
    public function index()
    {
        $phieus = DB::table('phieukiemduyet as p')
            ->join('phienbantailieu as pb', 'p.MaPB', '=', 'pb.MaPB')
            ->join('hosotailieu as hs', 'pb.MaHS', '=', 'hs.MaHS')
            ->join('nhanvien as nv', 'p.MaNVLap', '=', 'nv.MaNV')
            ->join('nguoidung as nd', 'nv.MaND', '=', 'nd.MaND')
            ->where('p.TrangThai', 'CHO_DUYET')
            ->whereIn('hs.MaDV', QuyenDonVi::donViCo('KIEM_DUYET'))
            ->orderBy('p.NgayLap')
            ->get(['p.MaPhieuKD', 'p.NgayLap', 'hs.MaHS', 'hs.TenTaiLieu', 'pb.SoPhienBan', 'nd.HoTen']);

        return view('kiemduyet.index', compact('phieus'));
    }

    // Phê duyệt, yêu cầu bổ sung hoặc từ chối
    public function xuLy(Request $request, $maPhieu)
    {
        $request->validate([
            'KetQua' => 'required|in:PHE_DUYET,YEU_CAU_CHINH_SUA,TU_CHOI',
            'NoiDungXuLy' => 'required_unless:KetQua,PHE_DUYET|nullable|string|max:2000',
        ], [
            'NoiDungXuLy.required_unless' => 'Cần ghi lý do hoặc nội dung cần bổ sung.',
        ]);

        $maNV = QuyenDonVi::maNhanVien();

        DB::transaction(function () use ($request, $maPhieu, $maNV) {
            $phieu = DB::table('phieukiemduyet')->where('MaPhieuKD', $maPhieu)->lockForUpdate()->first();
            abort_if(!$phieu, 404);

            $pb = NghiepVu::khoaPhienBan($phieu->MaPB);

            abort_unless(QuyenDonVi::co('KIEM_DUYET', $pb->MaDV), 403);
            abort_if($phieu->MaNVLap == $maNV || $pb->MaNVTao == $maNV, 403, 'Không được tự duyệt hồ sơ của mình.');

            // Quản trị viên chỉ duyệt thay khi đơn vị không có trưởng đơn vị duyệt được
            abort_if(
                QuyenDonVi::laQuanTri() && QuyenDonVi::coTruongDonVi($pb->MaDV, [$phieu->MaNVLap, $pb->MaNVTao]),
                403,
                'Phiếu này do trưởng đơn vị duyệt.'
            );

            if ($phieu->TrangThai !== 'CHO_DUYET') {
                throw ValidationException::withMessages(['KetQua' => 'Phiếu này đã được xử lý.']);
            }

            DB::table('phieukiemduyet')->where('MaPhieuKD', $maPhieu)->update([
                'MaNVDuyet' => $maNV,
                'TrangThai' => $request->KetQua,
                'NoiDungXuLy' => $request->NoiDungXuLy,
                'NgayXuLy' => now(),
            ]);

            $trangThai = [
                'PHE_DUYET' => 'DA_PHE_DUYET',
                'YEU_CAU_CHINH_SUA' => 'CAN_CHINH_SUA',
                'TU_CHOI' => 'DA_TU_CHOI',
            ][$request->KetQua];

            DB::table('phienbantailieu')->where('MaPB', $pb->MaPB)->update(['TrangThai' => $trangThai]);

            NghiepVu::capNhatTrangThaiHoSo($pb->MaHS);
            NghiepVu::ghiNhatKy($pb->MaHS, $pb->MaPB, $request->KetQua, $request->NoiDungXuLy ?? 'Đã phê duyệt.');
        });

        return redirect()->route('kiemduyet.index')->with('success', 'Đã xử lý phiếu kiểm duyệt.');
    }
}
