<?php

namespace App\Models\salary_process;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalaryProcessM extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $fillable = [
        'kra_id',
        'name',
        'description',
        'department_id',
        'created_by',
        'updated_by',
    ];
}
