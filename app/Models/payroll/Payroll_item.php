<?php

namespace App\Models\payroll;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll_item extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['code', 'item_name', 'type', 'status', 'created_by', 'updated_by'];

    public function itemDetail()
    {
        return $this->belongsTo(Payroll_details::class,'id','payroll_item_id');

    }
}
