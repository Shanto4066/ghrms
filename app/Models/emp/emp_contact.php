<?php

namespace App\Models\emp;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class emp_contact extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['emp_mid', 'office_mobile', 'office_email', 'created_by', 'updated_by','office_extension', 'office_phone', 'personal_mobile', 'personal_email', 'home_phone', 'linkedin', 'facebook', 'emergency_name', 'emergency_relation', 'emergency_mobile', 'emergency_phone', 'emergency_email', 'created_by', 'updated_by',
    ];

}
