<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GanQuyenVaiTroSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy danh sách vai trò từ database
        $vaiTro = DB::table('vaitro')
            ->pluck('MaVT', 'TenVaiTro');

        // Lấy danh sách quyền từ database
        $quyen = DB::table('quyentruycap')
            ->pluck('MaQuyen', 'LoaiQuyen');

        // Khai báo quyền tương ứng với từng vai trò
        $phanQuyen = [
            'NGUOI_DUNG' => [
                'XEM',
                'TAI_XUONG',
                'HOI_AI',
            ],

            'NHAN_VIEN' => [
                'XEM',
                'TAI_XUONG',
                'HOI_AI',
                'CHINH_SUA',
            ],

            'QUAN_LY_DON_VI' => [
                'XEM',
                'TAI_XUONG',
                'HOI_AI',
                'CHINH_SUA',
                'KIEM_DUYET',
            ],

            'QUAN_TRI_HE_THONG' => [
                'XEM', 'TAI_XUONG', 'HOI_AI', 'CHINH_SUA', 'KIEM_DUYET',
            ],
        ];

        // Gán quyền vào bảng trung gian
        DB::transaction(function () use ($phanQuyen, $vaiTro, $quyen) {

            foreach ($phanQuyen as $tenVaiTro => $danhSachQuyen) {

                foreach ($danhSachQuyen as $tenQuyen) {

                    DB::table('vaitro_quyen')->updateOrInsert(
                        [
                            'MaVT' => $vaiTro[$tenVaiTro],
                            'MaQuyen' => $quyen[$tenQuyen],
                        ],
                        []
                    );
                }
            }
        });
    }
}
