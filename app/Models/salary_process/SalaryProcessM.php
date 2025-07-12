<?php

namespace App\Models\salary_process;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalaryProcessM extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $table = 'salary_process_m';

    protected $fillable = [
        'process_date',
        'company_type',
        'company_id',
        'process_type',
        'bonus_type',
        'status',
        'created_by',
        'updated_by',
    ];
}
