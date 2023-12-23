<?php

namespace App\Models\Attendance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;
use App\Models\User;
class late_approval_log extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;
}
