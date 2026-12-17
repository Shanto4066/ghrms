<?php

namespace App\Models\Kpi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;
class Kpi_period extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'start_date',
        'end_date',
        'status',
        'created_by',
        'updated_by',
    ];

    public function kpi()
    {
        return $this->hasMany(Kpi::class);
    }

    // appraisal er year = active KPI period er end_date er year (calendar year na)
    public static function activeYear(): ?string
    {
        $period = static::where('status', 1)->first();

        return $period ? date('Y', strtotime($period->end_date)) : null;
    }
}
