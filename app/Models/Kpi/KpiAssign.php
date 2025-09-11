<?php
namespace App\Models\Kpi;

use App\Models\emp\v_emp_info;
use App\Models\User;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KpiAssign extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'kpi_id',
        'emp_id',
        'period_id',
        'status',
        'frequency',
        'weight',
        'measure_by',
        'target',
        'frequency_measurement',
        'kpi_percent',
        'achive_weight',
        'created_by',
        'updated_by',
    ];

    public function kpi()
    {
        return $this->belongsTo(Kpi::class);
    }

    public function kra()
    {
        return $this->belongsTo(Kpi::class, 'kpi_id', 'id');
    }

    public function kpi_period()
    {
        return $this->belongsTo(Kpi_period::class, 'period_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function emp()
    {
        return $this->belongsTo(v_emp_info::class, 'emp_id', 'id');
    }

    public function performance()
    {
        return $this->belongsTo(KpiPerformance::class, 'id', 'kpi_assign_id');
    }

    public function performances()
    {
        // dd($this);
        $data = KpiPerformance::where('kpi_assign_id', $this->id)->get()->count();

        return $data;
        // return $this->hasMany(KpiPerformance::class, 'kpi_assign_id', 'id');
    }
    public function performancesall()
    {
        return $this->hasMany(KpiPerformance::class, 'kpi_assign_id', 'id');
    }

}
