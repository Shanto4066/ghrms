<?php

namespace App\Models;

use App\Traits\CreatedUpdatedBy;
use App\Traits\HasRoleVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class departments extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;
    use HasRoleVisibility;

    protected $table = 'departments';

    protected $fillable = ['depart_name', 'depart_status', 'created_by', 'updated_by', 'roles'];

    protected $casts = [
        'roles' => 'array',
    ];

    function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
