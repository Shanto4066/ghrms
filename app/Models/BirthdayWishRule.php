<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirthdayWishRule extends Model
{
    protected $table = 'birthday_wish_rules';

    protected $fillable = [
        'companies', 'salary_below', 'designation_ids',
        'is_active', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'companies'       => 'array',
        'salary_below'    => 'integer',
        'designation_ids' => 'array',
        'is_active'       => 'boolean',
    ];
}
