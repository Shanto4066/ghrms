<?php

namespace App\Http\Controllers\holidays;

use App\Http\Controllers\Controller;
use App\Imports\holidaysImport;
use App\Models\holidays\holidays;
use Exception;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class HolidaysController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $holidays = holidays::when($year, function ($q) use ($year) {
            $q->whereYear('date', $year);
        })->orderBy('date', 'ASC')->get();

        return view('basic_settings/holidays.holiday', compact('holidays'));
    }

    public function store(Request $request)
    {


        $date = date_format(date_create($request->date),"Y-m-d");
        $request->merge(['date' => $date]);

        $rowId = $request->input('id');

        $holidays = holidays::where(['id' => $rowId]);

        if ($holidays->exists()) {
            holidays::where('id', $rowId)->update(['date' => $date, 'name' => $request->name]);
            $notify = ['messege' => 'Successfully Updated', 'alert-type' => 's'];

            return redirect()->back()->with($notify);
        } else {
            // dd($request->all());
            $request->validate([
                'date' => 'required|unique:holidays|max:100',
            ], ['This Already In Your List']);

            // holidays::create($request->all());
            $h = new holidays;
            $h->name = $request->name;
            $h->date = $request->date;
            $h->save();

            $notify = ['messege' => 'Successfully Saved', 'alert-type' => 's'];

            return redirect()->back()->with($notify);
        }
    }

    public function delholidays($id)
    {
        $holidays = holidays::find($id);
        if ($holidays->delete()) {
            $notify = ['messege' => 'Successfully Deleted', 'alert-type' => 's'];

            return redirect()->back()->with($notify);
        } else {
            $notify = ['messege' => 'Not  Deleted Successfully', 'alert-type' => 'e'];

            return redirect()->back()->with($notify);
        }

    }

    public function uploadExcel(Request $request)
    {

        request()->validate([
            'file' => 'required|mimes:xlx,xls,xlsx|max:2048',
        ]);

        try {
            Excel::import(new holidaysImport, $request->file('file'));
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), 'Duplicate')) {
                $notify = ['messege' => 'Duplicate Data Found.', 'alert-type' => 'e'];

                return back()->with($notify);
            } else {
                return back()->withErrors($e->getMessage());
            }

        }

        $notify = ['messege' => 'Successfully Uploaded.', 'alert-type' => 's'];

        return redirect()->back()->with($notify);

    }
}
