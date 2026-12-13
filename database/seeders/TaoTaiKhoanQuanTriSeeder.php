<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class TaoTaiKhoanQuanTriSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy thông tin từ file .env
        $hoTen = env('ADMIN_NAME');
        $tenDangNhap = env('ADMIN_USERNAME');
        $email = env('ADMIN_EMAIL');
        $matKhau = env('ADMIN_PASSWORD');

        if (!$hoTen || !$tenDangNhap || !$email || !$matKhau) {
            throw new RuntimeException(
                'Vui lòng khai báo đầy đủ thông tin ADMIN trong file .env'
            );
        }

        DB::transaction(function () use (
            $hoTen,
            $tenDangNhap,
            $email,
            $matKhau
        ) {

            // 1. Tìm loại người dùng QUAN_TRI
            $loaiND = DB::table('loainguoidung')
                ->where('TenLoaiND', 'QUAN_TRI')
                ->first();

            // 2. Tìm vai trò QUAN_TRI_HE_THONG
            $vaiTro = DB::table('vaitro')
                ->where('TenVaiTro', 'QUAN_TRI_HE_THONG')
                ->first();

            // 3. Tìm đơn vị gốc
            $donVi = DB::table('donvi')
                ->where('LaDonViGoc', 1)
                ->first();

            if (!$loaiND || !$vaiTro || !$donVi) {
                throw new RuntimeException(
                    'Thiếu dữ liệu loại người dùng, vai trò hoặc đơn vị gốc.'
                );
            }

            // 4. Tạo thông tin người dùng
            $nguoiDung = DB::table('nguoidung')
                ->where('HoTen', $hoTen)
                ->first();

            if (!$nguoiDung) {
                $maND = DB::table('nguoidung')->insertGetId([
                    'MaLoaiND' => $loaiND->MaLoaiND,
                    'HoTen' => $hoTen,
                    'TrangThai' => 'HOAT_DONG',
                ]);
            } else {
                $maND = $nguoiDung->MaND;
            }

            // 5. Tạo hồ sơ nhân viên quản trị
            DB::table('nhanvien')->updateOrInsert(
                ['MaND' => $maND],
                [
                    'ChucVu' => 'Quản trị viên hệ thống',
                    'TrangThai' => 'HOAT_DONG',
                ]
            );

            // 6. Tạo tài khoản đăng nhập
            $taiKhoan = DB::table('taikhoan')
                ->where('MaND', $maND)
                ->first();

            if (!$taiKhoan) {
                $maTK = DB::table('taikhoan')->insertGetId([
                    'MaND' => $maND,
                    'TenDangNhap' => $tenDangNhap,
                    'MatKhauHash' => Hash::make($matKhau),
                    'Email' => $email,
                    'TrangThai' => 'HOAT_DONG',
                ]);
            } else {
                $maTK = $taiKhoan->MaTK;

                // Đồng bộ tên đăng nhập và mật khẩu theo cấu hình trong .env
                DB::table('taikhoan')
                    ->where('MaTK', $maTK)
                    ->update([
                        'TenDangNhap' => $tenDangNhap,
                        'MatKhauHash' => Hash::make($matKhau),
                        'Email' => $email,
                        'TrangThai' => 'HOAT_DONG',
                    ]);
            }

            // 7. Thêm thành viên vào đơn vị gốc nếu chưa có
            $laThanhVien = DB::table('thanhviendonvi')
                ->where('MaND', $maND)
                ->where('MaDV', $donVi->MaDV)
                ->where('TrangThai', 'HOAT_DONG')
                ->exists();

            if (!$laThanhVien) {
                DB::table('thanhviendonvi')->insert([
                    'MaND' => $maND,
                    'MaDV' => $donVi->MaDV,
                    'NgayThamGia' => now()->toDateString(),
                    'TrangThai' => 'HOAT_DONG',
                ]);
            }

            // 8. Gán vai trò quản trị tại đơn vị gốc
            $daGanVaiTro = DB::table('gan_vai_tro')
                ->where('MaTK', $maTK)
                ->where('MaVT', $vaiTro->MaVT)
                ->where('MaDV', $donVi->MaDV)
                ->whereNull('NgayHetHan')
                ->exists();

            if (!$daGanVaiTro) {
                DB::table('gan_vai_tro')->insert([
                    'MaTK' => $maTK,
                    'MaVT' => $vaiTro->MaVT,
                    'MaDV' => $donVi->MaDV,
                    'NgayGan' => now(),
                ]);
            }
        });
    }
}
