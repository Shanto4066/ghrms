<?php

namespace App\Models\salary_process;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\emp\v_emp_info;
use App\Models\payroll\Payroll_item;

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

    public function salaryProcessM()
    {
        return $this->belongsTo(SalaryProcessM::class, 'salary_process_m_id', 'id');
    }

    //emp name from v_imp_info
    public function empName()
    {
        return $this->belongsTo(v_emp_info::class, 'emp_mid', 'id');
    }

    //payroll item name from payroll_items
    public function payrollItem()
    {
        return $this->belongsTo(Payroll_item::class, 'payroll_item_id', 'id');
    }

    //type
    public function type($type)
    {
        if($type == 1){
            return 'Salary';
        }else if($type == 2){
            return 'Allowance';
        }else if($type == 3){
            return 'Deduction';
        }
    }

}
