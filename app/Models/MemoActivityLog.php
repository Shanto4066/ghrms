<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemoActivityLog extends Model
{
    protected $table = 'memo_activity_logs';

    public $timestamps = false;

    protected $fillable = [
        'memo_id',
        'actor_id',
        'action',
        'description',
        'meta',
        'created_at',
    ];

    protected $casts = [
        'meta'       => 'array',
        'created_at' => 'datetime',
    ];

    public function memo()
    {
        return $this->belongsTo(Memo::class, 'memo_id', 'id');
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id', 'id');
    }
}
