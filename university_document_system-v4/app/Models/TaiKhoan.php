<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaiKhoan extends Authenticatable
{
    // Bảng tài khoản trong database
    protected $table = 'taikhoan';

    // Khóa chính
    protected $primaryKey = 'MaTK';

    public $incrementing = true;
    protected $keyType = 'int';

    // Bảng không sử dụng created_at, updated_at
    public $timestamps = false;

    // Không hiển thị mật khẩu khi chuyển dữ liệu
    protected $hidden = [
        'MatKhauHash',
    ];

    protected $fillable = [
        'MaND',
        'TenDangNhap',
        'MatKhauHash',
        'Email',
        'TrangThai',
    ];

    // Cho Laravel biết cột chứa mật khẩu đã mã hóa
    public function getAuthPassword()
    {
        return $this->MatKhauHash;
    }

    // Tài khoản thuộc về một người dùng
    public function nguoiDung(): BelongsTo
    {
        return $this->belongsTo(
            NguoiDung::class,
            'MaND',
            'MaND'
        );
    }
}
