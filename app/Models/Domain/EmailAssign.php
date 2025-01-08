<?php

namespace App\Models\Domain;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class EmailAssign extends Model
{
    use CreatedUpdatedBy;
    use HasFactory;
}
