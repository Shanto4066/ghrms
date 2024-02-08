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

        $user =  User::find(Auth::user()->id); 

        if (!$user) {
            return response()->json(['mes' => 'You Are Not Valid User !.', 'mt' => 'e']);
        }elseif (Hash::check($request->oldpass, $user->password)) {
            $userData = Hash::make($request->rnewpass);
            User::where('id', Auth::user()->id)->update(['password' => $userData]);
            return response()->json(['mes' => 'Successfully Updated.', 'mt' => 's']);
        }else{
            return response()->json(['mes' => 'Old Password is Wrong!.', 'mt' => 'e']);
        }   

    }
}
