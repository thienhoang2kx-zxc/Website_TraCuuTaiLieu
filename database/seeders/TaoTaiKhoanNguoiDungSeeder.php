<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

// Tài khoản người dùng thường, chỉ tra cứu và tải tài liệu
class TaoTaiKhoanNguoiDungSeeder extends Seeder
{
    public function run(): void
    {
        $ten = env('MEMBER_USERNAME');
        $matKhau = env('MEMBER_PASSWORD');

        if (!$ten || !$matKhau) {
            throw new RuntimeException('Vui lòng khai báo MEMBER_USERNAME và MEMBER_PASSWORD trong .env');
        }

        if (DB::table('taikhoan')->where('TenDangNhap', $ten)->exists()) {
            return;
        }

        DB::transaction(function () use ($ten, $matKhau) {
            $maDV = DB::table('donvi')->where('LaDonViGoc', 1)->value('MaDV');
            $maND = DB::table('nguoidung')->insertGetId([
                'MaLoaiND' => DB::table('loainguoidung')->where('TenLoaiND', 'SINH_VIEN')->value('MaLoaiND'),
                'HoTen' => 'Sinh viên',
            ]);
            DB::table('thanhviendonvi')->insert(['MaND' => $maND, 'MaDV' => $maDV]);

            $maTK = DB::table('taikhoan')->insertGetId([
                'MaND' => $maND,
                'TenDangNhap' => $ten,
                'MatKhauHash' => Hash::make($matKhau),
                'Email' => $ten . '@example.com',
            ]);
            DB::table('gan_vai_tro')->insert([
                'MaTK' => $maTK,
                'MaVT' => DB::table('vaitro')->where('TenVaiTro', 'NGUOI_DUNG')->value('MaVT'),
                'MaDV' => $maDV,
                'NgayGan' => now(),
            ]);
        });
    }
}
