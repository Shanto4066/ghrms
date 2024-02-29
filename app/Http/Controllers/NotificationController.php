<?php

namespace App\Http\Controllers;

use App\Models\notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{

    public function readSingle($id)
    {
        $notifications =notification::find($id);
        $notifications->is_read = 1;
        $notifications->update();
        return back();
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
                ->selectRaw('u.name,n.message,date_format(n.created_at,"%h:%m %p") time,n.is_read')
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

            ob_flush();
            flush();
        }


    }
}
