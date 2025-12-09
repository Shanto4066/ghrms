<?php

namespace App\Models\Confirmation;

use App\Models\emp\Emp;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpConfirmation extends Model
{
    use HasFactory;

    protected $table = 'emp_confirmation';

    protected $fillable = [
        'emp_id',
        'action_type',
        'action_by',
        'action_by_user_id',
        'comments',
        'salary_amount',
        'due_date',
        'status',
        'old_probation_month',
        'old_confirmation_due',
        'confirmation_date'
    ];

    public function employee()
    {
        return $this->belongsTo(Emp::class, 'emp_id', 'id');
    }

    public function actionByUser()
    {
        return $this->belongsTo(User::class, 'action_by_user_id', 'id');
    }
}
