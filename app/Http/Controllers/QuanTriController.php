<?php

namespace App\Http\Controllers;

use App\Services\QuyenDonVi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuanTriController extends Controller
{
    // Chỉ quản trị viên hệ thống được xử lý yêu cầu nhân viên.
    private function kiemTraQuanTri(): void
    {
        abort_unless(QuyenDonVi::laQuanTri(), 403, 'Chỉ quản trị viên mới được thực hiện chức năng này.');
    }

    public function index()
    {
        $this->kiemTraQuanTri();
        $danhSach = DB::table('taikhoan as tk')
            ->join('nguoidung as nd', 'tk.MaND', '=', 'nd.MaND')
            ->join('loainguoidung as l', 'nd.MaLoaiND', '=', 'l.MaLoaiND')
            ->where('l.TenLoaiND', 'NHAN_VIEN')
            ->where('tk.TrangThai', 'BI_KHOA')
            ->orderBy('tk.NgayTao')
            ->get(['tk.MaTK', 'tk.Email', 'tk.TenDangNhap', 'nd.HoTen', 'tk.NgayTao']);

        $donVis = DB::table('donvi')->where('TrangThai', 'HOAT_DONG')->orderBy('TenDV')->get();
        $nhanViens = DB::table('gan_vai_tro as g')
            ->join('vaitro as v', 'g.MaVT', '=', 'v.MaVT')
            ->join('taikhoan as tk', 'g.MaTK', '=', 'tk.MaTK')
            ->join('nguoidung as nd', 'tk.MaND', '=', 'nd.MaND')
            ->join('donvi as dv', 'g.MaDV', '=', 'dv.MaDV')
            ->whereIn('v.TenVaiTro', ['NHAN_VIEN', 'QUAN_LY_DON_VI'])
            ->orderBy('nd.HoTen')
            ->get(['g.MaTK', 'g.MaDV', 'v.TenVaiTro', 'nd.HoTen', 'tk.TenDangNhap', 'dv.TenDV']);

        return view('quantri.nhanvien', compact('danhSach', 'donVis', 'nhanViens'));
    }

    public function duyetNhanVien(\Illuminate\Http\Request $request, $maTK)
    {
        $this->kiemTraQuanTri();
        $duLieu = $request->validate([
            'MaDV' => 'required|integer|exists:donvi,MaDV',
            'VaiTro' => 'required|in:NHAN_VIEN,QUAN_LY_DON_VI',
        ]);
        DB::transaction(function () use ($maTK, $duLieu) {
            $taiKhoan = DB::table('taikhoan')->where('MaTK', $maTK)->lockForUpdate()->first();
            abort_if(!$taiKhoan || $taiKhoan->TrangThai !== 'BI_KHOA', 404);
            $nguoiDung = DB::table('nguoidung')->where('MaND', $taiKhoan->MaND)->first();
            abort_if(!$nguoiDung, 404);
            $maDV = DB::table('donvi')->where('MaDV', $duLieu['MaDV'])->where('TrangThai', 'HOAT_DONG')->value('MaDV');
            $maVT = DB::table('vaitro')->where('TenVaiTro', $duLieu['VaiTro'])->value('MaVT');
            abort_if(!$maDV || !$maVT, 500, 'Thiếu dữ liệu vai trò hoặc đơn vị.');

            DB::table('nhanvien')->updateOrInsert(['MaND' => $nguoiDung->MaND], [
                'ChucVu' => 'Nhân viên', 'TrangThai' => 'HOAT_DONG',
            ]);
            DB::table('thanhviendonvi')->updateOrInsert(
                ['MaND' => $nguoiDung->MaND, 'MaDV' => $maDV, 'TrangThai' => 'HOAT_DONG'],
                ['NgayThamGia' => now()->toDateString()]
            );
            DB::table('gan_vai_tro')->insert([
                'MaTK' => $taiKhoan->MaTK, 'MaVT' => $maVT, 'MaDV' => $maDV, 'NgayGan' => now(),
            ]);
            DB::table('nguoidung')->where('MaND', $nguoiDung->MaND)->update(['TrangThai' => 'HOAT_DONG']);
            DB::table('taikhoan')->where('MaTK', $taiKhoan->MaTK)->update(['TrangThai' => 'HOAT_DONG']);
        });
        return back()->with('success', 'Đã duyệt tài khoản.');
    }

    // Đổi giữa nhân viên và trưởng đơn vị
    public function doiVaiTro(\Illuminate\Http\Request $request, $maTK)
    {
        $this->kiemTraQuanTri();
        $duLieu = $request->validate([
            'MaDV' => 'required|integer',
            'VaiTro' => 'required|in:NHAN_VIEN,QUAN_LY_DON_VI',
        ]);

        DB::transaction(function () use ($maTK, $duLieu) {
            $cacVaiTro = DB::table('vaitro')
                ->whereIn('TenVaiTro', ['NHAN_VIEN', 'QUAN_LY_DON_VI'])
                ->pluck('MaVT', 'TenVaiTro');

            $daXoa = DB::table('gan_vai_tro')
                ->where('MaTK', $maTK)
                ->where('MaDV', $duLieu['MaDV'])
                ->whereIn('MaVT', $cacVaiTro->values())
                ->delete();
            abort_if(!$daXoa, 404);

            DB::table('gan_vai_tro')->insert([
                'MaTK' => $maTK,
                'MaVT' => $cacVaiTro[$duLieu['VaiTro']],
                'MaDV' => $duLieu['MaDV'],
                'NgayGan' => now(),
            ]);
        });

        return back()->with('success', 'Đã đổi vai trò.');
    }

    public function tuChoiNhanVien($maTK)
    {
        $this->kiemTraQuanTri();
        DB::transaction(function () use ($maTK) {
            $taiKhoan = DB::table('taikhoan')->where('MaTK', $maTK)->lockForUpdate()->first();
            abort_if(!$taiKhoan || $taiKhoan->TrangThai !== 'BI_KHOA', 404);
            DB::table('taikhoan')->where('MaTK', $maTK)->update(['TrangThai' => 'NGUNG_HOAT_DONG']);
            DB::table('nguoidung')->where('MaND', $taiKhoan->MaND)->update(['TrangThai' => 'NGUNG_HOAT_DONG']);
        });
        return back()->with('success', 'Đã từ chối yêu cầu đăng ký nhân viên.');
    }
}
