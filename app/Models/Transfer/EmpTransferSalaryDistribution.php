<?php

namespace App\Models\Transfer;

use Illuminate\Database\Eloquent\Model;

class EmpTransferSalaryDistribution extends Model
{
    protected $table = 'emp_transfer_salary_distributions';
    protected $fillable = [
        'emp_transfer_id',
        'company_type',
        'company_id',
        'payment_type',
        'bank_name',
        'account_no',
        'company_amount',
        'type',
        'payroll_item_id',
        'amount',
    ];

    public function transfer()
    {
        return $this->belongsTo(EmpTransfer::class, 'emp_transfer_id', 'id');
    }
}
