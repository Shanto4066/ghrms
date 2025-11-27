<?php

namespace App\Http\Controllers;

use App\Models\notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{

    public function readSingle($id,$rt)
    {
        // dd($id);
        $notifications =notification::find($id);
        $notifications->is_read = 1;
        $notifications->update();
        if ($rt=='LateApplied') {
            return redirect()->route('attendance.late-application-list');
        } else if($rt=='LateApproved') {
            return redirect()->route('attendance.my-attendance');
        } else if($rt=='LeaveAppliedr') {
            return redirect()->route('leave_responsible');
        }else if($rt=='LeaveApplied') {
            return redirect()->route('leave_approval');
        }
        else if($rt=='ResponsibleLeaveAccept') {
            return redirect()->route('leave_application');
        }
        else if($rt=='LeaveAction') {
            return redirect()->route('leave_application');
        }
        else{
            return back();
        }


    }

    public function readall($to_user)
    {
        DB::table('notifications')
            ->where('to_user', $to_user)
            ->update(['is_read' => 1]);
        return back();
    }

    public function sendnotification()
    {
        if (Auth::check()) {
            $notifications =notification::where('to_user', Auth()->user()->emp_id)
                ->where('is_send', 0)
                ->first();
            $ctn = DB::table('notifications')->where('to_user', Auth()->user()->emp_id)
                ->where('is_read', 0)
                ->count();

            $senderInfo = DB::table('notifications as n')->join('users as u','u.emp_id','=','n.from_user')
                ->where('to_user', Auth()->user()->emp_id)
                ->selectRaw('n.id,u.name,n.message,date_format(n.created_at,"%h:%i %p") time,n.is_read,route_type')
                ->orderByDesc('n.id')
                ->get();


            header('Content-Type: text/event-stream');
            header('Cache-Control: no-cache');
            header('Connection: keep-alive');

            if ($notifications) {
                $eventData = [
                    'message' => $notifications->message,
                    'cnt' => $ctn,
                    'senderInfo' => $senderInfo,
                ];

                echo "data:" . json_encode($eventData) . "\n\n";
                $notifications->is_send = 1;
                $notifications->update();
            } else {
                echo "\n\n";
            }

            if (ob_get_level() > 0) {
                ob_flush();
            }
            flush();
        }


    }
}
