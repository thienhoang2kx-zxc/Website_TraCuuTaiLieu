<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HoSoTaiLieu extends Model
{
    protected $table = 'hosotailieu';
    protected $primaryKey = 'MaHS';
    public $timestamps = false;

    protected $fillable = [
        'MaDM',
        'MaDV',
        'MaNVTao',
        'TenTaiLieu',
        'LoaiTaiLieu',
        'MoTa',
        'NgayBatDauHieuLuc',
        'NgayHetHieuLuc',
        'TrangThai',
        'MucTruyCap',
    ];

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(
            DanhMuc::class,
            'MaDM',
            'MaDM'
        );
    }

    public function phienBans()
    {
        return $this->hasMany(
            PhienBanTaiLieu::class,
            'MaHS',
            'MaHS'
        )->orderByDesc('SoPhienBan');
    }
}

