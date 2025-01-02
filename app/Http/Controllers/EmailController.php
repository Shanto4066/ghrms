<?php

namespace App\Http\Controllers;

use App\Models\Domain\Domain;
use App\Models\Domain\Email;
use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class EmailController extends Controller
{
    //
    public function index()
    {
        $domains = Domain::where('status', 'Active')->get();
        $emps = Emp::where('status', 'Active')->where('department_id', 11)->get();

        return view('domain.email.index', compact('domains', 'emps'));
    }

    public function store(Request $request)
    {
        $validator = validator($request->all(),
            ['email' => 'required'],
            ['domain' => 'required'],
            ['status' => 'required'],
        );
        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }
        $email = Email::updateOrCreate(
            ['id' => $request->email_id],
            $request->all()
        );
        return response()->json(['messege' => 'Email created or updated successfully.', 'types' => 's']);
    }

    public function getDate(Request $request)
    {
        $data = DB::table('emails')
            ->join('domains', 'emails.doamin', '=', 'domains.id')
            ->select('emails.*', 'emails.id as idd', 'domains.domain_name as domain_name')->orderby('emails.id', 'desc');

        return DataTables::of($data)->addIndexColumn()
        ->addColumn('name_email_created_by', function ($data) {
            return getUserName($data->email_created_by);
        })
        ->make(true);
    }

}
