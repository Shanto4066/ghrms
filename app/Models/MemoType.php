<?php

namespace App\Models;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Model;

class MemoType extends Model
{
    use CreatedUpdatedBy;

    protected $table = 'memo_types';

    protected $fillable = [
        'type_name',
        'type_name_bn',
        'linked_to_service_book',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'linked_to_service_book' => 'boolean',
        'status'                 => 'boolean',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
