<?php

namespace App\Models;

use App\Models\emp\Emp;
use Illuminate\Database\Eloquent\Model;

class MemoRecipient extends Model
{
    protected $table = 'memo_recipients';

    protected $fillable = [
        'memo_id',
        'emp_mid',
        'status',
        'delivery_channel',
        'delivered_at',
        'acknowledged_at',
        'acknowledgement_type',
        'reply_text',
        'replied_at',
    ];

    protected $casts = [
        'delivered_at'    => 'datetime',
        'acknowledged_at' => 'datetime',
        'replied_at'      => 'datetime',
    ];

    public function memo()
    {
        return $this->belongsTo(Memo::class, 'memo_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Emp::class, 'emp_mid', 'id');
    }
}
