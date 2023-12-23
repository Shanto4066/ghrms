<?php

namespace App\Models\emp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class emp_employment extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['emp_mid','salary','employer_name','join_date','left_date','designation','created_by','updated_by','cause_of_leave','company_address','duration','attachments'];

}



