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
}
