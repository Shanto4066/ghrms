<?php

namespace App\Models\LeaveEntitlement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;
use App\Models\emp\Emp;
use App\Models\Leave\LeaveType;

class LeaveEntitlement extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['emp_mid','leave_type_id','from_date','to_date','allocation'];


    public function emplaoyeeDetail()
    {
        return $this->belongsTo(Emp::class, 'emp_mid', 'id');
    }

    public function leave_type()
    {
        return $this->belongsTo(LeaveType::class,'leave_type_id','id');
    }

}
