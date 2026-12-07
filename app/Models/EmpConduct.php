<?php

namespace App\Models;

use App\Models\emp\Emp;
use Illuminate\Database\Eloquent\Model;

class EmpConduct extends Model
{
    protected $table = 'emp_conducts';

    protected $fillable = [
        'emp_id',
        'conduct_date',
        'conduct_note',
        'conduct_note_bn',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'conduct_date' => 'date:Y-m-d',
    ];

    public function employee()
    {
        return $this->belongsTo(Emp::class, 'emp_id', 'id');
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
