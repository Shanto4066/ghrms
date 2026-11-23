<?php

namespace App\Models\company;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class company_brand_levels extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = [
        'id',
        'sbu_id',
        'brand_name',
        'brand_name_bn',
        'brand_owner_name',
        'brand_owner_name_bn',
        'brand_code',
        'brand_business_type',
        'brand_establishment',
        'brand_phone',
        'brand_email',
        'brand_contact_name',
        'brand_contact_designation',
        'brand_contact_mobile',
        'brand_contact_email',
        'brand_full_address',
        'brand_full_address_bn',
        'brand_logo_path',
        'status'
    ];
}
