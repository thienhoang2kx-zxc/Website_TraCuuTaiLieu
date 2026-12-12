<?php

namespace App\Http\Controllers;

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
                abort(403, 'Cậu không có quyền gửi duyệt hồ sơ này.');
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
                abort(403, 'Cậu không có quyền quản lý tài liệu tại đơn vị này.');
            }

            // Chỉ cho gửi khi hồ sơ đang nhập hoặc cần chỉnh sửa
            if (!in_array($taiLieu->TrangThaiHS, ['NHAP', 'CAN_CHINH_SUA'])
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

            // Chuyển hồ sơ sang chờ duyệt
            DB::table('hosotailieu')
                ->where('MaHS', $taiLieu->MaHS)
                ->update([
                    'TrangThai' => 'CHO_DUYET',
                ]);

            // Chuyển phiên bản sang chờ duyệt
            DB::table('phienbantailieu')
                ->where('MaPB', $taiLieu->MaPB)
                ->update([
                    'TrangThai' => 'CHO_DUYET',
                ]);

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

        return redirect()
            ->route('hoso.index')
            ->with('success', 'Đã gửi tài liệu đến bộ phận kiểm duyệt.');
    }
}
