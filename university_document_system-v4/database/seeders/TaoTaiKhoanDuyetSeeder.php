<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

// Tài khoản thứ hai để duyệt, vì người tạo hồ sơ không được tự duyệt
class TaoTaiKhoanDuyetSeeder extends Seeder
{
    public function run(): void
    {
        $tenDangNhap = env('REVIEWER_USERNAME');
        $matKhau = env('REVIEWER_PASSWORD');

        if (!$tenDangNhap || !$matKhau) {
            throw new RuntimeException('Vui lòng khai báo REVIEWER_USERNAME và REVIEWER_PASSWORD trong .env');
        }

        if (DB::table('taikhoan')->where('TenDangNhap', $tenDangNhap)->exists()) {
            return;
        }

        DB::transaction(function () use ($tenDangNhap, $matKhau) {
            $maDV = DB::table('donvi')->where('LaDonViGoc', 1)->value('MaDV');

            $maND = DB::table('nguoidung')->insertGetId([
                'MaLoaiND' => DB::table('loainguoidung')->where('TenLoaiND', 'NHAN_VIEN')->value('MaLoaiND'),
                'HoTen' => 'Người kiểm duyệt',
            ]);

            DB::table('nhanvien')->insert(['MaND' => $maND, 'ChucVu' => 'Quản lý đơn vị']);
            DB::table('thanhviendonvi')->insert(['MaND' => $maND, 'MaDV' => $maDV]);

            $maTK = DB::table('taikhoan')->insertGetId([
                'MaND' => $maND,
                'TenDangNhap' => $tenDangNhap,
                'MatKhauHash' => Hash::make($matKhau),
                'Email' => $tenDangNhap . '@example.com',
            ]);

            DB::table('gan_vai_tro')->insert([
                'MaTK' => $maTK,
                'MaVT' => DB::table('vaitro')->where('TenVaiTro', 'QUAN_LY_DON_VI')->value('MaVT'),
                'MaDV' => $maDV,
                'NgayGan' => now(),
            ]);
        });
    }
}
