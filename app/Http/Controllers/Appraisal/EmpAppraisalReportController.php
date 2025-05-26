<?php

namespace App\Http\Controllers\Appraisal;

use Illuminate\Http\Request;
use App\Models\Kpi\Kpi_period;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\appraisal\EmpAppraisalScore;

class EmpAppraisalReportController extends Controller
{
    public function index(){
        // all kpi_period show
        $periods = Kpi_period::select('id', DB::raw("CONCAT(DATE_FORMAT(start_date, '%d-%b-%Y'), ' to ', DATE_FORMAT(end_date, '%d-%b-%Y')) as period"))->get();
        $datas = EmpAppraisalScore::all();
        return view('appraisal.report.index',compact('periods','datas'));
    }
}
