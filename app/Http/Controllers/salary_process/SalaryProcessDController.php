<?php

namespace App\Http\Controllers\salary_process;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SalaryProcessDController extends Controller
{
    public function index(Request $request)
    {

        return view('salary_process.index');
    }

    public function edit(Request $request)
    {
        return view('salary_process.edit');
    }

    public function npbUpload(Request $request)
    {
        return view('salary_process.index');
    }
}
