<?php

namespace App\Models\Salarys;

use App\Models\payroll\Payroll_item;
use App\Models\User;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class service_book_salary_ds extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $table = 'service_book_salary_ds';

    protected $fillable = [
        'salary_mid',
        'company_type',
        'company_id',
        'type',
        'payroll_item_id',
        'status',
        'amount',
        'company_amount',
        'created_by',
        'updated_by',
    ];

    public function salaryMaster()
    {
        return $this->belongsTo(salary_ms::class, 'salary_mid', 'id');
    }

    public function payrollItem()
    {
        return $this->belongsTo(Payroll_item::class, 'payroll_item_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
