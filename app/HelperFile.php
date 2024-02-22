<?php

use Illuminate\Support\Facades\DB;

// function Designation($value = '')
// {
//     $datas = DB::table('designations')->select('id', 'desig_name')->where('desig_status', 1)->get();
//     $optiontext = '';
//     foreach ($datas as $key => $val) {
//         $selected = ($value == $val->id) ? 'selected=selected' : '';
//         $optiontext .= '<option '.$selected.' value="'.$val->id.'"> '.$val->desig_name.' </option>';
//     }

//     return $optiontext;
// }

// function Department($value = '')
// {
//     $datas = DB::table('departments')->select('id', 'depart_name')->where('depart_status', 1)->get();
//     $optiontext = '';
//     foreach ($datas as $key => $val) {
//         $selected = ($value == $val->id) ? 'selected=selected' : '';
//         $optiontext .= '<option '.$selected.' value="'.$val->id.'"> '.$val->depart_name.' </option>';
//     }

//     return $optiontext;
// }

function Country($value = '')
{
    $datas = DB::table('countries')->select('code', 'name')->get();
    $optiontext = '';
    foreach ($datas as $key => $val) {
        $selected = ($value == $val->code) ? 'selected=selected' : '';
        $optiontext .= '<option '.$selected.' value="'.$val->code.'"> '.$val->name.' </option>';
    }

    return $optiontext;
}

function payroll_items($value = '',$type='')
{

    $datas = DB::table('payroll_items')->select('item_name', 'id')->where('type',$type)->get();
    $optiontext = '';
    foreach ($datas as $key => $val) {
        $selected = ($value == $val->id) ? 'selected=selected' : '';
        $optiontext .= '<option '.$selected.' value="'.$val->id.'"> '.$val->item_name.' </option>';
    }

    return $optiontext;
}

if (!function_exists('leave_status')) {
    function leave_status($value=null,$nameByID=0,$st=0,$en=100){
         $datas = [
             1 => 'Applied',
             2 => 'Request For Revised',
             3 => 'Recommended',
             4 => 'Approved',
             5 => 'Rejected',
             6 => 'Cancel',
             7 => 'Acknowledgment',

        ];

        if ($nameByID>0) {
            return @$datas[$value];
        }
        $optiontext = '';

        if ($st==0) {
            // default
            foreach ($datas as $key => $val) {
                $selected = ($value == $key)?'selected=selected':'';
                $optiontext .= '<option '.$selected.' value="'.$key.'"> '.$val.' </option>';
            }
        }elseif ($st>0) {
            // between key to key , custom key only
            foreach ($datas as $key => $val) {
                if ($key>=$st && $key<=$en) {
                    $selected = ($value == $key)?'selected=selected':'';
                    $optiontext .= '<option '.$selected.' value="'.$key.'"> '.$val.' </option>';
                }
            }
        }
        // end else
        return $optiontext;
    }
}
