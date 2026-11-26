<?php
namespace App\Http\Controllers;

use App\Models\Domain\Domain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class DomainController extends Controller
{
    public function index()
    {
        $me = Auth::user();
        return view('domain.domain.index');
    }
    public function getDate(Request $request)
    {
        $data = DB::table('domains')
            ->leftJoin('users', 'domains.created_by', '=', 'users.id')
            ->select('domains.*', 'users.name as createdBy', 'domains.id as idd');

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {

        if ($request->domain_id > 0) {
            $validator = validator($request->all(),
                ['domain_name' => 'required', 'domain_owner' => 'required|in:Galaxy,Principal'],
                ['reg_date' => 'required'],
                ['exp_date' => 'required'],
                ['last_updated' => 'required'],
                ['domain_id' => 'required'],
                ['status' => 'required'],
            );
            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }
            $domain               = Domain::find($request->domain_id);
            $domain->domain_owner  = $request->domain_owner;
            $domain->domain_name  = $request->domain_name;
            $domain->reg_date     = $request->reg_date;
            $domain->exp_date     = $request->exp_date;
            $domain->last_updated = $request->last_updated;
            $domain->status       = $request->status;
            $domain->updated_by   = Auth::id();
            $domain->save();

            return response()->json(['messege' => 'Leave application updated successfully.', 'types' => 's']);
        } else {
            $validator = validator($request->all(),
                ['domain_name' => 'required|unique:domains', 'domain_owner' => 'required|in:Galaxy,Principal'],
                ['reg_date' => 'required'],
                ['exp_date' => 'required'],
                ['last_updated' => 'required'],
                ['domain_id' => 'required'],
                ['status' => 'required'],
            );
            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            $domain = new Domain;

            $domain->domain_owner  = $request->domain_owner;
            $domain->domain_name  = $request->domain_name;
            $domain->reg_date     = $request->reg_date;
            $domain->exp_date     = $request->exp_date;
            $domain->last_updated = $request->last_updated;
            $domain->status       = $request->status;
            $domain->created_by   = Auth::id();
            $domain->save();

            return response()->json(['messege' => 'Domain created successfully.', 'types' => 's']);
        }
    }
}
