<?php

namespace App\Models\Kpi;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\departments;
class Kra extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'kra_name',
        'department_id',
        'status',
        'created_by',
        'updated_by',
    ];

    public function department()
    {
        return $this->belongsTo(departments::class);
    }

    public function kraConfigures()
    {
        return $this->hasMany(KraConfigure::class);
    }
}
