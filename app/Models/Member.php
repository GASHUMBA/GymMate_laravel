<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'dob',
        'gender', 'join_date', 'membership_type', 'expiry_date', 'amount_paid'
    ];
}
