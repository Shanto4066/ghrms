<?php

namespace App\Models\Kpi;

use App\Models\departments;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KraConfigure extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'kra_id',
        'emp_mid',
        'department_id',
        'created_by',
        'updated_by',
    ];

    public function kra()
    {
        return $this->belongsTo(Kra::class, 'kra_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(departments::class, 'department_id', 'id');
    }
}
