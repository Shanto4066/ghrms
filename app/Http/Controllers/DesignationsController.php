<?php

namespace App\Http\Controllers;

use App\Models\designations;
use App\Support\RoleScope;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Mews\Purifier\Facades\Purifier;
use Yajra\DataTables\Facades\DataTables;

class DesignationsController extends Controller
{
    public function desiglist()
    {
        $designations = designations::forCurrentUser()->orderBy('id', 'DESC')->get();

        return view('basic_settings.designations', compact('designations'));
    }

    public function editDesig($id)
    {
        $desigDatas = $this->findVisibleOrFail($id);

        return view('basic_settings.editDesig', compact('desigDatas'));
    }

    //ajax Table Date
    public function Get_desig_data()
    {
        $data = designations::forCurrentUser()->orderBy('id', 'DESC')->get();

        return Datatables::of($data)
            ->addIndexColumn()
            ->editColumn('desig_name', function ($data) {
                $bn = $data->desig_name_bn ? '<div class="text-muted fs-xs">' . e($data->desig_name_bn) . '</div>' : '';

                return '<div class="fw-medium">' . e($data->desig_name) . '</div>' . $bn;
            })
            ->editColumn('created_at', function ($data) {
                $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y h:i A');

                return $formatedDate;
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('edit_desig', [$row->id]);
                $delUrl = route('del_desig', [$row->id]);
                $isOperator = Auth::user()->user_type == 'Operator';
                $disabledStyle = $isOperator ? 'style="pointer-events: none; opacity: 0.5;"' : '';

                return '<div class="action-group justify-content-center">' .
                    '<a href="' . $editUrl . '" class="action-btn action-btn-edit" data-tippy-content="Edit Designation" aria-label="Edit Designation"><i class="fa-regular fa-pen-to-square"></i></a>' .
                    '<a href="' . $delUrl . '" class="action-btn action-btn-delete" data-tippy-content="Delete Designation" aria-label="Delete Designation" ' . $disabledStyle . '><i class="fa-regular fa-trash-can"></i></a>' .
                    '</div>';
            })
            ->rawColumns(['action', 'desig_name'])->make(true);
    }

    public function Createdesig()
    {
        return view('basic_settings.Createdesig');
    }

    public function store(Request $request)
    {
        $request->validate([
            'desig_name' => [
                'required',
                'max:100',
                RoleScope::uniqueWithinRoleScope('designations', 'desig_name', Auth::user()->role_id),
            ],
            'desig_name_bn' => 'nullable|max:255',
            'attachment_path' => 'max:1024',
        ]);

        if ($request->hasFile('attachment_path')) {
            $file = $request->file('attachment_path');
            $fileName = str_replace('/', '', str_replace('.', '', str_replace(' ', '', $request->get('desig_name')))) . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('/resources/files/desig/');
            $file->move($destinationPath, $fileName);

            $designations = new designations();
            $designations->desig_name = $request->desig_name;
            $designations->desig_name_bn = $request->desig_name_bn;
            $designations->attachment_path = '/resources/files/desig/' . $fileName;
            $designations->file_name = $fileName;
            $designations->jd = Purifier::clean($request->get('jd'));
            $designations->created_by = $request->created_by;
            $designations->roles = RoleScope::rolesOnCreate(Auth::user()->role_id);
            $designations->save();
            $notify = ['messege' => 'Successfully Saved', 'alert-type' => 's'];

            return redirect()->route('desiglist')->with($notify);
        } else {
            $designations = new designations();
            $designations->desig_name = $request->desig_name;
            $designations->desig_name_bn = $request->desig_name_bn;
            $designations->attachment_path = '';
            $designations->file_name = '';
            $designations->jd = Purifier::clean($request->get('jd'));
            $designations->created_by = $request->created_by;
            $designations->roles = RoleScope::rolesOnCreate(Auth::user()->role_id);
            $designations->save();
            $notify = ['messege' => 'Successfully Saved', 'alert-type' => 's'];

            return redirect()->route('desiglist')->with($notify);
        }
    }

    public function DEL_DESG($id)
    {
        $empdata = $this->findVisibleOrFail($id);
        $getData = DB::table('designations')->where('id', $id)->first();
        $filePath = public_path() . '/resources/files/desig/' . $getData->file_name;

        if ($empdata->delete()) {
            File::delete($filePath);
            $notify = ['messege' => 'Successfully Deleted', 'alert-type' => 's'];

            return redirect()->back()->with($notify);
        } else {
            $notify = ['messege' => 'Not  Deleted Successfully', 'alert-type' => 'e'];

            return redirect()->back()->with($notify);
        }
    }

    public function downdesig($filename)
    {
        $pathToFile = public_path('/resources/files/desig/' . $filename);

        return Response::download($pathToFile);
    }

    public function UPDATE_DESIG(Request $request)
    {
        $rowId = $request->input('rowId');
        $this->findVisibleOrFail($rowId);
        $Status_value = $request->input('Status_value');
        designations::where('id', $rowId)->update(['desig_status' => $Status_value]);

        return response()->json(['mes' => 'Successfully Updated.']);
    }

    public function update_desig_single(Request $request)
    {

        // dd($request->all());
        $desigId = $request->input('desigId');
        $this->findVisibleOrFail($desigId);
        $desigName = $request->input('desig_name');
        $updatedby = $request->input('created_by');

        $updateData = ['desig_name' => $desigName, 'updated_by' => $updatedby];
        if ($request->has('desig_name_bn')) {
            $updateData['desig_name_bn'] = $request->input('desig_name_bn');
        }

        designations::where('id', $desigId)->update($updateData);
        $notify = ['messege' => 'Successfully Updated.', 'alert-type' => 's'];

        return back()->with($notify);
    }

    public function all_edit_save(Request $request)
    {
        $desigId = $request->desigId;
        $this->findVisibleOrFail($desigId);

        $request->validate(
            [
                'desig_name' => [
                    'required',
                    'max:100',
                    RoleScope::uniqueWithinRoleScope(
                        'designations',
                        'desig_name',
                        Auth::user()->role_id,
                        (int) $desigId
                    ),
                ],
                'desig_name_bn' => 'nullable|max:255',
                'attachment_path' => 'max:1024',
            ],
            [
                'unique' => 'No Changes',
            ]
        );

        $desigName = $request->desig_name;
        $updatedby = $request->updated_by;
        $jd = Purifier::clean($request->get('jd'));

        if ($request->hasFile('attachment_path')) {

            //delete file
            $getData = DB::table('designations')->where('id', $desigId)->first();
            $filePath = public_path() . '/resources/files/desig/' . $getData->file_name;
            File::delete($filePath);

            //Move new file
            $file = $request->file('attachment_path');
            $fileName = str_replace('/', '', str_replace('.', '', str_replace(' ', '', $request->get('desig_name')))) . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('/resources/files/desig/');
            $file->move($destinationPath, $fileName);

            //update Desig
            designations::where('id', $desigId)->update([
                'desig_name' => $desigName,
                'desig_name_bn' => $request->desig_name_bn,
                'updated_by' => $updatedby,
                'jd' => $jd,
                'attachment_path' => '/resources/files/desig/' . $fileName,
                'file_name' => $fileName
            ]);

            $notify = ['messege' => 'Successfully Updated.', 'alert-type' => 's'];

            return redirect()->route('desiglist')->with($notify);
        } else {
            //update Desig
            designations::where('id', $desigId)->update(['desig_name' => $desigName, 'desig_name_bn'   => $request->desig_name_bn, 'updated_by' => $updatedby, 'jd' => $jd]);
            $notify = ['messege' => 'Successfully Updated.', 'alert-type' => 's'];

            return redirect()->route('desiglist')->with($notify);
        }
    }

    private function findVisibleOrFail(int $id): designations
    {
        return RoleScope::findVisibleOrFail(designations::class, $id, Auth::user()->role_id);
    }
}
