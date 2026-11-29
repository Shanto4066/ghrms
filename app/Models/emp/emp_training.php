<?php
namespace App\Models\emp;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class emp_training extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = [
        'emp_mid',
        'traning_name',
        'traning_name_bn',
        'certificates',
        'start_date',
        'institute_name',
        'institute_name_bn',
        'result',
        'end_date',
        'created_by',
        'updated_by',
        'location',
        'location_bn',
        'duration',
        'effectiveness',
        'effectiveness_bn',
    ];

    // app/Models/Training.php
    public function getFileTypeAttribute()
    {
        return strtolower(pathinfo($this->certificates, PATHINFO_EXTENSION));
    }
}
