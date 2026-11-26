<?php
namespace App\Http\Controllers;

use App\Models\Domain\Domain;
use App\Models\Domain\Email;
use App\Models\Domain\EmailAssign;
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
        $emps    = Emp::where('status', 'Active')->where('department_id', 11)->get();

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
        if ($request->email_id > 0) {
            // dd($request->all());
            if ($request->status == 'Suspend' || $request->status == 'Deleted') {
                $assignedEmail = EmailAssign::where('email', $request->email_id)->first();

                if ($assignedEmail == null) {
                    $email         = Email::find($request->email_id);
                    $email->status = $request->status;
                    $email->save();
                    return response()->json(['messege' => 'Email updated successfully.', 'types' => 's']);
                } else if ($assignedEmail->status == 'Assigned') {
                    return response()->json(['messege' => 'This email is assigned to an employee. Please revoke it first.', 'types' => 'e']);

                }

            }
            $d                        = Domain::where('id', $request->doamin)->first();
            $email                    = Email::find($request->email_id);
            $email->email             = $request->email . '@' . $d->domain_name;
            $email->doamin            = $request->doamin;
            $email->status            = $request->status;
            $email->email_create_date = $request->email_create_date;
            $email->email_created_by  = $request->email_created_by;
            $email->save();
            return response()->json(['messege' => 'Email updated successfully.', 'types' => 's']);
        } else {
            $d                        = Domain::where('id', $request->doamin)->first();
            $email                    = new Email;
            $email->username          = $request->email;
            $email->email             = $request->email . '@' . $d->domain_name;
            $email->doamin            = $request->doamin;
            $email->status            = $request->status;
            $email->email_create_date = $request->email_create_date;
            $email->email_created_by  = $request->email_created_by;
            $email->save();
            return response()->json(['messege' => 'Email created successfully.', 'types' => 's']);
        }
    }

    public function getDate(Request $request)
    {
        // $data = DB::table('emails')
        //     ->join('domains', 'emails.doamin', '=', 'domains.id')
        //     ->join('users', 'emails.created_by', '=', 'users.id')
        //     ->leftJoin('email_assigns', 'email_assigns.email', '=', 'emails.id')
        //     ->selectRaw('emails.*, emails.id as idd, domains.domain_name as domain_name, users.name as createdBy, COALESCE(count(email_assigns.id), 0) as assigned')
        //     ->groupBy('emails.id', 'domains.domain_name', 'users.name')
        //     ->orderBy('emails.id', 'desc');
        $data = DB::table('emails')
            ->join('domains', 'emails.doamin', '=', 'domains.id') // Fixed typo: 'doamin' -> 'domain'
            ->join('users', 'emails.created_by', '=', 'users.id')
            ->leftJoin('email_assigns', 'email_assigns.email', '=', 'emails.id')
            ->leftJoin(DB::raw('(
        SELECT email, status, created_at
        FROM email_assigns ea1
        WHERE created_at = (
            SELECT MAX(created_at)
            FROM email_assigns ea2
            WHERE ea2.email = ea1.email
        )
    ) as latest_assign'), 'latest_assign.email', '=', 'emails.id')
            ->selectRaw('
        emails.*,
        emails.id as idd,
        domains.domain_name as domain_name,
        domains.domain_owner as domain_owner,
        users.name as createdBy,
        COUNT(DISTINCT email_assigns.id) as assigned,
        CASE
            WHEN latest_assign.status = "revoke" THEN "Open"
            WHEN latest_assign.status IS NULL THEN "Open"
            ELSE COALESCE(latest_assign.status, "Open")
        END as assigned_status
    ')
            ->groupBy('emails.id', 'domains.domain_name', 'domains.domain_owner', 'users.name', 'latest_assign.status')
            ->orderBy('emails.id', 'desc');

        return DataTables::of($data)->addIndexColumn()
            ->addColumn('name_email_created_by', function ($data) {
                return getUserName($data->email_created_by);
            })
            ->make(true);
    }

    public function delete(Request $request)
    {
        $del_id = $request->del_id;
        $email  = Email::find($del_id);
        if ($email) {
            $email->delete();
            return response()->json(['messege' => 'Email deleted successfully.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Email not found.', 'types' => 'e']);
        }
    }

    public function creationRequestForm()
    {
        return view('domain.email.requestForm');

    }

}
