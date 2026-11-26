<?php
namespace App\Http\Controllers;

use App\Models\Domain\Domain;
use App\Models\Domain\Email;
use App\Models\Domain\EmailAssign;
use App\Models\emp\Emp;
use App\Models\emp\emp_contact;
// use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use \PDF;

class EmailAssignController extends Controller
{
    public function index()
    {
        $emails      = Email::with('domain')->where('status', 'Active')->orWhere('status', 'Suspend')->get();
        $emps        = Emp::where('status', 'Active')->orWhere('status', 'Inactive')->get();
        $assignedEmp = Emp::where('status', 'Active')->where('department_id', '11')->get();

        return view('domain.emailAssign.index', compact('emails', 'emps', 'assignedEmp'));
    }

    public function getDate(Request $request)
    {
        $data = DB::table('email_assigns')
            ->join('users', 'email_assigns.created_by', '=', 'users.id')
            ->join('emails', 'email_assigns.email', '=', 'emails.id')
            ->leftJoin('domains', 'emails.doamin', '=', 'domains.id')
            ->join('v_emp_info', 'email_assigns.emp_mid', '=', 'v_emp_info.id')
            ->selectRaw('email_assigns.*,emails.email as email_name,domains.domain_owner as domain_owner,users.name as createdBy,email_assigns.id as idd,v_emp_info.full_name as full_name,v_emp_info.desig_name as desig_name,v_emp_info.company as company_name,v_emp_info.depart_name as depart_name,emp_name(email_assigns.email_assigned_by) as assignedBy,v_emp_info.office_location,(select ec.office_email from emp_contacts ec where ec.emp_mid = email_assigns.emp_mid order by ec.id desc limit 1) as office_contact_email');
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

            $assEmail = EmailAssign::where('id', $request->assign_id)->first();
            // foreach ($assEmail as $assEm) {
            //     $assEm->delete();
            // }

            // foreach ($request->employee_id as $eid) {
            //     $assEmail                    = new EmailAssign;
            $assEmail->emp_mid           = $request->employee_id;
            $assEmail->email             = $request->email;
            $assEmail->display_name      = $request->display_name;
            $assEmail->assign_date       = $request->assign_date;
            $assEmail->email_assigned_by = $request->email_assigned_by;

            $assEmail->work_status         = $request->work_status == 1 ? '1' : '0';
            $assEmail->mobile              = $request->mobile == 1 ? '1' : '0';
            $assEmail->web                 = $request->web == 1 ? '1' : '0';
            $assEmail->subscribe_all       = $request->subscribe_all == 1 ? '1' : '0';
            $assEmail->use_as_office_email = $request->use_as_office_email == 'on' ? '1' : 0;
            $assEmail->save();
            // }

            $emaild = Email::where('id', $request->email)->first();
            $user   = User::where('emp_id', $request->employee_id)->first();

            $emp_cont = emp_contact::where('emp_mid', $request->employee_id)->first();
            if ($user) {
                if ($user->email == '') {
                    $user->email = $emaild->email;
                    $user->save();
                }
            }
            if ($request->use_as_office_email == 'on') {
                // Only one primary email per employee
                EmailAssign::where('emp_mid', $request->employee_id)
                    ->where('id', '!=', $assEmail->id)
                    ->update(['use_as_office_email' => 0]);

                if ($emp_cont) {
                    $emp_cont->office_email = $emaild->email;
                    $emp_cont->save();
                } else {
                    $emp_cont               = new emp_contact;
                    $emp_cont->emp_mid      = $request->employee_id;
                    $emp_cont->office_email = $emaild->email;
                    $emp_cont->save();
                }
            }

            return response()->json(['messege' => 'Eamil assign to employee(s) successfully.', 'types' => 's']);
        } else {

            // foreach ($request->employee_id as $eid) {

            $assEmail                      = new EmailAssign;
            $assEmail->emp_mid             = $request->employee_id;
            $assEmail->email               = $request->email;
            $assEmail->display_name        = $request->display_name;
            $assEmail->assign_date         = $request->assign_date;
            $assEmail->email_assigned_by   = $request->email_assigned_by;
            $assEmail->work_status         = $request->work_status == 1 ? '1' : '0';
            $assEmail->mobile              = $request->mobile == 1 ? '1' : '0';
            $assEmail->web                 = $request->web == 1 ? '1' : '0';
            $assEmail->subscribe_all       = $request->subscribe_all == 1 ? '1' : '0';
            $assEmail->use_as_office_email = $request->use_as_office_email == 'on' ? '1' : 0;

            $assEmail->save();
            // }

            $emaild = Email::where('id', $request->email)->first();
            $user   = User::where('emp_id', $request->employee_id)->first();

            $emp_cont = emp_contact::where('emp_mid', $request->employee_id)->first();
            if ($user) {
                if ($user->email == '') {
                    $user->email = $emaild->email;
                    $user->save();
                }
            }
            if ($request->use_as_office_email == 'on') {
                // Only one primary email per employee
                EmailAssign::where('emp_mid', $request->employee_id)
                    ->where('id', '!=', $assEmail->id)
                    ->update(['use_as_office_email' => 0]);

                if ($emp_cont) {
                    $emp_cont->office_email = $emaild->email;
                    $emp_cont->save();
                } else {
                    $emp_cont               = new emp_contact;
                    $emp_cont->emp_mid      = $request->employee_id;
                    $emp_cont->office_email = $emaild->email;
                    $emp_cont->save();
                }
            }

            return response()->json(['messege' => 'Eamil assign to employee(s) successfully.', 'types' => 's', 'state' => 'new']);
        }
    }

    public function statusChange(Request $request)
    {
        $assEmail = EmailAssign::where('id', $request->assign_email_id)->first();
        $total = EmailAssign::where('email', $assEmail->email)->count();


        if ($request->status == 'Assigned') {
            $assEmail->status = 'Assigned';
        } else if ($request->status == 'Revoked') {
            $assEmail->status = 'Revoked';
        } else {
            $assEmail->status = 'Open';
        }

        $assEmail->save();

        return response()->json(['messege' => 'Eamil assign to employee(s) successfully.', 'types' => 's']);
    }

    public function delete(Request $request)
    {
        // dd($request->del_id);
        $assign_email_id = $request->del_id;
        $assEmail        = EmailAssign::find($assign_email_id);
        if ($assEmail) {
            $assEmail->delete();
            return response()->json(['messege' => 'Eamil assign deleted successfully.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Eamil assign not found.', 'types' => 'e']);
        }

    }

    public function findUserAssignOrNor(Request $request)
    {

        // Source of truth for "primary" is the PIM office contact email,
        // not the use_as_office_email flag (legacy data has multiple flags).
        $officeEmail = trim((string) emp_contact::where('emp_mid', $request->eid)
            ->orderBy('id', 'desc')
            ->value('office_email'));

        $count = $officeEmail !== '' ? 1 : 0;

        // When editing, if the row being edited IS the primary email, it doesn't count as "another" primary
        if ($count && $request->exclude_id > 0) {
            $editingEmail = DB::table('email_assigns')
                ->join('emails', 'email_assigns.email', '=', 'emails.id')
                ->where('email_assigns.id', $request->exclude_id)
                ->value('emails.email');

            if (strcasecmp(trim((string) $editingEmail), $officeEmail) === 0) {
                $count = 0;
            }
        }

        if ($count > 0) {
            return response()->json(['count' => $count, 'types' => 'e', 'primary_email' => $officeEmail, 'messege' => 'Employee has a office email already. If you want change then checked "Use as Primary Email" option.']);
        } else {
            return response()->json(['count' => $count, 'types' => 's']);
        }

    }

    public function report()
    {
        $BU = DB::table('company_bu_levels as tbu')
            ->select('tbu.id', 'tbu.bu_name as text', 'tbu.bu_code as cod')->get();

        $SBU = DB::table('company_sbu_levels as tbu')
            ->select('tbu.id', 'tbu.sbu_name as text', 'tbu.sbu_code as cod')->get();

        $BRAND = DB::table('company_brand_levels as tbu')
            ->select('tbu.id', 'tbu.brand_name as text', 'tbu.brand_code as cod')
            ->get();

        return view('domain.email.report', compact('BU', 'SBU', 'BRAND'));
    }

    public function Inventoryreport()
    {
        // $reportData = Domain::where('status', 'Active')
        //     ->with(['emails' => function ($query) {
        //         $query->whereIn('status', ['Active', 'Suspend', 'Deleted']);
        //     }, 'emails.emailAssign' => function ($query) {
        //         $query->whereIn('status', ['Assigned', 'Revoked', 'Open']);
        //     }])
        //     ->get()
        //     ->map(function ($domain) {
        //         $totalEmails = $domain->emails->count();
        //         $assigned    = $domain->emails->sum(function ($email) {
        //             return $email->emailAssign->count();
        //         });

        //         return (object) [
        //             'domain_name'  => $domain->domain_name,
        //             'total_emails' => $totalEmails,
        //             'assigned'     => $assigned,
        //             'free'         => $totalEmails - $assigned,
        //         ];
        //     });

        $reportData = Domain::where('status', 'Active')
            ->with(['emails' => function ($query) {
                $query->whereIn('status', ['Active', 'Suspend', 'Deleted']);
            }, 'emails.emailAssign' => function ($query) {
                $query->whereIn('status', ['Assigned', 'Revoked', 'Open']);
            }])
            ->get()
            ->map(function ($domain) {
                $totalEmails = $domain->emails->count();

                // Separate counts based on emailAssign status
                $openCount = $domain->emails->sum(function ($email) {
                    return $email->emailAssign->where('status', 'Open')->count();
                });

                $revokedCount = $domain->emails->sum(function ($email) {
                    return $email->emailAssign->where('status', 'Revoked')->count();
                });

                $assignedCount = $domain->emails->sum(function ($email) {
                    return $email->emailAssign->where('status', 'Assigned')->count();
                });

                $suspendCount = $domain->emails->where('status', 'Suspend')->count();
                $deletedCount = $domain->emails->where('status', 'Deleted')->count();

                return (object) [
                    'domain_name'  => $domain->domain_name,
                    'total_emails' => $totalEmails,
                    'assigned'     => $assignedCount,
                    'open'         => $openCount,
                    'revoked'      => $revokedCount,
                    'suspend'      => $suspendCount,
                    'deleted'      => $deletedCount,
                    'free'         => $totalEmails - $assignedCount - $revokedCount - $suspendCount - $deletedCount,
                ];
            });
        return view('domain.email.inventoryReport', compact('reportData'));
    }

    public function getreport(Request $request)
    {
        $email = DB::table('emails as email')
            ->join('email_assigns as assign', 'email.id', '=', 'assign.email')
            ->join('v_emp_info as info', 'assign.emp_mid', '=', 'info.id')
            ->where('info.company_type', $request->company_type)
            ->where('info.company_id', $request->company_id)
            ->select('email.email as eemail', 'assign.*', 'info.company', 'info.full_name', 'info.depart_name')
            ->orderBy('info.department_id', 'asc')
            ->get();
        // dd($email);
        return DataTables::of($email)->addIndexColumn()->make(true);

    }

    public function primaryEmailReport()
    {
        $BU = DB::table('company_bu_levels as tbu')
            ->select('tbu.id', 'tbu.bu_name as text')->get();

        $SBU = DB::table('company_sbu_levels as tbu')
            ->select('tbu.id', 'tbu.sbu_name as text')->get();

        $BRAND = DB::table('company_brand_levels as tbu')
            ->select('tbu.id', 'tbu.brand_name as text')->get();

        return view('domain.email.primaryEmailReport', compact('BU', 'SBU', 'BRAND'));
    }

    // Primary email = employee's PIM office contact email
    private function primaryEmailReportQuery(Request $request)
    {
        // company_type 'all' = every company; company_id 'all' = every company of the chosen type
        $companyType  = $request->input('company_type');
        $companyId    = $request->input('company_id');
        $companyTypes = $companyType == 'BO' ? ['BO', 'BRAND'] : [$companyType];
        $emailStatus  = $request->input('email_status');

        return DB::table('v_emp_info as info')
            ->when($companyType !== 'all', function ($q) use ($companyTypes, $companyId) {
                $q->whereIn('info.company_type', $companyTypes);
                if ($companyId !== 'all') {
                    $q->where('info.company_id', $companyId);
                }
            })
            ->where('info.emp_status', 'Active')
            ->when($emailStatus === 'assigned', function ($q) {
                $q->whereRaw("TRIM(COALESCE(info.office_email, '')) <> ''");
            })
            ->when($emailStatus === 'not_assigned', function ($q) {
                $q->whereRaw("TRIM(COALESCE(info.office_email, '')) = ''");
            })
            ->select('info.id', 'info.emp_code', 'info.full_name', 'info.company', 'info.office_email',
                'info.depart_name', 'info.desig_name')
            ->orderBy('info.company', 'asc')
            ->orderBy('info.department_id', 'asc')
            ->orderBy('info.full_name', 'asc');
    }

    public function getPrimaryEmailReport(Request $request)
    {
        $data = $this->primaryEmailReportQuery($request)->get();

        return DataTables::of($data)->addIndexColumn()->make(true);
    }

    public function primaryEmailReportPdf(Request $request)
    {
        $request->validate([
            'company_type' => 'required|in:BU,SBU,BO,all',
            'company_id'   => ['required_unless:company_type,all', 'nullable', 'regex:/^(all|\d+)$/'],
        ]);

        $query = $this->primaryEmailReportQuery($request);

        // Apply the table's search box so the PDF matches what's on screen
        $search = trim((string) $request->input('search'));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                foreach (['full_name', 'emp_code', 'company', 'office_email', 'depart_name', 'desig_name'] as $col) {
                    $q->orWhere('info.' . $col, 'like', '%' . $search . '%');
                }
            });
        }

        $data     = $query->get();
        $com_type = $request->company_type;
        if ($com_type === 'all') {
            $com_name = 'All Companies';
            $com_type = 'All';
        } elseif ($request->company_id === 'all') {
            $com_name = 'All ' . $com_type;
        } else {
            $com_name = $data->first()->company ?? $request->input('com_name', '');
        }
        $date     = date('d-M-Y');
        $status_label = ['assigned' => 'Assigned', 'not_assigned' => 'Not Assigned'][$request->input('email_status')] ?? '';

        $pdf = PDF::loadView('domain.email.primaryEmailReportPdf', compact('data', 'com_name', 'com_type', 'date', 'search', 'status_label'));

        return $pdf->download('primary_contact_email_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_', $com_name), '_') . '_' . date('d-m-Y') . '.pdf');
    }

    public function pdfReports(Request $request)
    {
        // dd($request->company_type);
        $date       = date('d-m-Y');
        $com_type   = $request->company_type;
        $company_id = $request->company_id;
        // dd($com_type);
        if ($com_type == 'BU') {
            $com_name = DB::table('company_bu_levels as tbu')->where('tbu.id', $company_id)
                ->select('tbu.id', 'tbu.bu_name as text', 'tbu.bu_code as cod')->first();

        } else if ($com_type == 'SBU') {
            $com_name = DB::table('company_sbu_levels as tbu')->where('tbu.id', $company_id)
                ->select('tbu.id', 'tbu.sbu_name as text', 'tbu.sbu_code as cod')->first();

        } else if ($com_type == 'BRAND') {
            $com_name = DB::table('company_brand_levels as tbu')->where('tbu.id', $company_id)
                ->select('tbu.id', 'tbu.brand_name as text', 'tbu.brand_code as cod')
                ->first();
        }

        $data = DB::table('emails as email')
            ->join('email_assigns as assign', 'email.id', '=', 'assign.email')
            ->join('v_emp_info as info', 'assign.emp_mid', '=', 'info.id')
            ->where('info.company_type', $request->company_type)
            ->where('info.company_id', $request->company_id)
            ->select('email.email as eemail', 'assign.*', 'info.company', 'info.full_name', 'info.depart_name')
            ->orderBy('info.department_id', 'asc')
            ->get();
        $type     = 'Company Wise Email Report';
        $com_name = $com_name->text;

        $pdf = PDF::loadView('domain.email.pdfReport', compact('data', 'com_name', 'type', 'date'));
        return $pdf->download('email-assign-report-' . $date . '.pdf');

    }

    public function domainreport()
    {
        $domains = Domain::where('status', 'Active')->get();
        return view('domain.email.domainreport', compact('domains'));
    }

    public function domainAssign(Request $request)
    {
        $domain = $request->domain_name;

        if ($domain == 'all') {
            $emails   = Email::with('emailAssign', 'emailAssign.emp')->get();
            $dom_name = 'All';

        } else {
            $emails   = Email::with('emailAssign', 'emailAssign.emp')->where('doamin', $domain)->get();
            $dom_name = Domain::where('id', $domain)->first();
            $dom_name = $dom_name->domain_name;
        }
        $type = 'Domain Wise Email Report';

        $date = date('d-m-Y');

        return response()->json(['emails' => $emails, 'type' => $type, 'dom_name' => $dom_name, 'date' => $date]);
    }

    public function doaminEmailAssign(Request $request)
    {
        $domain = $request->domain_name;

        if ($domain == 'all') {
            $data     = Email::with('emailAssign', 'emailAssign.emp')->get();
            $dom_name = 'All';
        } else {
            $data     = Email::with('emailAssign', 'emailAssign.emp')->where('doamin', $domain)->get();
            $dom_name = Domain::where('id', $domain)->first();
            $dom_name = $dom_name->domain_name;
        }

        $type = 'Domain Wise Email Report';
        $date = date('d-m-Y');

        $pdf = PDF::loadView('domain.email.domainEmailAsignReport', compact('data', 'dom_name', 'type', 'date'));
        return $pdf->download('emdomain-email-assign-report-' . $date . '.pdf');
    }
}
