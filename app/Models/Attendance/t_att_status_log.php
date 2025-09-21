<?php

namespace App\Models\Attendance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class t_att_status_log extends Model
{
    use HasFactory;
    protected $table = 't_att_status_log';

    protected $fillable = [
        'att_date',
        'machine_id',
        'intime',
        'outtime',
        'status',
        'emp_mid',
        'late_reason',
        'approval_note',
        'src',
        'shift_id',
        'approver_id',
        'created_by',
        'updated_by'
    ];
}
