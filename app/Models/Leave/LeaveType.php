<?php

namespace App\Models\Leave;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = [
        'leave_name',
        'leave_name_bn',
        'number_of_days',
        'short_code',
        'emp_type',
        'maximum_days_for_carry_fwd',
        'how_many_months',
        'carry_forward',
        'gender_specification',
        'status',
        'created_by',
        'updated_by',
        'max_days_apply',
        'responsible_person',
        'exclude_leave_days',
    ];

}
