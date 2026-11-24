<?php

namespace App\Models\Policy;

use App\Models\emp\Emp;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PolicyAcknowledgement extends Model
{
    protected $table = 'policy_acknowledgements';

    protected $fillable = [
        'policy_id', 'emp_id', 'user_id', 'method', 'acknowledged_by',
        'acknowledged_at', 'remarks', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'acknowledged_at' => 'datetime',
    ];

    public function policy()
    {
        return $this->belongsTo(Policy::class, 'policy_id');
    }

    public function employee()
    {
        return $this->belongsTo(Emp::class, 'emp_id');
    }

    public function acknowledgedBy()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }
}
