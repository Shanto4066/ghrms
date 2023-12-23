<?php

namespace App\Models\Leave;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Leave\LeaveType;
use App\Models\Leave\LeaveApproval;

class Leave extends Model
{
    use HasFactory;

    public function leave_type()
    {
        return $this->belongsTo(LeaveType::class,'leave_type_id','id');
    }


}
