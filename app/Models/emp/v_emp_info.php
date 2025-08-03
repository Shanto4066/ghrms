<?php

namespace App\Models\emp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class v_emp_info extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'v_emp_info';

    public function routeNotificationForMail($notification)
    {
        return $this->office_email;
    }

}
