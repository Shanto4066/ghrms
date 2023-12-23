<?php

namespace App\Models\holidays;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class holidays extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['id', 'name', 'date', 'created_by'];

    function createdBy()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
}
