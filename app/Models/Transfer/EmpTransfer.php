<?php

namespace App\Models\Transfer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\emp\Emp;
use App\Models\User;

class EmpTransfer extends Model
{
    use HasFactory;

    protected $table = 'emp_transfers';
    protected $fillable = [
        'emp_id',
        'effective_date',
        'action_date',
        'status',
        'created_by_user_id',
    ];
    public function employee()
    {
        return $this->belongsTo(Emp::class, 'emp_id', 'id');
    }
    public function details()
    {
        return $this->hasMany(EmpTransferDetail::class, 'emp_transfer_id', 'id');
    }
    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'id');
    }
}
