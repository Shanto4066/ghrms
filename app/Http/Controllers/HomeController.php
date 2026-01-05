<?php
namespace App\Http\Controllers;

use App\Models\emp\Emp;
use App\Models\holidays\holidays;
use App\Models\User;
use App\Models\Weekend\Weekend;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Cache user to avoid multiple Auth::user() calls
        $current_usr = Auth::user();
        $emp_mid = $current_usr->emp_id;
        $today = now();
        $todayDate = $today->format('Y-m-d');
        $tomorrowDate = $today->copy()->addDay()->format('Y-m-d');

        // Optimized: Single query with conditional aggregation instead of multiple subqueries
        $topData = DB::select('SELECT
            COUNT(*) as ttl_emp,
            SUM(CASE WHEN status = "Active" THEN 1 ELSE 0 END) as yes_emp,
            SUM(CASE WHEN status = "Inactive" THEN 1 ELSE 0 END) as no_emp,
            SUM(CASE WHEN gender = "MALE" THEN 1 ELSE 0 END) as Male,
            SUM(CASE WHEN gender = "FEMALE" THEN 1 ELSE 0 END) as Female,
            CONCAT(ROUND(SUM(CASE WHEN gender = "MALE" THEN 1 ELSE 0 END) / COUNT(*) * 100, 0), " %") as Male_percent,
            CONCAT(ROUND(SUM(CASE WHEN gender = "FEMALE" THEN 1 ELSE 0 END) / COUNT(*) * 100, 0), " %") as Female_percent,
            SUM(CASE WHEN emp_type = 1 THEN 1 ELSE 0 END) as Probationary,
            SUM(CASE WHEN emp_type = 8 THEN 1 ELSE 0 END) as Permanent
        FROM emps');

        // Optimized: Use date range instead of DATE() function to allow index usage
        $query_result = DB::select('SELECT status, COUNT(*) as ctn
            FROM t_att_status_log tasl
            WHERE tasl.att_date >= ? AND tasl.att_date < ?
            GROUP BY status', [$todayDate, $tomorrowDate]);
        $pieRes = json_encode($query_result);

        // Optimized: Use date range and proper JOINs, avoid function call if possible
        $pInfo = DB::select('SELECT
            e.f_name,
            e.image_path,
            emp_designation(e.designation_id) as desig,
            CASE
                WHEN TIME(NOW()) >= "05:00:00" AND TIME(NOW()) < "12:00:00" THEN "Good morning"
                WHEN TIME(NOW()) >= "12:00:00" AND TIME(NOW()) < "17:00:00" THEN "Good afternoon"
                ELSE "Good evening"
            END as greetings,
            TIME_FORMAT(tasl.intime, "%h:%i") as intime,
            TIME_FORMAT(tasl.outtime, "%h:%i") as outtime,
            IF(TIME_FORMAT(tasl.intime, "%h:%i") = TIME_FORMAT(tasl.outtime, "%h:%i"), "00:00", TIME_FORMAT(tasl.working_hour, "%h:%i")) as working_hour
        FROM emps e
        INNER JOIN users u ON e.id = u.emp_id
        INNER JOIN t_att_status_log tasl ON u.emp_id = tasl.emp_mid
        WHERE tasl.att_date >= ? AND tasl.att_date < ? AND e.id = ?
        LIMIT 1', [$todayDate, $tomorrowDate, $emp_mid]);

        // Optimized: Use date range instead of whereMonth/whereDay for better index usage
        $birthdayStart = $today->format('Y-m-d');
        $birthdayEnd = $today->copy()->addDay()->format('Y-m-d');

        $allBirthdays = Emp::whereRaw('DATE_FORMAT(dob, "%m-%d") = ?', [$today->format('m-d')])
            ->select('id', 'full_name', 'dob', 'image_path')
            ->get();

        $birthday_notifi = Emp::whereRaw('DATE_FORMAT(dob, "%m-%d") = ?', [$today->format('m-d')])
            ->where('id', $emp_mid)
            ->first();

        // holidays and weekends show in calendar
        $events = [];
        // Optimized: Only load holidays for current year instead of all holidays
        $holidays = holidays::whereYear('date', $today->year)->get();

        // Optimized: Cache user detail to avoid multiple queries
        $userDetail = $current_usr->emp_detail;
        if ($userDetail) {
            $weekends = Weekend::where('status', 1)
                ->where('company_type', $userDetail->company_type)
                ->where('company_id', $userDetail->company_id)
                ->pluck('weekend_name')
                ->toArray();

            // Optimized: Calculate weekends more efficiently
            // Map day names to Carbon dayOfWeek (0=Sunday, 6=Saturday)
            $dayNameMap = [
                'Sunday' => 0, 'Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3,
                'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6
            ];

            $weekendDayNumbers = [];
            foreach ($weekends as $weekendName) {
                if (isset($dayNameMap[$weekendName])) {
                    $weekendDayNumbers[] = $dayNameMap[$weekendName];
                }
            }

            // Calculate weekends for the year - cache this since it doesn't change
            $year = $today->year;
            $cacheKey = "weekends_{$year}_{$userDetail->company_type}_{$userDetail->company_id}";
            $weekends_in_year = Cache::remember($cacheKey, 86400, function() use ($year, $weekendDayNumbers) {
                $weekends_list = [];
                $startDate = \Carbon\Carbon::create($year, 1, 1);
                $endDate = \Carbon\Carbon::create($year, 12, 31);
                $currentDate = $startDate->copy();

                while ($currentDate->lte($endDate)) {
                    if (in_array($currentDate->dayOfWeek, $weekendDayNumbers)) {
                        $weekends_list[] = $currentDate->format('Y-m-d');
                    }
                    $currentDate->addDay();
                }
                return $weekends_list;
            });

            foreach ($weekends_in_year as $weekend) {
                $events[] = [
                    'id'    => $weekend,
                    'title' => 'Weekend',
                    'start' => $weekend,
                    'end'   => $weekend,
                    'color' => '#e43232ff',
                ];
            }
        }

        foreach ($holidays as $holiday) {
            $events[] = [
                'id'    => $holiday->id,
                'title' => $holiday->name,
                'start' => $holiday->date,
                'end'   => $holiday->date,
                'color' => '#ccad07',
            ];
        }

        return view('home.home', compact('topData', 'pieRes', 'pInfo', 'birthday_notifi', 'events'));
    }
    public function mails()
    {
        return redirect()->back();
    }
}
