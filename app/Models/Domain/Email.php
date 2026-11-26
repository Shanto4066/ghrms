<?php

namespace App\Models\Domain;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class Email extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['email', 'doamin', 'status', 'email_create_date', 'email_created_by', 'created_by', 'updated_by',
    ];

    public function domain()
    {
        return $this->belongsTo(Domain::class, 'doamin', 'id');
    }

    public function emailAssign()
    {
        return $this->hasMany(EmailAssign::class,'email','id');
    }

}
