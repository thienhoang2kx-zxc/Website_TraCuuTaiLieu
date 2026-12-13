<?php

namespace App\Services;

use Illuminate\Support\Str;

class TimKiem
{
    // Bỏ dấu và đưa về chữ thường: "Quy chế Đào tạo" -> "quy che dao tao"
    public static function boDau(string $chuoi): string
    {
        return trim(preg_replace('/\s+/', ' ', Str::lower(Str::ascii($chuoi))));
    }

    // Trả về mã các hồ sơ có tên gần đúng, tên khớp nhất đứng trước
    public static function theoTen($hoSos, string $tuKhoa): array
    {
        $tu = self::boDau($tuKhoa);
        $ketQua = [];

        if ($tu === '') {
            return [];
        }

        foreach ($hoSos as $hoSo) {
            $ten = self::boDau($hoSo->TenTaiLieu);

            if ($ten === $tu) {
                $diem = 0;
            } elseif (str_starts_with($ten, $tu)) {
                $diem = 1;
            } elseif (str_contains($ten, $tu)) {
                $diem = 2;
            } elseif (Str::containsAll($ten, explode(' ', $tu))) {
                // đủ các từ nhưng khác thứ tự hoặc cách nhau
                $diem = 3;
            } else {
                continue;
            }

            $ketQua[$hoSo->MaHS] = $diem;
        }

        asort($ketQua);

        return array_keys($ketQua);
    }
}
