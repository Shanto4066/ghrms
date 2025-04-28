<?php

namespace App\Models\Kpi;

use App\Models\User;
use App\Models\emp\Emp;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kpi_d extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'kpi_ms_id',
        'name',
        'kra_id',
        'weight',
        'target',
        'achieved',
        'status',
        'action_emp_id',
        'created_by',
        'updated_by',
    ];

    public function kpi_m()
    {
        return $this->belongsTo(Kpi_m::class);
    }

    public function kra()
    {
        return $this->belongsTo(Kra::class);
    }

    public function action_emp()
    {
        return $this->belongsTo(Emp::class, 'action_emp_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

}
