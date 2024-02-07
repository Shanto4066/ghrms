<?php

namespace App\Http\Controllers\Helpdesk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Mews\Purifier\Facades\Purifier;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Helpdesk\Help;
use Auth;
class HelpController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('help.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('help.create');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {

            $data = DB::table('helps')
                    ->join('users','helps.created_by','=','users.id')
                    ->select('helps.title','helps.id as id','helps.details','users.name as createdBy');

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|unique:helps|max:100',
            'details' => 'required'
        ]);

        if ($request->hasFile('attachment_path')) {
            $file = $request->file('attachment_path');
            $fileName = str_replace('/', '', str_replace('.', '', str_replace(' ', '', $request->get('title')))).'.'.$file->getClientOriginalExtension();
            $destinationPath = public_path('/resources/files/help/');
            $file->move($destinationPath, $fileName);

            $help = new Help;
            $help->title = $request->title;
            $help->attachment_path = '/resources/files/help/'.$fileName;
            // $help->file_name = $fileName;
            $help->details = Purifier::clean($request->get('details'));
            $help->created_by = Auth::user()->id;
            $help->save();
            $notify = ['messege' => 'Successfully Saved', 'alert-type' => 's'];

            return redirect()->route('help.index')->with($notify);
        } else {
            $help = new Help;
            $help->title = $request->title;
            // $help->attachment_path = '/resources/files/help/'.$fileName;
            // $help->file_name = $fileName;
            $help->details = Purifier::clean($request->get('details'));
            $help->created_by =  Auth::user()->id;
            $help->save();
            $notify = ['messege' => 'Successfully Saved', 'alert-type' => 's'];

            return redirect()->route('help.index')->with($notify);
        }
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
    public function edit(Help $id)
    {

        return view('help.edit',compact('id'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,Help $help)
    {
        if ($request->hasFile('attachment_path')) {
            $file = $request->file('attachment_path');
            $fileName = str_replace('/', '', str_replace('.', '', str_replace(' ', '', $request->get('title')))).'.'.$file->getClientOriginalExtension();
            $destinationPath = public_path('/resources/files/help/');
            $file->move($destinationPath, $fileName);


            $help->title = $request->title;
            $help->attachment_path = '/resources/files/help/'.$fileName;
            // $help->file_name = $fileName;
            $help->details = Purifier::clean($request->get('details'));
            $help->updated_by = Auth::user()->id;
            $help->save();
            $notify = ['messege' => 'Successfully Saved', 'alert-type' => 's'];

            return redirect()->route('help.index')->with($notify);
        } else {

            $help->title = $request->title;
            $help->attachment_path = $help->attachment_path;
            // $help->file_name = $fileName;
            $help->details = Purifier::clean($request->get('details'));
            $help->updated_by =  Auth::user()->id;
            $help->save();
            $notify = ['messege' => 'Successfully Saved', 'alert-type' => 's'];

            return redirect()->route('help.index')->with($notify);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Help $help)
    {


        if ($help->attachment_path) {
            $filePath = public_path() . $help->attachment_path;
            File::delete($filePath);
        }

        $help->delete();

        $notify = ['messege' => 'Successfully Deleted', 'alert-type' => 's'];

        return redirect()->route('help.index')->with($notify);

    }

    public function shows()
    {
        $helps = Help::where('status',1)->get();

        return view('help.shows',compact('helps'));
    }

    public function documents()
    {
        $helps = Help::where('status',1)->get();

        return view('help.documentation',compact('helps'));
    }
}
