<?php

namespace App\Models\emp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class emp_education extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = [
        'emp_mid',
        'degree_name',
        'degree_name_bn',
        'major',
        'major_bn',
        'duration',
        'institute_name',
        'institute_name_bn',
        'passing_year',
        'result',
        'board',
        'board_bn',
        'files',
        'file_type',
        'created_by',
        'updated_by',
    ];

}
