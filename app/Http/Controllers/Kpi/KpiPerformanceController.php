<?php

namespace App\Http\Controllers\Kpi;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KpiPerformanceController extends Controller
{
    public function index()
    {
        return view('kpi.performance.index');
    }
}
