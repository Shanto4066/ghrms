<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Domain\Domain;
use App\Models\Domain\Email;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class EmailController extends Controller
{
    //
    public function index(){
        $domains = Domain::where('status', 'Active')->get();

        return view('domain.email.index',compact('domains'));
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
        if ($request->email_id > 0) {
            $email = Email::find($request->email_id);
            $email->email = $request->email;
            $email->doamin = $request->domain;
            $email->status = $request->status;
            $email->created_by = auth()->user()->id;
            $email->save();
            return response()->json(['messege' => 'Leave application updated successfully.', 'types' => 's']);
        } else {

            $email = new Email;

            $email->email = $request->email;
            $email->doamin = $request->domain;
            $email->status = $request->status;
            $email->created_by = auth()->user()->id;
            $email->save();

            return response()->json(['messege' => 'Email created successfully.', 'types' => 's']);
        }
    }

    public function getDate(Request $request){
        $data = DB::table('emails')
            ->join('users', 'emails.created_by', '=', 'users.id')
            ->join('domains', 'emails.doamin', '=', 'domains.id')
            ->select('emails.*', 'users.name as createdBy','emails.id as idd','domains.domain_name as domain_name');

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

}
