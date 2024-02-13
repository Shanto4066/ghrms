<?php

namespace App\Models\Leave;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class InlieuDutyTravelLog extends Model
{
    use CreatedUpdatedBy;
    use HasFactory;

    protected $table = 'leave_inlieu_logs';

}
