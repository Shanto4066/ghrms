<?php

namespace App\Models;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;

class MemoTemplate extends Model
{
    use CreatedUpdatedBy;

    protected $table = 'memo_templates';

    protected $fillable = [
        'memo_type_id',
        'name',
        'subject',
        'body',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function memoType()
    {
        return $this->belongsTo(MemoType::class, 'memo_type_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
