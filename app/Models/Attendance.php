<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'date',
        'check_in',
        'check_out',
        'status',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
