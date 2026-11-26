<?php

namespace App\Models\Salarys;

use App\Models\User;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class salary_ms extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;


    protected $table = 'salary_ms';

    protected $fillable = ['emp_mid', 'emp_code', 'full_name', 'designation_id', 'entry_type', 'gross_salary', 'status', 'effective_from', 'created_by', 'updated_by'];

    function createdBy()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }

}
