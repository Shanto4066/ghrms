<?php
namespace App\Models\appraisal;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpAppraisalScore extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = [
        'emp_mid', 'year',
        'score_a1', 'score_a2', 'score_a3', 'score_a4', 'score_a5',
        'score_b1', 'score_b2', 'score_b3',
        'score_c1', 'score_c2', 'score_c3', 'score_c4',
        'score_d1', 'score_d2', 'score_d3', 'score_d4', 'score_d5',
        'remarks', 'lm_recommendation', 'hobu_recommendation',
        'lm_salary_increment', 'hobu_salary_increment',
        'core_score', 'kpi_score', 'total_score', 'incremented_amount', 'promotionCheckbox',
        'lm_recomended_designation', 'HoBupromotionCheckbox',
        'hr_salary_increment',
        'HR_promotionCheckbox',
        'hr_recommendation',
        'lm_succession_planing_pool',
        'lm_hipo',
        'lm_training_recommended',
        'lm_training_name',
        'hobu_succession_planing_pool',
        'hobu_hipo',
        'hobu_training_recommended',
        'hr_succession_planing_pool',
        'hr_hipo',
        'hr_training_recommended',
        'incomplete_kpi_agreed',
        'created_by', 'updated_by',
        'lm_status',
        'status'

    ];
}
