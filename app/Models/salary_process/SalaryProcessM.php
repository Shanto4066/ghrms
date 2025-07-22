<?php

namespace App\Models\salary_process;

use App\Models\User;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;

use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\company\company_brand_levels;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalaryProcessM extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $table = 'salary_process_m';

    protected $fillable = [
        'process_date',
        'company_type',
        'company_id',
        'process_type',
        'bonus_type',
        'status',
        'created_by',
        'updated_by',
    ];

    public function company($company_type)
    {
        if($company_type == 'BU'){
            return $this->belongsTo(company_bu_levels::class, 'company_id', 'id');
        }else if($company_type == 'SBU'){
            return $this->belongsTo(company_sbu_levels::class, 'company_id', 'id');
        }else if($company_type == 'BO'){
            return $this->belongsTo(company_brand_levels::class, 'company_id', 'id');
        }
    }

    public function CreatedBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function UpdatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    //has many
    public function salaryProcessD()
    {
        return $this->hasMany(SalaryProcessD::class, 'salary_process_m_id', 'id');
    }


}
