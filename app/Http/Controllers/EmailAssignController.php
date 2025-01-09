<?php

namespace App\Http\Controllers;

use App\Models\Domain\EmailAssign;
use App\Models\Domain\Email;
use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class EmailAssignController extends Controller
{
    public function index()
    {
        $emails = Email::where('status', 'Active')->get();
        $emps = Emp::where('status', 'Active')->get();
        return view('domain.emailAssign.index', compact('emails', 'emps'));
    }

    public function getDate(Request $request)
    {
        $data = DB::table('email_assigns')
        ->join('users', 'email_assigns.created_by', '=', 'users.id')
        ->join('emails', 'email_assigns.email', '=', 'emails.id')
        ->select('email_assigns.*','emails.email as email_name', 'users.name as createdBy','email_assigns.id as idd');
        // ->groupBy('email_assigns.email')
        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $validator = validator($request->all(),
            ['email' => 'required'],
            ['employee_id' => 'required'],
            ['display_name' => 'required'],
            ['assign_date' => 'required'],
        );
        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }

        if ($request->assign_id > 0) {
            $assEmail = EmailAssign::where('id',$request->email)->get();
            foreach($assEmail as $assEm){
                $assEm->delete();
            }
            foreach ($request->employee_id as $eid) {
                $assEmail = new EmailAssign;
                $assEmail->emp_mid = $eid;
                $assEmail->email = $request->email;
                $assEmail->display_name = $request->display_name;
                $assEmail->assign_date = $request->assign_date;
                $assEmail->save();
            }

            return response()->json(['messege' => 'Eamil assign to employee(s) successfully.', 'types' => 's']);
        } else {

            foreach ($request->employee_id as $eid) {

                $assEmail = new EmailAssign;
                $assEmail->emp_mid = $eid;
                $assEmail->email = $request->email;
                $assEmail->display_name = $request->display_name;
                $assEmail->assign_date = $request->assign_date;
                $assEmail->save();
            }

            return response()->json(['messege' => 'Eamil assign to employee(s) successfully.', 'types' => 's']);
        }
    }
}
