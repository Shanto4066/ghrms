<?php

namespace App\Models\emp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class emp_education extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['emp_mid','degree_name', 'major', 'duration', 'institute_name', 'passing_year', 'result', 'board','files','file_type','created_by','updated_by'];

}
