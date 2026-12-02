<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirthdayWishExclusion extends Model
{
    protected $table = 'birthday_wish_exclusions';

    protected $fillable = ['emp_id', 'reason', 'created_by'];
}
