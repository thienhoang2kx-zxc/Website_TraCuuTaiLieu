<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhieuKiemDuyet extends Model
{
    protected $table = 'phieukiemduyet';

    protected $primaryKey = 'MaPhieuKD';

    public $timestamps = false;

    protected $fillable = [
        'MaPB',
        'MaNVLap',
        'MaNVDuyet',
        'TrangThai',
        'NoiDungXuLy',
        'NgayLap',
        'NgayXuLy',
    ];

    protected $casts = [
        'NgayLap' => 'datetime',
        'NgayXuLy' => 'datetime',
    ];

    public function phienBan(): BelongsTo
    {
        return $this->belongsTo(
            PhienBanTaiLieu::class,
            'MaPB',
            'MaPB'
        );
    }
}
