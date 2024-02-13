<?php

namespace App\Models\Leave;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class InlieuDutyTravel extends Model
{
    use CreatedUpdatedBy;
    use HasFactory;
    protected $table = 'leave_inlieu';

}
