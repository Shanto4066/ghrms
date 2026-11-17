<?php

namespace App\Models\Transfer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpTransferDetail extends Model
{
    use HasFactory;

    protected $table = 'emp_transfer_details';
    protected $fillable = [
        'emp_transfer_id',
        'field_name',
        'from_value',
        'to_value',
    ];
    public function transfer()
    {
        return $this->belongsTo(EmpTransfer::class, 'emp_transfer_id', 'id');
    }
}
