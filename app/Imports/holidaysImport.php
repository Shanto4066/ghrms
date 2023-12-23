<?php

namespace App\Imports;

use App\Models\holidays\holidays;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;

class holidaysImport implements ToModel
{
    public function model(array $row)
    {

        return new holidays([
            'date' => Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row[0])),
            'name' => $row[1],
            'created_by' => Auth::user()->name,
        ]);
    }
}
