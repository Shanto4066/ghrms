<?php

namespace App\Models\Branch;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;
class Branch extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['status', 'branch_name', 'branch_phone', 'branch_email', 'branch_contact_name', 'branch_contact_designation',
    'branch_contact_phone', 'branch_contact_email', 'branch_address', 'branch_district', 'branch_post_code', 'branch_post_country', 'created_by', 'updated_by'];
}
