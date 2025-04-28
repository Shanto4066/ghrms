<?php

namespace App\Models\Kpi;

use App\Models\User;
use App\Models\emp\Emp;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Kpi extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'name',
        'emp_id',
        'kpi_period_id',
        'kra_id',
        'frequency',
        'weight',
        'target',
        'achieved',
        'status',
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

    public function kra()
    {
        return $this->belongsTo(Kra::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
