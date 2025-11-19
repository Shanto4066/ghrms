<?php

namespace App\Models\Domain;

use App\Models\emp\Emp;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmailAssign extends Model
{
    use CreatedUpdatedBy;
    use HasFactory;

    public function emp()
    {
        return $this->belongsTo(Emp::class,'emp_mid','id');
    }
}
