<?php

namespace App\Models\Kpi;

use App\Models\User;
use App\Models\emp\Emp;
use App\Models\emp\v_emp_info;
use App\Models\departments;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kpi extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'kra_id',
        'name',
        'description',
        'department_id',
        'created_by',
        'updated_by',
    ];

    public function kra()
    {
        return $this->belongsTo(Kra::class,'kra_id','id');
    }

    public function department()
    {
        return $this->belongsTo(departments::class,'department_id','id');
    }

    public function assignments()
    {
        return $this->hasMany(KpiAssign::class);
    }

    //Created by
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by','id');
    }

    public function createdByEmp()
    {
        return $this->belongsTo(User::class, 'created_by','emp_id');
    }

    //Updated by
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by','id');
    }



}
