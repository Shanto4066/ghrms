<?php

namespace App\Models\payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\company\company_brand_levels;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Traits\CreatedUpdatedBy;

class Payroll_master extends Model
{
    use CreatedUpdatedBy;

    use HasFactory;
    protected $fillable = ['status'];

    public function buCompany()
    {
        return $this->belongsTo(company_bu_levels::class, 'company_id', 'id');
    }

    public function sbuCompany()
    {
        return $this->belongsTo(company_sbu_levels::class, 'company_id', 'id');
    }

    public function brandCompany()
    {
        return $this->belongsTo(company_brand_levels::class, 'company_id', 'id');
    }

    public function payrole_details()
    {
        return $this->hasMany(Payroll_details::class,'payroll_master_id','id')->groupBy('payroll_item_id');
    }
}
