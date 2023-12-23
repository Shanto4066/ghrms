<?php

namespace App\Models\emp;

use App\Traits\CreatedUpdatedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class emp_health extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['emp_mid', 'created_by', 'updated_by',
        'emp_mid',
        'long_sickleave',
        'cm',
        'feet',
        'inchi',
        'physical_disability',
        'distinguish_mark',
        'skin_color',
        'last_illness_date',
        'major_illness_name',
        'nature_of_illness',
        'subjects_of_interest',
        'play_games',
        'belong_to_club',
        'course_of_study',
        'college_games',
        'own_home',
        'colleage_reponsibily',
        'own_car',
        'licence_number',
    ];

}
