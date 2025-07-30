<?php

namespace App\Http\Controllers\PhoneExt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PhoneExt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PhoneExtController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branches = DB::table('branches')->select('id', 'branch_name')->get();
        return view('phone_ext.index',compact('branches')); // Assuming you have a view file at resources/views/phone_ext/index.blade.php
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDate(Request $request)
    {
        // dd($request->all());
        if ((Auth::user()->role_id == 1) || (Auth::user()->role_id == 11)) {
            $data = DB::table('kras as k')
                ->join('departments as d', 'k.department_id', '=', 'd.id')
                ->join('users as u', 'k.created_by', '=', 'u.id')
                ->select('k.*', 'd.depart_name', 'u.name as createdBy')->orderby('k.id', 'desc');
        } else {
            $data = DB::table('kras as k')
                ->join('departments as d', 'k.department_id', '=', 'd.id')
                ->join('users as u', 'k.created_by', '=', 'u.id')
                ->select('k.*', 'd.depart_name', 'u.name as createdBy')
                // ->where('k.department_id', Auth::user()->emp_detail->department_id)
                ->orderby('k.id', 'desc');
        }

        return DataTables::of($data)->addIndexColumn()->make(true);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
