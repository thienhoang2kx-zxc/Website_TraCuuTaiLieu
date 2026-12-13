<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhMucNenSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo các loại người dùng
        $loaiNguoiDung = [
            'SINH_VIEN' => 'Người dùng là sinh viên',
            'GIANG_VIEN' => 'Người dùng là giảng viên',
            'NHAN_VIEN' => 'Người dùng là nhân viên',
            'QUAN_TRI' => 'Người dùng thuộc nhóm quản trị',
        ];

        foreach ($loaiNguoiDung as $ten => $moTa) {
            DB::table('loainguoidung')->updateOrInsert(
                ['TenLoaiND' => $ten],
                ['MoTa' => $moTa]
            );
        }

        // 2. Tạo các vai trò
        $vaiTro = [
            'QUAN_TRI_HE_THONG' => 'Quản trị và cấu hình hệ thống',
            'QUAN_LY_DON_VI' => 'Quản lý hoạt động tài liệu của đơn vị',
            'NHAN_VIEN' => 'Nhân viên soạn và gửi tài liệu',
            'NGUOI_DUNG' => 'Người dùng thông thường',
        ];

        foreach ($vaiTro as $ten => $moTa) {
            DB::table('vaitro')->updateOrInsert(
                ['TenVaiTro' => $ten],
                ['MoTa' => $moTa]
            );
        }

        // 3. Tạo danh mục quyền truy cập
        $quyen = [
            'XEM' => 'Xem tài liệu',
            'TAI_XUONG' => 'Tải xuống tài liệu',
            'HOI_AI' => 'Đặt câu hỏi cho AI',
            'CHINH_SUA' => 'Chỉnh sửa nội dung tài liệu',
            'KIEM_DUYET' => 'Kiểm duyệt tài liệu',
        ];

        foreach ($quyen as $ten => $moTa) {
            DB::table('quyentruycap')->updateOrInsert(
                ['LoaiQuyen' => $ten],
                ['MoTa' => $moTa]
            );
        }
    }
}
