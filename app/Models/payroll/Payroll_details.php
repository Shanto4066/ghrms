<?php

namespace App\Models\payroll;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\payroll\Payroll_item;
use App\Models\payroll\Payroll_details;
use App\Models\grade\EmpGrade;

class Payroll_details extends Model
{
    use CreatedUpdatedBy;
    use HasFactory;
    protected $fillable = ['payroll_master_id', 'payroll_item_id',
        'type',
        'grade_id',
        'percent',
        'flat', 'status', 'created_by', 'updated_by'];

    public function payroll_item()
    {
        return $this->belongsTo(Payroll_item::class, 'payroll_item_id', 'id');
    }

    public function grade()
    {
        return $this->belongsTo(EmpGrade::class, 'grade_id', 'id');
    }

    public function detailsOfType($id,$type)
    {
        return $this->where('type',$type)->where('payroll_master_id',$id)->get();
    }

    public function payroll_item_rate($payroll_master_id,$payroll_item_id)
    {
        $data = Payroll_details::where('payroll_master_id',$payroll_master_id)->where('payroll_item_id',$payroll_item_id)->first();
        // dd($data);
        return $data;
    }

}
