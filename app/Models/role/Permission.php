<?php

namespace App\Models\role;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class Permission extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['name_en', 'name_bn','module_id','section_id','status','created_at','updated_by'];

}
