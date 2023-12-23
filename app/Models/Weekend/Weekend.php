<?php

namespace App\Models\Weekend;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use App\Models\company\company_brand_levels;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\User;

use App\Traits\CreatedUpdatedBy;
class Weekend extends Model
{
    use HasFactory;

    use CreatedUpdatedBy;
    protected $fillable = ['status', 'created_by', 'updated_by'];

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

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
