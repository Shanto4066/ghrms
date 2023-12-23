<?php

namespace App\Models\grade;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class EmpGrade extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;
    protected $fillable = ['name', 'max_salary', 'min_salary', 'status', 'created_by', 'updated_by'];

}
