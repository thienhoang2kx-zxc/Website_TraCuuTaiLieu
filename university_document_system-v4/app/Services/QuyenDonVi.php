<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuyenDonVi
{
    // Các đơn vị mà tài khoản đang đăng nhập có một trong những quyền cần kiểm tra
    public static function donViCo(string ...$quyen): array
    {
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
        return in_array($maDV, self::donViCo($quyen));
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
