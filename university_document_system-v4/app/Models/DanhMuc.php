<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DanhMuc extends Model
{
    protected $table = 'danhmuc';
    protected $primaryKey = 'MaDM';
    public $timestamps = false;

    protected $fillable = [
        'TenDM',
        'MoTa',
        'TrangThai',
    ];

    public function hoSoTaiLieu(): HasMany
    {
        return $this->hasMany(
            HoSoTaiLieu::class,
            'MaDM',
            'MaDM'
        );
    }
}
