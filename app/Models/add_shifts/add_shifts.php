<?php

namespace App\Models\add_shifts;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class add_shifts extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['Shift_name', 'Hours_type', 'In_Time_Grace_period', 'In_Time', 'Out_time', 'ot_start_time'];
}
