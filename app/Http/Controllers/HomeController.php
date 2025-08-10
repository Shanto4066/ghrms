<?php
namespace App\Http\Controllers;

use App\Models\emp\Emp;
use App\Models\holidays\holidays;
use App\Models\User;
use App\Models\Weekend\Weekend;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {

        $emp_mid = Auth::user()->emp_id;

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

        $query_result = DB::select('select status,count(*) ctn FROM t_att_status_log tasl WHERE DATE(tasl.att_date)=DATE(NOW()) group by status');
        $pieRes       = json_encode($query_result);

        $pInfo = DB::select('select e.f_name,image_path,emp_designation(e.designation_id) desig,
        CASE
            WHEN time(now())>"04:59:00" and time(now())<"11:59:00" THEN "Good morning"
            WHEN time(now())>"12:00:00" and time(now())<"16:59:00" THEN "Good afternoon"
            ELSE "Good evening"
        end as greetings,time_format(intime,"%h:%i") intime,time_format(outtime,"%h:%i") outtime, if (time_format(intime,"%h:%i")=time_format(outtime,"%h:%i"),"00:00",time_format(working_hour,"%h:%i")) working_hour
        from emps e ,users u,t_att_status_log tasl
        where e.id =u.emp_id and u.emp_id =tasl.emp_mid and tasl.att_date=curdate() and e.id =?', [$emp_mid]);
        // $pInfo=json_encode($personal_info);

        // dd($pieRes);

        $users = User::all();

        $today        = now();
        $current_usr  = Auth::user();
        $allBirthdays = Emp::whereMonth('dob', $today->month)
            ->whereDay('dob', $today->day)
            ->get();

        $birthday_notifi = Emp::whereMonth('dob', $today->month)
            ->whereDay('dob', $today->day)->where('id', $current_usr->emp_id)
            ->first();

        // holidays and weekends show in calendar
        $events   = [];
        $holidays = holidays::all();

        $weekends = Weekend::where('status', 1)->where('company_type', Auth::user()->emp_detail->company_type)->where('company_id', Auth::user()->emp_detail->company_id)->pluck('weekend_name');

        $dataweek=[];
        foreach($weekends as $weekend){

            $dataweek[] = $weekend;
        }

        $weekends_in_year = [];
        $date = new \DateTime();

        $date->setISODate($date->format('Y'),1,5); //(year, week, 5=friday)

        while ($date->format('Y') === $today->format('Y')) {
            if (in_array($date->format('l'), $dataweek)) {
                $weekends_in_year[] = $date->format('Y-m-d');
            }
            $date->modify('+1 day');
        }

        foreach ($weekends_in_year as $weekend) {
            $color = '#e43232ff';
            $events[] = [
                'id'    => $weekend,
                'title' => 'Weekend',
                'start' => $weekend,
                'end'   => $weekend,
                'color' => $color,
            ];
        }

        foreach ($holidays as $holiday) {
            $color = '#a425afff';

            $events[] = [
                'id'    => $holiday->id,
                'title' => $holiday->name,
                'start' => $holiday->date,
                'end'   => $holiday->date,
                'color' => $color,
            ];
        }

        return view('home.home', compact('topData', 'pieRes', 'pInfo', 'users', 'birthday_notifi', 'events'));
    }
    public function mails()
    {
        return redirect()->back();
    }
}
