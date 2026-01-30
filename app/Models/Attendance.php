<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'check_in_time',
        'check_in_signature',
        'check_out_time',
        'check_out_signature',
        'status',
        'permission_type',
        'permission_description',
        'permission_proof',
        'permission_status',
        'manual_request_status',
        'manual_check_in',
        'manual_check_out',
        'manual_reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
