<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $fillable = [ //fillable là những trường được phép thêm dữ liệu 
        'ticket_code',
        'title',
        'description',
        'category',
        'priority',
        'status',
        'requester_name',
    ];
}
