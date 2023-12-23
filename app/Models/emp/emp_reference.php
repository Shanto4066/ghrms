<?php

namespace App\Models\emp;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class emp_reference extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;
    protected $fillable = ['emp_mid', 'reference_name', 'organization_name', 'created_by', 'updated_by','designation', 'relation', 'phone', 'mobile', 'email', 'address',
    ];

}
