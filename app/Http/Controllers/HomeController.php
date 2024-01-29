<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $topData = DB::select('select 
        (SELECT COUNT(id) ttl_emp from emps e) ttl_emp,
        (SELECT COUNT(id) yes_emp from emps e WHERE e.status ="Active") yes_emp,
        (SELECT COUNT(id) no_emp from emps e WHERE e.status ="Inactive") no_emp,
        (SELECT COUNT(id) Male from emps e WHERE e.gender ="MALE") Male,
        (SELECT COUNT(id) Female from emps e WHERE e.gender ="FEMALE") Female,
        (select concat(round((SELECT COUNT(id) Male from emps e WHERE e.gender ="MALE")/(SELECT COUNT(id) from emps)*100,0)," %") male_percent from dual) Male_percent,
        (select concat(round((SELECT COUNT(id) fMale from emps e WHERE e.gender ="FEMALE")/(SELECT COUNT(id) from emps)*100,0)," %") female_percent from dual) Female_percent,
        (SELECT COUNT(id) Probationary from emps e WHERE e.emp_type =1) Probationary,
        (SELECT COUNT(id) Permanent from emps e WHERE e.emp_type =8) Permanent from dual');

        $query_result=DB::select('select status,count(*) ctn FROM t_att_status_log tasl WHERE DATE(tasl.att_date)=DATE(NOW()) and status not in ("Processing..")  group by status');
        $pieRes=json_encode($query_result);

        // dd($pieRes);
        return view('home.home',compact('topData','pieRes')); 
    }
}
