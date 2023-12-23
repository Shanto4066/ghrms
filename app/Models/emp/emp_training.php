<?php

namespace App\Models\emp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;
class emp_training extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['emp_mid','traning_name','certificates','start_date','institute_name','result','end_date','created_by','updated_by','location','duration','effectiveness'];

}
