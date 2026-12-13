<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DanhMucNenSeeder::class,
            GanQuyenVaiTroSeeder::class,
            TaoTaiKhoanQuanTriSeeder::class,
            TaoTaiKhoanDuyetSeeder::class,
            TaoTaiKhoanNguoiDungSeeder::class,
        ]);
    }
}
