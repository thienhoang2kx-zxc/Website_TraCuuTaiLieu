<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhienBanTaiLieu extends Model
{
    protected $table = 'phienbantailieu';
    protected $primaryKey = 'MaPB';
    public $timestamps = false;

    protected $fillable = [
        'MaHS',
        'MaNVTaiLen',
        'SoPhienBan',
        'MoTaThayDoi',
        'NgayPhatHanh',
        'TrangThai',
        'TrangThaiLapChiMuc',
        'LoiLapChiMuc',
    ];

    public function hoSo(): BelongsTo
    {
        return $this->belongsTo(
            HoSoTaiLieu::class,
            'MaHS',
            'MaHS'
        );
    }

    public function tepTaiLieus(): HasMany
    {
        return $this->hasMany(
            TepTaiLieu::class,
            'MaPB',
            'MaPB'
        );
    }

    public function phieuKiemDuyets(): HasMany
    {
        return $this->hasMany(PhieuKiemDuyet::class, 'MaPB', 'MaPB')
            ->orderByDesc('MaPhieuKD');
    }
}
