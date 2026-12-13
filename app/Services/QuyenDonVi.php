<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuyenDonVi
{
    // Các đơn vị mà tài khoản đang đăng nhập có một trong những quyền cần kiểm tra
    public static function laQuanTri(): bool
    {
        if (!Auth::check()) return false;
        return DB::table('gan_vai_tro as g')
            ->join('vaitro as v', 'g.MaVT', '=', 'v.MaVT')
            ->where('g.MaTK', Auth::id())
            ->where('v.TenVaiTro', 'QUAN_TRI_HE_THONG')
            ->where('g.NgayGan', '<=', now())
            ->where(fn ($q) => $q->whereNull('g.NgayHetHan')->orWhere('g.NgayHetHan', '>', now()))
            ->exists();
    }

    public static function donViCo(string ...$quyen): array
    {
        if (self::laQuanTri()) {
            return DB::table('donvi')->where('TrangThai', 'HOAT_DONG')->pluck('MaDV')->all();
        }

        return DB::table('gan_vai_tro as g')
            ->join('vaitro_quyen as vq', 'g.MaVT', '=', 'vq.MaVT')
            ->join('quyentruycap as q', 'vq.MaQuyen', '=', 'q.MaQuyen')
            ->where('g.MaTK', Auth::id())
            ->whereIn('q.LoaiQuyen', $quyen)
            ->where('g.NgayGan', '<=', now())
            ->where(function ($query) {
                $query->whereNull('g.NgayHetHan')
                    ->orWhere('g.NgayHetHan', '>', now());
            })
            ->distinct()
            ->pluck('g.MaDV')
            ->all();
    }

    public static function co(string $quyen, $maDV): bool
    {
        return self::laQuanTri() || in_array($maDV, self::donViCo($quyen));
    }

    // Đơn vị có trưởng đơn vị nào khác (ngoài những nhân viên này) để duyệt không
    public static function coTruongDonVi($maDV, array $loaiTru): bool
    {
        return DB::table('gan_vai_tro as g')
            ->join('vaitro as v', 'g.MaVT', '=', 'v.MaVT')
            ->join('taikhoan as tk', 'g.MaTK', '=', 'tk.MaTK')
            ->join('nhanvien as nv', 'tk.MaND', '=', 'nv.MaND')
            ->where('v.TenVaiTro', 'QUAN_LY_DON_VI')
            ->where('g.MaDV', $maDV)
            ->where('tk.TrangThai', 'HOAT_DONG')
            ->where('nv.TrangThai', 'HOAT_DONG')
            ->whereNotIn('nv.MaNV', $loaiTru)
            ->where(fn ($q) => $q->whereNull('g.NgayHetHan')->orWhere('g.NgayHetHan', '>', now()))
            ->exists();
    }

    public static function maNhanVien(): int
    {
        $maNV = DB::table('nhanvien')
            ->where('MaND', Auth::user()->MaND)
            ->where('TrangThai', 'HOAT_DONG')
            ->value('MaNV');

        abort_if(!$maNV, 403, 'Tài khoản chưa có hồ sơ nhân viên hoạt động.');

        return $maNV;
    }
}
