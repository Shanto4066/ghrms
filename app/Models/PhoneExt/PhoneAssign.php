<?php

namespace App\Models\PhoneExt;

use App\Models\User;
use App\Models\emp\Emp;
use App\Models\Branch\Branch;
use App\Models\emp\v_emp_info;
use App\Models\PhoneExt\PhoneExt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PhoneAssign extends Model
{
    use HasFactory;

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function emp()
    {
        return $this->belongsTo(v_emp_info::class, 'emp_id', 'id');
    }
    public function assignby()
    {
        return $this->belongsTo(Emp::class, 'phone_assigned_by', 'id');
    }

    public function phoneExt()
    {
        return $this->belongsTo(PhoneExt::class, 'phone_exts_id', 'id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'location', 'id');
    }
}
