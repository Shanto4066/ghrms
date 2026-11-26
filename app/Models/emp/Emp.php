<?php

namespace App\Models\emp;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\company\company_brand_levels;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\emp\EmploymentType;
use App\Models\emp\emp_contact;
use App\Models\emp\emp_education;
use App\Models\emp\emp_training;
use App\Models\designations;
use App\Models\departments;
use App\Models\Branch\Branch;
use App\Models\User;
use App\Models\add_shifts\add_shifts;

class Emp extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['f_name', 'm_name', 'l_name', 'full_name', 'father_name', 'mother_name', 'spouse_name',  'full_name_bn', 'father_name_bn', 'mother_name_bn', 'spouse_name_bn', 'dob_bn', 'nid_bn', 'blood_group_bn', 'doj_bn',
    'present_address_bn', 'permanent_address_bn','emp_category', 'gender', 'company_type', 'company_id', 'machine_id', 'emp_code', 'marital_status', 'blood_group', 'dob', 'birth_place', 'religion', 'nationality', 'nid', 'tin', 'passrort_no', 'shift_id','passport_expiry', 'district', 'division', 'country', 'present_address', 'permanent_address','image_path','status','gross_salary','jd_attachment_path','image_path'];

    public function buCompany()
    {
        return $this->belongsTo(company_bu_levels::class, 'company_id', 'id');
    }

    public function sbuCompany()
    {
        return $this->belongsTo(company_sbu_levels::class, 'company_id', 'id');
    }

    public function brandCompany()
    {
        return $this->belongsTo(company_brand_levels::class, 'company_id', 'id');
    }

    public function designation()
    {
        return $this->belongsTo(designations::class,'designation_id','id');
    }

    public function employmentType()
    {
        return $this->belongsTo(EmploymentType::class,'emp_type','id');
    }

    public function department()
    {
        return $this->belongsTo(departments::class,'department_id','id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'id','emp_id');
    }

    public function empShift()
    {
        return $this->belongsTo(add_shifts::class,'shift_id','id');
    }

    public function lineManager()
    {
        return $this->belongsTo(emp::class,'line_manager','id');
    }

    public function hobuDetail()
    {
        return $this->belongsTo(emp::class,'hobu','id');
    }

    public function contact_info()
    {
        return $this->belongsTo(emp_contact::class,'id','emp_mid');
    }

    public function edu_infos()
    {
        return $this->hasMany(emp_education::class,'emp_mid','id');
    }

    public function edu_trainings()
    {
        return $this->hasMany(emp_training::class,'emp_mid','id');
    }

    public function edu_languages()
    {
        return $this->hasMany(emp_language::class,'emp_mid','id');
    }

    public function officeLocation()
    {
        return $this->belongsTo(Branch::class,'office_location','id');
    }

    public function histories()
    {
        return $this->hasMany(EmpHistory::class, 'emp_id', 'id')->orderBy('id', 'desc');
    }
}
