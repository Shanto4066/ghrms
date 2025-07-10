<?php

namespace App\Models\salary_process;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalaryProcessD extends Model
{
    use HasFactory, CreatedUpdatedBy;

    protected $table = 'salary_process_d';

    protected $fillable = [
        'salary_process_m_id',
        'emp_mid',
        'type',
        'payroll_item_id',
        'grade_id',
        'payment_type',
        'bank_name',
        'account_no',
        'amount',
        'status',
        'created_by',
        'updated_by',
    ];

}
