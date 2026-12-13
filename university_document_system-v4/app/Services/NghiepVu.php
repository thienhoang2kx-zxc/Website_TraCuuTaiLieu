<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NghiepVu
{
    public static function ghiNhatKy($maHS, $maPB, string $hanhDong, string $noiDung): void
    {
        DB::table('nhatkytailieu')->insert([
            'MaTK' => Auth::id(),
            'MaHS' => $maHS,
            'MaPB' => $maPB,
            'HanhDong' => $hanhDong,
            'ThoiDiem' => now(),
            'NoiDung' => $noiDung,
        ]);
    }

    // Còn bản đang hiệu lực thì hồ sơ vẫn hiệu lực (dù có bản mới đang chờ duyệt),
    // không thì lấy theo trạng thái của phiên bản mới nhất
    public static function capNhatTrangThaiHoSo($maHS): void
    {
        $dangHieuLuc = DB::table('phienbantailieu')
            ->where('MaHS', $maHS)
            ->where('TrangThai', 'CO_HIEU_LUC')
            ->exists();

        $trangThai = $dangHieuLuc
            ? 'CO_HIEU_LUC'
            : DB::table('phienbantailieu')
                ->where('MaHS', $maHS)
                ->orderByDesc('SoPhienBan')
                ->value('TrangThai');

        DB::table('hosotailieu')
            ->where('MaHS', $maHS)
            ->update(['TrangThai' => $trangThai]);
    }

    // Lấy phiên bản kèm thông tin hồ sơ và khóa lại, dùng bên trong transaction
    public static function khoaPhienBan($maPB): object
    {
        $phienBan = DB::table('phienbantailieu as pb')
            ->join('hosotailieu as hs', 'pb.MaHS', '=', 'hs.MaHS')
            ->where('pb.MaPB', $maPB)
            ->lockForUpdate()
            ->first(['pb.*', 'hs.MaDV', 'hs.MaNVTao', 'hs.NgayHetHieuLuc']);

        abort_if(!$phienBan, 404);

        return $phienBan;
    }
}
