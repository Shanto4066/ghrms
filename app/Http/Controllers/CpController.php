<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CpController extends Controller
{
    public function index()
    {
        return view('basic_settings.change_password');
    }

    public function ops(Request $request)
    {

        // dd($request->all());

        $user = User::where('email', Auth::user()->email)
            // ->orWhere('username', Auth::user()->username)
            ->orWhere('official_mobile', Auth::user()->official_mobile)
            ->orWhere('personal_mobile', Auth::user()->personal_mobile)
            ->orWhere('staff_id', Auth::user()->staff_id)
            ->first();


            // if ($user && Hash::check($request->oldpass, $user->password)) {

            //         $userData = Hash::make($request->rnewpass);
            //         try {
            //             User::where('id', Auth::user()->id)->update(['password' => $userData]);
            //             return response()->json(['mes' => "Password has changed."]);

            //         } catch (\Exception $e) {
            //             return response()->json(['mes' => $e->getMessage()]);
            //     }
            // }



        if ($user && Hash::check($request->oldpass, $user->password)) {
            $userData = Hash::make($request->rnewpass);
            User::where('id', Auth::user()->id)->update(['password' => $userData]);

            return response()->json(['mes' => 'Successfully Updated.', 'mt' => 's']);
        } else {
            return response()->json(['mes' => 'Old Password is Wrong!.', 'mt' => 'e']);
        }
    }
}
