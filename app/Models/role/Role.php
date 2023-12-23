<?php

namespace App\Models\role;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['name_en', 'name_bn', 'display_name', 'status'];
}
