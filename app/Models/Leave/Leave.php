<?php

namespace App\Models\Leave;

use App\Models\Leave\LeaveType;
use App\Traits\CreatedUpdatedBy;
use App\Models\Leave\LeaveApproval;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Leave extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'emp_mid',
        'type',
        'leave_type_id',
        'from_date',
        'to_date',
        'days_count',
        'reason',
        'leave_address',
        'remarks',
        'status',
        'backup_person',
        'is_backup_person_accepted',
        'quarter_declaration',
        'approver',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public function leave_type()
    {
        return $this->belongsTo(LeaveType::class,'leave_type_id','id');
    }


}
