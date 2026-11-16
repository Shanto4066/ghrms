<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirthdayWishLog extends Model
{
    protected $table = 'birthday_wish_logs';

    protected $fillable = ['emp_id', 'wish_date', 'status', 'sent_to', 'error'];

    protected $casts = [
        'wish_date' => 'date',
    ];
}
