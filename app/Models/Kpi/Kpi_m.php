<?php

namespace App\Models\Kpi;

use App\Models\User;
use App\Models\emp\Emp;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kpi_m extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'emp_id',
        'kpi_period_id',
        'frequency',
        'frequency_value',
        'created_by',
        'updated_by',
    ];

    public function emp()
    {
        return $this->belongsTo(Emp::class, 'emp_id', 'id')
            ->join('v_emp_info', 'emps.id', '=', 'v_emp_info.id');
    }

    public function kpi_period()
    {
        return $this->belongsTo(Kpi_period::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function kpi_ds()
    {
        return $this->hasMany(Kpi_d::class, 'kpi_ms_id', 'id');
    }

    public function kpi_ms()
    {
        return $this->hasMany(Kpi_m::class);
    }

}
