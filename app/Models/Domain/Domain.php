<?php
namespace App\Models\Domain;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    public function emails()
    {
        return $this->hasMany(Email::class, 'doamin', 'id');
    }

}
