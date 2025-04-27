<?php

namespace App\Http\Controllers\Kra;

use App\Models\departments;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KraController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $domains = departments::orderBy('id', 'DESC')->get();

        // Fetch all KPIs from the database
        return view('kra.index', compact('domains'));
    }

    public function getDate(Request $request)
    {
        $data = DB::table('emails')
            ->join('domains', 'emails.doamin', '=', 'domains.id')
            ->join('users', 'emails.created_by', '=', 'users.id')
            ->select('emails.*', 'emails.id as idd', 'domains.domain_name as domain_name','users.name as createdBy')->orderby('emails.id', 'desc');

        return DataTables::of($data)->addIndexColumn()
        ->addColumn('name_email_created_by', function ($data) {
            return getUserName($data->email_created_by);
        })
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        dd($request->all());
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
