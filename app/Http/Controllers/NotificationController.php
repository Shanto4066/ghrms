<?php

namespace App\Http\Controllers;

use App\Models\notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function create(Request $request)
    {
        $item = new notification();
        $item->message = $request->message;
        $item->to_user = $request->id;
        $item->from_user = $request->from_user;
        $item->save();

        return response()->json('Added Successfully');
    }

    public function sendnotification()
    {
        if (Auth::check()) {
            $notifications = DB::table('notifications')->where('to_user', Auth()->user()->emp_id)
                ->where('is_send', 0)
                ->first();
            $ctn = DB::table('notifications')->where('to_user', Auth()->user()->emp_id)
                ->where('is_read', 0)
                ->count();

            $senderInfo = DB::table('notifications as n')->join('users as u','u.emp_id','=','n.from_user')
                ->where('to_user', Auth()->user()->emp_id)
                ->selectRaw('u.name,n.message')
                ->where('is_read', 0)
                ->get();


            header('Content-Type: text/event-stream');
            header('Cache-Control: no-cache');
            header('Connection: keep-alive');

            if ($notifications) {
                $eventData = [
                    'message' => $notifications->message,
                    'cnt' => $ctn,
                    'senderInfo'=>$senderInfo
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
