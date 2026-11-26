<?php

namespace App\Models\emp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Transfer\EmpTransfer;

class EmpHistory extends Model
{
    use HasFactory;

    protected $table = 'emp_history';

    protected $fillable = [
        'emp_id',
        'event_type',
        'title',
        'reason',
        'effective_date',
        'performed_by_user_id',
        'transfer_id',
        'changes',
    ];

    protected $casts = [
        'changes'        => 'array',
        'effective_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Emp::class, 'emp_id', 'id');
    }

    public function performer()
    {
        return $this->belongsTo(User::class, 'performed_by_user_id', 'id');
    }

    public function transfer()
    {
        return $this->belongsTo(EmpTransfer::class, 'transfer_id', 'id');
    }
}
