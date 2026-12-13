<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;

class NguoiDung extends Model
{
    
    // Tên bảng trong MySQL
    protected $table = 'nguoidung';

    // Khóa chính của bảng
    protected $primaryKey = 'MaND';

    // Khóa chính tự tăng
    public $incrementing = true;

    // Kiểu dữ liệu khóa chính
    protected $keyType = 'int';

    // Bảng không có created_at và updated_at
    public $timestamps = false;

    // Các cột được phép thêm hoặc cập nhật
    protected $fillable = [
        'MaLoaiND',
        'HoTen',
        'TrangThai',
    ];
    public function taiKhoan(): HasOne
{
    return $this->hasOne(
        TaiKhoan::class,
        'MaND',
        'MaND'
    );
}
}
