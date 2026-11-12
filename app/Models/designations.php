<?php

namespace App\Models;

use App\Traits\HasRoleVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class designations extends Model
{
    use HasFactory;
    use HasRoleVisibility;

    protected $table = 'designations';

    protected $fillable = ['desig_name', 'desig_name_bn', 'jd', 'created_by', 'roles'];

    protected $casts = [
        'roles' => 'array',
    ];
}
