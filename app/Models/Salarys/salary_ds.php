<?php

namespace App\Models\Salarys;

use App\Models\User;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class salary_ds extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $table = 'salary_ds';

    protected $fillable = ['salary_mid', 'emp_mid', 'company_type', 'company_id', 'payment_type', 'bank_name', 'account_no', 'item_type', 'item_name', 'effective_from', 'status', 'amount', 'created_by','updated_by'];

    function createdBy()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
}
