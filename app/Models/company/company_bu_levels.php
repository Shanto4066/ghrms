<?php

namespace App\Models\company;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class company_bu_levels extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = [
        'id',
        'bu_name',
        'bu_name_bn',
        'bu_owner_name',
        'bu_owner_name_bn',
        'bu_code',
        'bu_business_type',
        'bu_establishment',
        'bu_phone',
        'bu_email',
        'bu_contact_name',
        'bu_contact_designation',
        'bu_contact_mobile',
        'bu_contact_email',
        'bu_full_address',
        'bu_full_address_bn',
        'bu_logo_path',
        'bu_multi_org',
        'status'
    ];
}
