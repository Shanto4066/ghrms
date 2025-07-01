<?php

namespace App\Models\Kpi;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KpiPerformance extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'kpi_assign_id',
        'frequency_value',
        'own_assessment',
        'lm_assessment',
        'own_comment',
        'lm_comment',
        'created_by',
        'updated_by',
    ];

    public function kpiAssign()
    {
        return $this->belongsTo(KpiAssign::class, 'kpi_assign_id', 'id');
    }
}
