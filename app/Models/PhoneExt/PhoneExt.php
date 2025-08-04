<?php

namespace App\Models\PhoneExt;

use App\Models\User;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\company\company_brand_levels;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PhoneExt extends Model
{
    use HasFactory;

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by','id');
    }

    public function bu()
    {
        return $this->belongsTo(company_bu_levels::class, 'subscription_company', 'id');
    }
    public function sbu()
    {
        return $this->belongsTo(company_sbu_levels::class, 'subscription_company', 'id');
    }
    public function bo()
    {
        return $this->belongsTo(company_brand_levels::class, 'subscription_company', 'id');
    }
}
