<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TepTaiLieu extends Model
{
    protected $table = 'teptailieu';
    protected $primaryKey = 'MaTep';
    public $timestamps = false;

    protected $fillable = [
        'MaPB',
        'TenTep',
        'DinhDang',
        'DungLuongByte',
        'DuongDanLuuTru',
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
