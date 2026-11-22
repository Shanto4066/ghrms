<?php

namespace App\Models\company;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class company_sbu_levels extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = [
        'id',
        'bu_id',
        'sbu_name',
        'sbu_name_bn',
        'sbu_owner_name',
        'sbu_owner_name_bn',
        'sbu_code',
        'sbu_business_type',
        'sbu_establishment',
        'sbu_phone',
        'sbu_email',
        'sbu_contact_name',
        'sbu_contact_designation',
        'sbu_contact_mobile',
        'sbu_contact_email',
        'sbu_full_address',
        'sbu_full_address_bn',
        'sbu_logo_path',
        'sbu_multi_org',
        'status'
    ];
}
