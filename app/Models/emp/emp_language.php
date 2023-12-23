<?php

namespace App\Models\emp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class emp_language extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['emp_mid','language_name','proficiency','created_by','updated_by'];

}
